<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\role;
use App\Models\role_user;
use App\Models\permision;
use App\Models\role_permision;
use App\Models\discunt_code;
use App\Models\headerSetting;
use App\Models\hero;
use App\Models\category;
use App\Models\product;
use App\Models\address;
use App\Models\brand;
use App\Models\order;
use App\Models\cart;
use App\Models\advertisement;
use App\Models\product_labels;
use App\Models\phone_code;
use App\Models\staticUser;
use App\Models\support_information;
use App\Models\banner;
use App\Models\attribute;
use App\Models\product_category;
use App\Models\product_media;
use App\Models\product_attribute;
use App\Models\package;
use App\Models\attribute_package;
use App\Models\package_media;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Log;
use Illuminate\Support\Facades\DB;
use App\Models\product_attributes;
use App\Models\package_attribute;

class ProductController extends Controller
{
    public function create()
    {
        $categories = category::all();
        $brands = brand::all();

        return view('product.create', [
            'categories' => $categories,
            'brands' => $brands,
            'categoriesData' => $this->buildCategoriesData($categories)
        ]);
    }

    public function store(Request $request, product $product)
    {
        $validation = $request->validate([
            'title' => ['required'],
        ], [
            'title.required' => 'عنوان محصول را پرکنید',
        ]);

        $is_active = $request->has('is_active') ? 1 : 0;
        $show_in_home = $request->has('show_in_home') ? 1 : 0;
        $featured = $request->has('featured') ? 1 : 0;

        $uploadedFiles = [];

        $createdProduct = product::create([
            'title' => $validation['title'],
            'description' => $request->description,
            'summary' => $request->summary,
            'brand_id' => $request->brand_id,
            'is_active' => $is_active,
            'show_in_home' => $show_in_home,
            'featured' => $featured,
            'stock' => $request->stock,
            'price' => $request->price,
            'discunt' => $request->discunt,
        ]);

        if ($request->hasFile('mainImage')) {
            $this->storeMedia(
                $createdProduct->id,
                $request->file('mainImage'),
                true,
                $uploadedFiles
            );
        }

        foreach ($request->gallery ?? [] as $image) {
            $this->storeMedia(
                $createdProduct->id,
                $image,
                false,
                $uploadedFiles
            );
        }

        $categoryIds = $request->input('category_ids', []);

        if (empty($categoryIds) && $request->filled('category')) {
            $categoryIds = [$request->category];
        }

        $categoryIds = $this->getProductCategoryIds($categoryIds);

        foreach ($categoryIds as $categoryId) {
            product_category::create([
                'product_id' => $createdProduct->id,
                'category_id' => $categoryId,
            ]);
        }

        // ویژگی‌های عمومی محصول
        $this->saveProductAttributes(
            $createdProduct->id,
            $request->input('attributes', [])
        );

        // پکیج‌ها
        $this->savePackages(
            $createdProduct->id,
            $request->input('packages', [])
        );

        // درخت ویژگی‌های چندسطحی
        $this->saveProductFeatures(
            $createdProduct->id,
            $request->input('product_features', [])
        );

        return to_route('product.list');
    }

    public function list()
    {
        $categories = category::with('products')
            ->has('products')
            ->get();

        $products = product::with('medias')->get();

        foreach ($products as $product) {
            $mainMedia = $product->medias->firstWhere('is_main', true);

            $product->image = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';
        }

        $brands = brand::all();

        return view('product.list', [
            'categories' => $categories,
            'products' => $products,
            'cartCount' => 0,
            'brands' => $brands,
        ]);
    }

    public function single(product $product)
    {
        $product->load([
            'categories',
            'medias',
            'attributes',
            'carts',
            'brand',
        ]);

        $category = $product->categories->first();

        $productFeatures = $this->buildProductFeatureTree((int) $product->id);

        $mainMedia = $product->medias->firstWhere('is_main', true);

        $mainImage = $mainMedia
            ? asset('storage/' . $mainMedia->media_path)
            : asset('storage/images/noImage.png');

        $galleryMedia = $product->medias->where('is_main', false);

        $hasSecondary = (bool) $product->discunt;

        $discountPercent = (
            $hasSecondary &&
            $product->price > 0
        )
            ? (int) round(
                (1 - $product->discunt / $product->price) * 100
            )
            : 0;

        $cart = Auth::check()
            ? $product
                ->carts
                ->where('user_id', Auth::id())
                ->whereNull('order_id')
                ->first()
            : null;

        $inCart = (bool) $cart;
        $cartQuantity = $cart?->quantity ?? 0;

        $attributes = [];
        $variants = [];

        foreach ($product->attributes as $attribute) {
            $attributes[] = [
                'key' => $attribute->attribute_name,
                'attribute_name' => $attribute->attribute_name,
                'value' => $attribute->value,
            ];
        }

        $product->setAttribute('attributes', $attributes);
        $product->setAttribute('variants', $variants);
        $product->setAttribute('product_features', $productFeatures);

        $comments = staticUser::all();
        $support_informations = support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();

        $user = Auth::user();
        $localCash = 'cashSave';

        if ($localCash == 'cashSave') {
            if ($user) {
                $user->load([
                    'carts' => function ($query) {
                        $query->whereNull('order_id');
                    }
                ]);

                if (count($user->carts) > 0) {
                    foreach ($user->carts as $cartItem) {
                        if ($cartItem->product && $cartItem->product->medias) {
                            foreach ($cartItem->product->medias as $media) {
                                if ($media->is_main == 1) {
                                    $cartItem->product->path = $media->media_path;
                                }
                            }
                        }

                        if (
                            $cartItem->product &&
                            $cartItem->product->discunt != null &&
                            $cartItem->product->discunt > 0 &&
                            $cartItem->product->price > 0
                        ) {
                            $campare = $cartItem->product->price - $cartItem->product->discunt;
                            $x = $campare / $cartItem->product->price;
                            $cartItem->product->percent = intval($x * 100);
                        }
                    }
                }
            }
        }

        $parentCategories = category::where('parent_id', 0)->get();
        $subCats = $this->recursiveCategory1();
        $brands = brand::where('show_in_home', 1)->get();

        $categories = category::has('products')->get();

        $category_products = [];

        if (isset($categories[0]->products)) {
            foreach ($categories[0]->products as $item) {
                foreach ($item->medias as $media) {
                    if ($media->is_main != 1) {
                        $item->is_main_image = $media->media_path;
                    } else {
                        $item->is_main_image = $media->media_path;
                    }
                }

                $category_products[] = $item;
            }
        }

        $products = product::all();

        foreach ($products as $item) {
            foreach ($item->medias as $media) {
                if ($media->is_main != 1) {
                    $item->is_main_image = $media->media_path;
                } else {
                    $item->is_main_image = $media->media_path;
                }
            }
        }

        $prepareProduct = function ($product) {
            if (!$product) {
                return;
            }

            $this->applyDefaultVariant($product);

            $mainImage = $product->medias
                ->firstWhere('is_main', 1);

            if (!$mainImage) {
                $mainImage = $product->medias->first();
            }

            if ($mainImage) {
                $product->is_main_image = $mainImage->media_path;
                $product->path = $mainImage->media_path;
            } else {
                $product->is_main_image = null;
                $product->path = null;
            }

            $price = (float) $product->price;
            $discount = (float) $product->discunt;

            $product->percent = (
                $price > 0 &&
                $discount > 0 &&
                $discount < $price
            )
                ? (int) round((($price - $discount) / $price) * 100)
                : 0;
        };

        $newProducts = product::with('medias')
            ->latest('created_at')
            ->take(8)
            ->get();

        foreach ($newProducts as $newProduct) {
            $prepareProduct($newProduct);
        }

        return view('product.single', [
            'product' => $product,
            'category' => $category,
            'mainImage' => $mainImage,
            'galleryMedia' => $galleryMedia,
            'discountPercent' => $discountPercent,
            'cartQuantity' => $cartQuantity,
            'hasSecondary' => $hasSecondary,
            'inCart' => $inCart,
            'user' => $user,
            'logo' => $logo,
            'hero' => $hero,
            'SI' => $support_informations,
            'advertisement' => $advertisement,
            'product_label' => $product_label,
            'comments' => $comments,
            'banner' => $banner,
            'products' => $products,
            'localCash' => $localCash,
            'newProducts' => $newProducts,
            'parentCategories' => $parentCategories,
            'categories' => $categories,
            'category_products' => $category_products,
            'subCats' => $subCats,
            'brands' => $brands,
        ]);
    }

    public function edit(product $product)
    {
        $product = product::with([
            'medias',
            'categories',
        ])->findOrFail($product->id);

        $product->brand;

        $product->medias->each(function ($media) {
            $media->url = asset('storage/' . $media->media_path);
        });

        $attributes = $this->groupAttributes(
            product_attributes::where('product_id', $product->id)->get()
        );

        $productFeatures = $this->buildProductFeatureTree($product->id);

        $productData = $product->toArray();

        $productData['attributes'] = $attributes;
        $productData['media'] = $product->medias->values();
        $productData['product_features'] = $productFeatures;

        $categories = category::with('attributes')->get();
        $brands = brand::all();

        return response()->json([
            'product' => $productData,
            'brands' => $brands,
            'cats' => $categories->map(fn($category) => [
                'id' => $category->id,
                'title' => $category->title,
            ])->values(),
            'catIds' => $product->categories->pluck('id'),
            'categoriesData' => $this->buildCategoriesData($categories),
        ]);
    }

    public function update(Request $request)
    {
        $product = product::findOrFail($request->product_id);

        $oldTitle = $product->title;

        $uploadedFiles = [];
        $filesToDelete = [];

        $product->title = $request->title;

        foreach ([
            'description',
            'summary',
            'brand_id',
            'stock',
            'price',
            'discunt',
        ] as $field) {
            if (array_key_exists($field, $request->all())) {
                $product->{$field} = $request[$field];
            }
        }

        $product->show_in_home = $request->boolean('show_in_home');
        $product->is_active = $request->boolean('is_active');
        $product->featured = $request->boolean('featured');

        $product->save();

        $categoryIds = $this->getProductCategoryIds(
            $request->category_ids ?? []
        );

        product_category::where(
            'product_id',
            $product->id
        )->delete();

        $categoryRows = [];

        foreach ($categoryIds as $categoryId) {
            $categoryRows[] = [
                'product_id' => $product->id,
                'category_id' => $categoryId,
            ];
        }

        if (!empty($categoryRows)) {
            product_category::insert($categoryRows);
        }

        $removed = $request->input('removedImgs', []);

        if (!is_array($removed)) {
            $removed = [];
        }

        $removedMainImage = $removed['mainImg'] ?? null;
        if (is_string($removedMainImage) && $removedMainImage !== '') {
            $storedMainPath = $this->normalizeMediaPath($removedMainImage);
            if ($storedMainPath) {
                $mainMedia = product_media::where('product_id', $product->id)
                    ->where('is_main', true)
                    ->where('media_path', $storedMainPath)
                    ->first();

                if ($mainMedia) {
                    $filesToDelete[] = $mainMedia->media_path;
                    $mainMedia->delete();
                }
            }
        }

        $removedGallery = $removed['gallery'] ?? [];

        if (is_array($removedGallery)) {
            foreach ($removedGallery as $removedPath) {
                $storedPath = $this->normalizeMediaPath(
                    is_string($removedPath) ? $removedPath : null
                );

                if (!$storedPath) {
                    continue;
                }

                $media = product_media::where(
                    'product_id',
                    $product->id
                )
                    ->where('is_main', false)
                    ->where('media_path', $storedPath)
                    ->first();

                if ($media) {
                    $filesToDelete[] = $media->media_path;
                    $media->delete();
                }
            }
        }

        if ($request->hasFile('mainImage')) {
            $oldMainImages = product_media::where(
                'product_id',
                $product->id
            )
                ->where('is_main', true)
                ->get();

            foreach ($oldMainImages as $oldImage) {
                $filesToDelete[] = $oldImage->media_path;
                $oldImage->delete();
            }

            $this->storeMedia(
                $product->id,
                $request->file('mainImage'),
                true,
                $uploadedFiles
            );
        }

        foreach ($request->gallery ?? [] as $image) {
            $this->storeMedia(
                $product->id,
                $image,
                false,
                $uploadedFiles
            );
        }

        // جایگزینی ویژگی‌های عمومی
        product_attributes::where(
            'product_id',
            $product->id
        )->delete();

        $this->saveProductAttributes(
            $product->id,
            $request['attributes'] ?? []
        );

        // جایگزینی پکیج‌ها
        $this->savePackages(
            $product->id,
            $request->packages ?? []
        );

        // جایگزینی کامل درخت ویژگی‌ها
        $this->deleteProductFeatureTree($product->id);

        $this->saveProductFeatures(
            $product->id,
            $request->product_features ?? []
        );

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('product.list')
            ->with(
                'message',
                'محصول ' . $oldTitle . ' با موفقیت به‌روزرسانی شد.'
            );
    }

    private function deleteProductData(
        product $product,
        array &$filesToDelete
    ): void {
        $medias = product_media::where(
            'product_id',
            $product->id
        )->get();

        foreach ($medias as $media) {
            if (!empty($media->media_path)) {
                $filesToDelete[] = $media->media_path;
            }
        }

        $this->deleteProductFeatureTree($product->id);

        product_attributes::where(
            'product_id',
            $product->id
        )->delete();

        product_media::where(
            'product_id',
            $product->id
        )->delete();

        product_category::where(
            'product_id',
            $product->id
        )->delete();

        $product->delete();
    }

    public function delete(product $product)
    {
        $filesToDelete = [];

        DB::transaction(function () use (
            $product,
            &$filesToDelete
        ) {
            $this->deleteProductData(
                $product,
                $filesToDelete
            );
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('product.list')
            ->with(
                'message',
                'محصول ' . $product->title . ' با موفقیت حذف شد.'
            );
    }

    public function deleteAll(Request $request)
    {
        $validated = $request->validate([
            'products' => ['required', 'array', 'min:1'],
            'products.*' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
        ]);

        $filesToDelete = [];

        DB::transaction(function () use (
            $validated,
            &$filesToDelete
        ) {
            $products = product::whereIn(
                'id',
                $validated['products']
            )->get();

            foreach ($products as $product) {
                $this->deleteProductData(
                    $product,
                    $filesToDelete
                );
            }
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('product.list')
            ->with(
                'message',
                'محصولات انتخاب‌شده با موفقیت حذف شدند.'
            );
    }

    public function categoryAttributes(category $category)
    {
        $attributes = $category->attributes->pluck('title', 'id');
        return response()->json($attributes);
    }

    public function packages(product $product)
    {
        $packages = $product->packages;
        return view('product.packages', ['packages' => $packages]);
    }

    public function attributes(product $product)
    {
        $attributes = product_attributes::where('product_id', $product->id)->get();
        return view('product.attributes', ['attributes' => $attributes]);
    }

    public function client_pro_single(product $product)
    {
        $user = Auth::user();
        $flag = false;

        if ($user) {
            $user->load(['carts' => function ($query) {
                $query->where('order_id', null)->get();
            }]);

            if (count($user->carts) > 0) {
                foreach ($user->carts as $cart) {
                    foreach ($cart->product->medias as $media) {
                        if ($media->is_main == 1) {
                            $cart->product->path = $media->path;
                        }
                    }
                    if ($cart->product->discunt != null || $cart->product->discunt > 0) {
                        $campare = $cart->product->price - $cart->product->discunt;
                        $x = $campare / $cart->product->price;
                        $cart->product->percent = intval($x * 100);
                    }
                }
            }
            foreach ($user->carts as $cart) {
                if ($cart->product->id == $product->id) {
                    $flag = true;
                }
            }
        }

        foreach ($product->medias as $media) {
            if ($media->is_main == 1) {
                $product->is_main = $media->path;
            } else {
                $galleryPicture[] = $media->path;
            }
        }
        $product->gallery = $galleryPicture;

        if ($product->discunt) {
            $campare = $product->price - $product->discunt;
            $x = $campare / $product->price;
            $product->percent = intval($x * 100);
        }

        return view('client.product.single', [
            'product' => $product,
            'user' => $user,
            'flag' => $flag,
        ]);
    }

    public function searchProduct(Request $request)
    {
        $products = product::where('title', 'like', '%' . $request['title'] . '%')->with('medias')->get();
        $bishtarin = 0;
        $kamtarin = 0;

        foreach ($products as $product) {
            if ($product->price > $bishtarin) {
                $bishtarin = $product->price;
            }
            foreach ($product->medias as $media) {
                if ($media->is_main == 1) {
                    $product->image = $media->path;
                }
            }
        }

        $kamtarin = $bishtarin;

        foreach ($products as $product) {
            if ($product->price < $bishtarin) {
                if ($kamtarin > $product->price) {
                    $kamtarin = $product->price;
                }
            }
            if ($product->discunt) {
                $campare = $product->price - $product->discunt;
                $x = $campare / $product->price;
                $product->percent = intval($x * 100);
            }
        }

        $categories = category::all();
        $brands = brand::all();

        return view('search', [
            'products' => $products,
            'searchTitle' => $request->title,
            'categories' => $categories,
            'brands' => $brands,
            'bishtarin' => $bishtarin,
            'kamtarin' => $kamtarin
        ]);
    }

    public function getFilters(Request $request)
    {
        $filters = $request->input('filters');
        $category = $filters['category'] ?? null;
        $brand = $filters['brand'] ?? null;
        $exists = $filters['exists'] ?? 1;
        $hasDescount = $filters['hasDescount'] ?? 0;
        $fromPrice = $filters['fromPrice'] ?? 0;
        $toPrice = $filters['toPrice'] ?? null;
        $sortType = $filters['sortType'] ?? 'asc';
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $keyword = $filters['keyword'] ?? null;

        $products = Product::where(function ($query) use ($exists, $hasDescount, $fromPrice, $toPrice) {
            if ($fromPrice && !$toPrice) {
                $query->where('products.price', '>=', $fromPrice);
            }
            if ($toPrice && !$fromPrice) {
                $query->where('products.price', '<=', $toPrice);
            }
            if ($fromPrice && $toPrice) {
                $query->whereBetween('products.price', [$fromPrice, $toPrice]);
            }
            if ($exists == 1) {
                $query->where('products.stock', '!=', 0);
            }
            if ($hasDescount == 1) {
                $query->whereNotNull('products.discunt');
            }
        });

        if ($brand && is_array($brand) && count($brand) > 0) {
            $products = $products->whereHas('brand', function ($q) use ($brand) {
                $q->whereIn('brands.id', $brand);
            });
        }

        if ($category && is_array($category) && count($category) > 0) {
            $products = $products->whereHas('categories', function ($q) use ($category) {
                $q->whereIn('categories.id', $category);
            });
        }

        if ($keyword) {
            $products = $products->where(function ($q) use ($keyword) {
                $q
                    ->where('products.title', 'like', '%' . $keyword . '%')
                    ->orWhere('products.summary', 'like', '%' . $keyword . '%')
                    ->orWhere('products.description', 'like', '%' . $keyword . '%');
            });
        }

        $products = $products->orderBy($sortBy, $sortType)->get();

        foreach ($products as $product) {
            if ($product->medias->isNotEmpty()) {
                foreach ($product->medias as $media) {
                    if ($media->is_main) {
                        $product->image = $media->media_path;
                        break;
                    } else {
                        $product->image = 'default.jpg';
                    }
                }
            } else {
                $product->image = 'default.jpg';
            }

            if ($product->discunt) {
                $campare = $product->price - $product->discunt;
                $x = $campare / $product->price;
                $product->percent = intval($x * 100);
            }
        }

        return response()->json($products);
    }

    public function header_test()
    {
        $logo = headerSetting::first();
        $product = product::find(8);
        $user = Auth::user();
        $flag = false;

        if ($user) {
            $user->load(['carts' => function ($query) {
                $query->where('order_id', null)->get();
            }]);

            if (count($user->carts) > 0) {
                foreach ($user->carts as $cart) {
                    foreach ($cart->product->medias as $media) {
                        if ($media->is_main == 1) {
                            $cart->product->path = $media->path;
                        }
                    }
                    if ($cart->product->discunt != null && $cart->product->discunt > 0) {
                        $campare = $cart->product->price - $cart->product->discunt;
                        $x = $campare / $cart->product->price;
                        $cart->product->percent = intval($x * 100);
                    }
                }
            }

            foreach ($user->carts as $cart) {
                if ($cart->product->id == $product->id) {
                    $flag = true;
                }
            }
        }

        return view('header', [
            'user' => $user,
            'flag' => $flag,
            'logo' => $logo
        ]);
    }

    public function getNoAuthProduct(product $product)
    {
        return response()->json($product);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|image|max:2048',
        ]);

        $uploadedFiles = [];

        foreach ($request->file('files') as $file) {
            $path = $file->store('articles', 'public');

            $uploadedFiles[] = [
                'name' => $file->getClientOriginalName(),
                'url' => asset('storage/' . $path),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'files' => $uploadedFiles,
            ],
        ]);
    }

    private function buildCategoriesData($categories)
    {
        return $categories->mapWithKeys(function ($category) {
            return [
                $category->id => [
                    'name' => $category->title,
                    'attributes' => $category->attributes->map(function ($attribute) {
                        return [
                            'id' => $attribute->id,
                            'key' => $attribute->key,
                            'type' => $attribute->type ?? null,
                        ];
                    })->values(),
                ],
            ];
        });
    }

    private function saveProductAttributes(
        int $productId,
        array $attributes
    ): void {
        $rows = [];

        foreach ($attributes as $attribute) {
            $rows[] = [
                'attribute_name' => $attribute['title'],
                'value' => $attribute['value'],
                'product_id' => $productId
            ];
        }

        if ($rows) {
            product_attributes::insert($rows);
        }
    }

    private function savePackages(
        int $productId,
        array $packages
    ): void {
        foreach ($packages as $packageData) {
            $packageId = package::insertGetId([
                'product_id' => $productId,
                'count' => $packageData['count'] ?? 0,
                'price' => $packageData['price'] ?? null,
                'discunt' => $packageData['discunt'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $rows = [];

            foreach ($packageData['attributes'] ?? [] as $attribute) {
                $attributeId = $attribute['attribute_id'] ?? null;

                $value = collect($attribute['values'] ?? [])
                    ->filter(fn($item) => $item !== null && $item !== '')
                    ->unique()
                    ->first();

                if ($value === null || !$attributeId) {
                    continue;
                }

                $rows[] = [
                    'product_id' => $productId,
                    'package_id' => $packageId,
                    'attribute_id' => $attributeId,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($rows)) {
                package_attribute::insert($rows);
            }
        }
    }

    private function saveProductFeatures(
        int $productId,
        array $features,
        ?int $parentValueId = null
    ): void {
        foreach ($features as $featureIndex => $featureData) {
            $featureId = DB::table('product_features')->insertGetId([
                'product_id' => $productId,
                'attribute_id' => $featureData['attribute_id'],
                'parent_value_id' => $parentValueId,
                'name' => $featureData['name'],
                'type' => $featureData['type'] ?? null,
                'sort_order' => $featureIndex,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($featureData['values'] ?? [] as $valueIndex => $valueData) {
                $originalPrice = $valueData['original_price'] ?? null;
                $specialPrice = $valueData['special_price'] ?? null;

                $valueId = DB::table('product_feature_values')->insertGetId([
                    'product_feature_id' => $featureId,
                    'name' => $valueData['name'],
                    'original_price' => (
                        $originalPrice !== '' && $originalPrice !== null
                    ) ? $originalPrice : null,
                    'special_price' => (
                        $specialPrice !== '' && $specialPrice !== null
                    ) ? $specialPrice : null,
                    'count' => (int) ($valueData['count'] ?? 0),
                    'is_default' => filter_var(
                        $valueData['is_default'] ?? false,
                        FILTER_VALIDATE_BOOLEAN
                    ),
                    'sort_order' => $valueIndex,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $children = $valueData['children'] ?? [];

                if (!empty($children)) {
                    $this->saveProductFeatures(
                        $productId,
                        $children,
                        $valueId
                    );
                }
            }
        }
    }

    private function normalizeMediaPath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $path = trim($path);
        $path = parse_url($path, PHP_URL_PATH) ?: $path;
        $path = ltrim($path, '/');

        $storagePrefix = 'storage/';
        if (str_starts_with($path, $storagePrefix)) {
            $path = substr($path, strlen($storagePrefix));
        }

        $mediaFolder = 'productImgs/';
        $position = strpos($path, $mediaFolder);
        if ($position === false) {
            return null;
        }

        return substr($path, $position);
    }

    private function getProductCategoryIds($categoryIds): array
    {
        if (!is_array($categoryIds)) {
            $categoryIds = [$categoryIds];
        }

        return array_values(array_unique(array_filter(
            $categoryIds,
            fn($id) => is_numeric($id) && (int) $id > 0
        )));
    }

    private function storeMedia(
        int $productId,
        $file,
        bool $isMain,
        array &$uploadedFiles
    ): void {
        $path = $file->store('productImgs', 'public');

        if (!$path) {
            throw new \RuntimeException('ذخیره تصویر با خطا مواجه شد.');
        }

        $uploadedFiles[] = $path;

        product_media::insert([
            'product_id' => $productId,
            'media_type' => $file->getClientOriginalExtension(),
            'media_path' => $path,
            'is_main' => $isMain ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function groupAttributes($rows)
    {
        return $rows
            ->groupBy('attribute_name')
            ->map(function ($items, $attributeName) {
                return [
                    'title' => $attributeName,
                    'values' => $items->pluck('value')->values(),
                ];
            })
            ->values();
    }

    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $values = DB::table('product_feature_values')
            ->whereIn(
                'product_feature_id',
                $features->pluck('id')
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $this->buildFeatureNodes(
            $features,
            $values,
            null
        );
    }

    public function findProduct(product $product)
    {
        $product->load('medias');

        $mainMedia = $product->medias->firstWhere('is_main', true);

        $product->mainImg = $mainMedia
            ? $mainMedia->media_path
            : 'default.jpg';

        $product->setAttribute(
            'product_features',
            $this->buildProductFeatureTree((int) $product->id)
        );

        return response()->json($product);
    }

    private function applyDefaultVariant($product): void
    {
        $tree = $this->buildProductFeatureTree(
            (int) $product->id
        );

        $product->setAttribute('product_features', $tree);

        $variant = $this->resolveDefaultVariant($tree);

        if ($variant['has_price']) {
            $product->price = $variant['price'];
            $product->discunt = $variant['discunt'];
            $product->stock = $variant['stock'];

            $product->percent = (
                $variant['price'] > 0 &&
                $variant['discunt'] !== null &&
                $variant['discunt'] > 0
            )
                ? (int) round(
                    (($variant['price'] - $variant['discunt'])
                    / $variant['price']) * 100
                )
                : 0;
        }

        $product->setAttribute(
            'default_value_ids',
            $variant['value_ids']
        );
    }

    private function resolveDefaultVariant(array $nodes): array
    {
        $result = [
            'has_price' => false,
            'value_ids' => [],
            'price' => null,
            'discunt' => null,
            'stock' => 0,
        ];

        foreach ($nodes as $node) {
            $values = collect($node['values'] ?? []);

            $value = $values->firstWhere('is_default', true)
                ?? $values->first();

            if (!$value) {
                continue;
            }

            $result['value_ids'][] = $value['id'];

            if ($value['original_price'] !== null) {
                $result['has_price'] = true;
                $result['price'] = $value['original_price'];
                $result['discunt'] = $value['special_price'] ?? null;
                $result['stock'] = (int) ($value['count'] ?? 0);
            }

            if (!empty($value['children'])) {
                $child = $this->resolveDefaultVariant(
                    $value['children']
                );

                $result['value_ids'] = array_merge(
                    $result['value_ids'],
                    $child['value_ids']
                );

                if ($child['has_price']) {
                    $result['has_price'] = true;
                    $result['price'] = $child['price'];
                    $result['discunt'] = $child['discunt'];
                    $result['stock'] = $child['stock'];
                }
            }
        }

        return $result;
    }

    private function buildFeatureNodes(
        $features,
        $values,
        ?int $parentValueId
    ): array {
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

    private function deleteProductFeatureTree(int $productId): void
    {
        $rootFeatureIds = DB::table('product_features')
            ->where('product_id', $productId)
            ->whereNull('parent_value_id')
            ->pluck('id');

        foreach ($rootFeatureIds as $featureId) {
            $this->deleteFeatureTree((int) $featureId);
        }
    }

    private function deleteFeatureTree(int $featureId): void
    {
        $values = DB::table('product_feature_values')
            ->where('product_feature_id', $featureId)
            ->pluck('id');

        foreach ($values as $valueId) {
            $childFeatureIds = DB::table('product_features')
                ->where('parent_value_id', $valueId)
                ->pluck('id');

            foreach ($childFeatureIds as $childFeatureId) {
                $this->deleteFeatureTree((int) $childFeatureId);
            }

            DB::table('product_feature_values')
                ->where('id', $valueId)
                ->delete();
        }

        DB::table('product_features')
            ->where('id', $featureId)
            ->delete();
    }

    public function recursiveCategory1()
    {
        $cat = category::where('parent_id', 0)->first();
        $cats = category::where('parent_id', $cat->id)->with('children')->get();
        $result = $this->recursiveCategory2($cats->all());
        return $result;
    }

    public function recursiveCategory2($categories)
    {
        $result = '';

        if ($categories instanceof \Illuminate\Support\Collection) {
            $categories = $categories->all();
        }

        if (!is_iterable($categories)) {
            return '';
        }

        foreach ($categories as $category) {
            if (!$category || $category->is_active != 1) {
                continue;
            }

            $children = $category->children ?? [];

            if ($category->id == 1) {
                $result .= $this->recursiveCategory2($children);
                continue;
            }

            $result .= "
                <div class='flex flex-col gap-5'>
                <a href='{$category->id}'
                   class='flex items-center gap-2 text-sm font-bold text-gray-800 whitespace-nowrap hover:text-blue-600 transition'>
                    <span class='text-gray-500'>‹</span>
                        <span>{$category->title}</span>
                        <span class='w-[2px] h-[17px] bg-red-500 mr-auto'></span>
                    </a>
                    <div class='flex flex-col gap-5 pr-6 text-sm text-gray-400'>
            ";

            foreach ($children as $child) {
                if (!$child || $child->is_active != 1) {
                    continue;
                }

                $result .= "
                    <a href='{$child->id}'
                    class='hover:text-blue-600 transition duration-200'>
                        {$child->title}
                    </a>
                ";
            }

            $result .= "
                    </div>
                </div>
            ";

            foreach ($children as $child) {
                if (
                    $child->is_active == 1 &&
                    $child->children &&
                    $child->children->isNotEmpty()
                ) {
                    $result .= $this->recursiveCategory2($child->children);
                }
            }
        }

        return $result;
    }
}