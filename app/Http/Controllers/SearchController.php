<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function getFilters(Request $request)
    {
        $filters = $request->input('filters', []);

        $category = $filters['category'] ?? null;
        $exists = $filters['exists'] ?? 1;
        $hasDescount = $filters['hasDescount'] ?? 0;
        $fromPrice = $filters['fromPrice'] ?? null;
        $toPrice = $filters['toPrice'] ?? null;
        $sortType = strtolower($filters['sortType'] ?? 'desc');
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $keyword = $filters['keyword'] ?? null;

        // فقط ستون‌هایی که واقعاً در جدول products وجود دارند قابل مرتب‌سازی‌اند.
        $allowedSortColumns = [
            'id',
            'title',
            'price',
            'discunt',
            'stock',
            'created_at',
            'updated_at',
        ];

        if (!in_array($sortBy, $allowedSortColumns, true)) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortType, ['asc', 'desc'], true)) {
            $sortType = 'desc';
        }

        $products = Product::with(['media', 'categories'])
            ->where(function ($query) use ($exists, $hasDescount, $fromPrice, $toPrice) {
                if ($fromPrice !== null && $fromPrice !== '') {
                    $query->where('products.price', '>=', $fromPrice);
                }

                if ($toPrice !== null && $toPrice !== '') {
                    $query->where('products.price', '<=', $toPrice);
                }

                if ((string) $exists === '1') {
                    $query->where('products.stock', '>', 0);
                }

                if ((string) $hasDescount === '1') {
                    $query->where('products.discunt', '>', 0);
                }
            });

        if (is_array($category) && count($category) > 0) {
            $products->whereHas('categories', function ($query) use ($category) {
                $query->whereIn('categories.id', $category);
            });
        }

        if (!empty($keyword)) {
            $products->where(function ($query) use ($keyword) {
                $query->where('products.title', 'like', '%' . $keyword . '%')
                    ->orWhere('products.summary', 'like', '%' . $keyword . '%')
                    ->orWhere('products.description', 'like', '%' . $keyword . '%');
            });
        }

        $products = $products->orderBy('products.' . $sortBy, $sortType)->get();

        foreach ($products as $product) {
            $this->setProductImage($product);
            $this->setProductPriceAliases($product);
        }

        return response()->json($products);
    }

    public function page(Request $request)
    {
        $title = $request->input('title');
        $categoryId = $request->input('categoryId');

        $query = product::with(['media', 'categories']);

        if (!empty($categoryId)) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });

            $cat = category::find($categoryId);

            if ($cat) {
                // نام صحیح ستون در جدول categories برابر title است، نه titel.
                $title = $cat->title;
            }
        }

        if (!empty($title)) {
            $query->where(function ($q) use ($title) {
                $q->where('products.title', 'like', '%' . $title . '%')
                    ->orWhere('products.summary', 'like', '%' . $title . '%')
                    ->orWhere('products.description', 'like', '%' . $title . '%');
            });
        }

        $products = $query->orderBy('products.created_at', 'desc')->get();

        $categories = category::where('title', '!=', 'بدون دسته بندی')->get();

        $findDefaultFeature = function ($features) use (&$findDefaultFeature) {
            foreach ($features as $feature) {
                $feature = (array) $feature;
                $children = $feature['children'] ?? [];

                if (!empty($children)) {
                    $result = $findDefaultFeature($children);

                    if ($result) {
                        return $result;
                    }
                } elseif (!empty($feature['is_default'])) {
                    return $feature;
                }
            }

            return null;
        };

        foreach ($products as $product) {
            $this->setProductImage($product);
            $this->setProductPriceAliases($product);

            // ویژگی‌های متغیر از جداول product_features و product_feature_values خوانده می‌شوند.
            $featureTree = $this->buildProductFeatureTree((int) $product->id);

            if (!empty($featureTree)) {
                $defaultFeature = $findDefaultFeature($featureTree);

                if ($defaultFeature) {
                    $product->primary_price = $defaultFeature['original_price'];
                    $product->secondary_price = $defaultFeature['special_price'];
                    $product->count = $defaultFeature['count'];
                }
            }

            if (
                $product->secondary_price !== null &&
                $product->secondary_price !== '' &&
                (float) $product->primary_price > 0
            ) {
                $difference = (float) $product->primary_price - (float) $product->secondary_price;
                $product->percent = (int) (($difference / (float) $product->primary_price) * 100);
            } else {
                $product->percent = 0;
            }
        }

        return view('search', [
            'products' => $products,
            'categories' => $categories,
            'title' => $title,
        ]);
    }

    /**
     * فیلدهای خروجی قدیمی را برای سازگاری فرانت‌اند نگه می‌داریم،
     * اما مقدارشان از ستون‌های واقعی دیتابیس تأمین می‌شود.
     */
    private function setProductPriceAliases($product): void
    {
        $product->primary_price = $product->price;
        $product->count = $product->stock;

        // فرض این پیاده‌سازی: products.discunt درصد تخفیف است.
        // اگر مقدار discunt در دیتابیس مبلغ ثابت باشد، فرمول باید تغییر کند.
        $discount = (float) ($product->discunt ?? 0);
        $price = (float) ($product->price ?? 0);

        $product->secondary_price = ($discount > 0 && $price > 0)
            ? $price - ($price * $discount / 100)
            : null;

        if ($product->secondary_price !== null && $price > 0) {
            $product->percent = (int) round(($discount / 100) * 100);
        } else {
            $product->percent = 0;
        }
    }

    private function setProductImage($product): void
    {
        $mainMedia = $product->media->firstWhere('is_main', 1);

        $product->image = $mainMedia
            ? $mainMedia->media_path
            : 'default.jpg';
    }

    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $values = DB::table('product_feature_values')
            ->whereIn('product_feature_id', $features->pluck('id'))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $this->buildFeatureNodes($features, $values, null);
    }

    private function buildFeatureNodes($features, $values, ?int $parentValueId): array
    {
        return $features
            ->where('parent_value_id', $parentValueId)
            ->values()
            ->map(function ($feature) use ($features, $values) {
                $featureValues = $values
                    ->where('product_feature_id', $feature->id)
                    ->values()
                    ->map(function ($value) use ($features, $values) {
                        return [
                            'id' => (int) $value->id,
                            'name' => $value->name,
                            'original_price' => $value->original_price,
                            'special_price' => $value->special_price,
                            'count' => (int) ($value->count ?? 0),
                            'is_default' => (bool) ($value->is_default ?? false),
                            'children' => $this->buildFeatureNodes(
                                $features,
                                $values,
                                (int) $value->id
                            ),
                        ];
                    });

                return [
                    'attribute_id' => (int) $feature->attribute_id,
                    'name' => $feature->name,
                    'type' => $feature->type,
                    'values' => $featureValues,
                ];
            })
            ->all();
    }
}
