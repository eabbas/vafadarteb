<?php

namespace App\Http\Controllers;

use App\Models\carts;
use App\Models\category;
use App\Models\pack;
use App\Models\product;
use App\Models\ProductFeatureValue;
use App\Models\province_city;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\role;
use App\Models\role_user;
use App\Models\permision;
use App\Models\role_permision;
use App\Models\discunt_code;
use App\Models\headerSetting;
use App\Models\hero;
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
use Illuminate\Support\Facades\Hash;
use App\Http\Middleware\checkUserExist;
use App\Http\Middleware\checkAuthUser;
use Illuminate\Support\Facades\storage;
use Illuminate\Support\Str;
use Log;

class CartsController extends Controller
{
    /**
     * شناسه کاربر را از نشست یا درخواست دریافت می‌کند.
     * در این نسخه، ساختار فعلی user_id حفظ شده و guest_token استفاده نمی‌شود؛
     * چون مایگریشن ارسالی برای carts ستون guest_token ایجاد نکرده است.
     */
    private function resolveUserId(Request $request): ?int
    {
        if (Auth::check()) {
            return (int) Auth::id();
        }

        $userId = $request->input('user_id', $request->input('userId'));

        return $userId ? (int) $userId : null;
    }

    /**
     * قیمت معتبر محصول/ترکیب را از دیتابیس برمی‌گرداند.
     */
    private function resolveProductPrice(product $product, ?ProductFeatureValue $featureValue): int
    {
        if ($featureValue) {
            if ($featureValue->special_price !== null) {
                return (int) $featureValue->special_price;
            }

            if ($featureValue->original_price !== null) {
                return (int) $featureValue->original_price;
            }
        }

        if ($product->secondary_price !== null && (int) $product->secondary_price > 0) {
            return (int) $product->secondary_price;
        }

        return (int) ($product->primary_price ?? 0);
    }

    /**
     * مسیر ویژگی‌ها را از مقدار انتخاب‌شده استخراج می‌کند.
     * این داده صرفاً برای snapshot سفارش/سبد است.
     */
    private function buildFeatureSnapshot(ProductFeatureValue $value): array
    {
        $snapshot = [];
        $current = $value;
        $visited = [];

        while ($current && !in_array($current->id, $visited, true)) {
            $visited[] = $current->id;

            $feature = $current->feature;
            if (!$feature) {
                break;
            }

            array_unshift($snapshot, [
                'feature_id' => (int) $feature->id,
                'feature_name' => (string) $feature->name,
                'value_id' => (int) $current->id,
                'value_name' => (string) $current->name,
            ]);

            $current = $feature->parentValue;
        }

        return $snapshot;
    }

    /**
     * افزودن محصول ساده یا یک ترکیب محصول به سبد خرید.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'feature_value_id' => ['nullable', 'integer', 'exists:product_feature_values,id'],
            'user_id' => ['nullable', 'integer'],
            'selected_features' => ['nullable', 'array'],
        ]);

        $userId = $this->resolveUserId($request);
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'برای ثبت سبد خرید، شناسه کاربر لازم است.',
            ], 422);
        }

        $quantity = (int) ($validated['quantity'] ?? 1);

        $cart = DB::transaction(function () use ($validated, $userId, $quantity) {
            $product = product::query()
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            $hasVariableFeatures = DB::table('product_features')
                ->where('product_id', $product->id)
                ->whereNull('parent_value_id')
                ->exists();

            $featureValue = null;
            $featureValueId = $validated['feature_value_id'] ?? null;

            if ($hasVariableFeatures && !$featureValueId) {
                throw ValidationException::withMessages([
                    'feature_value_id' => 'برای افزودن این محصول باید یک ترکیب نهایی انتخاب کنید.',
                ]);
            }

            if (!$hasVariableFeatures && $featureValueId) {
                throw ValidationException::withMessages([
                    'feature_value_id' => 'این محصول ترکیب ویژگی ندارد.',
                ]);
            }

            if ($featureValueId) {
                $featureValue = ProductFeatureValue::query()
                    ->with(['feature.parentValue.feature'])
                    ->lockForUpdate()
                    ->findOrFail($featureValueId);

                if (!$featureValue->feature || (int) $featureValue->feature->product_id !== (int) $product->id) {
                    throw ValidationException::withMessages([
                        'feature_value_id' => 'ترکیب انتخاب‌شده متعلق به این محصول نیست.',
                    ]);
                }

                $hasChildren = DB::table('product_features')
                    ->where('parent_value_id', $featureValue->id)
                    ->exists();

                if ($hasChildren) {
                    throw ValidationException::withMessages([
                        'feature_value_id' => 'باید آخرین زیرمقدار ویژگی را انتخاب کنید.',
                    ]);
                }
            }

            $unitPrice = $this->resolveProductPrice($product, $featureValue);
            $stock = $featureValue
                ? (int) $featureValue->count
                : (int) ($product->count ?? 0);

            $cartQuery = carts::query()
                ->where('user_id', $userId)
                ->where('product_id', $product->id)
                ->whereNull('pack_id')
                ->whereNull('order_id');

            if ($featureValueId) {
                $cartQuery->where('feature_value_id', $featureValueId);
            } else {
                $cartQuery->whereNull('feature_value_id');
            }

            $cart = $cartQuery->lockForUpdate()->first();

            $currentQuantity = (int) ($cart->quantity ?? 0);
            if ($stock < ($currentQuantity + $quantity)) {
                throw ValidationException::withMessages([
                    'quantity' => 'موجودی این محصول یا ترکیب برای تعداد درخواستی کافی نیست.',
                ]);
            }

            $snapshotOptions = $featureValue
                ? $this->buildFeatureSnapshot($featureValue)
                : null;

            if ($cart) {
                $cart->quantity = $currentQuantity + $quantity;
                $cart->unit_price = $unitPrice;
                $cart->line_total = $cart->quantity * $unitPrice;
                $cart->snapshot_title = $product->title;
                $cart->snapshot_options = $snapshotOptions;
                $cart->save();
            } else {
                $cart = carts::create([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                    'feature_value_id' => $featureValueId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $quantity * $unitPrice,
                    'snapshot_title' => $product->title,
                    'snapshot_options' => $snapshotOptions,
                ]);
            }

            return $cart->load(['product', 'featureValue']);
        });

        return response()->json([
            'success' => true,
            'message' => 'محصول به سبد خرید اضافه شد.',
            'cart' => $cart,
        ]);
    }

    /**
     * حذف یک ردیف مشخص از سبد خرید.
     * cart_id اولویت دارد؛ برای سازگاری با درخواست‌های قدیمی product_id نیز پذیرفته می‌شود.
     */
    public function delete(Request $request)
    {
        $userId = $this->resolveUserId($request);

        $query = carts::query()
            ->where('user_id', $userId)
            ->whereNull('order_id');

        if ($request->filled('cart_id')) {
            $query->whereKey((int) $request->input('cart_id'));
        } else {
            $request->validate([
                'product_id' => ['required', 'integer'],
                'feature_value_id' => ['nullable', 'integer'],
            ]);

            $query->where('product_id', $request->input('product_id'))
                ->whereNull('pack_id');

            if ($request->filled('feature_value_id')) {
                $query->where('feature_value_id', $request->input('feature_value_id'));
            } else {
                $query->whereNull('feature_value_id');
            }
        }

        $cart = $query->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'ردیف موردنظر در سبد خرید پیدا نشد.',
            ], 404);
        }

        $cart->delete();

        $remainingItems = carts::where('user_id', $userId)
            ->whereNull('order_id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'محصول از سبد خرید حذف شد.',
            'cart_id' => $cart->id,
            'count' => $remainingItems->sum('quantity'),
        ]);
    }

    /**
     * تغییر تعداد یک ردیف سبد خرید.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'cart_id' => ['nullable', 'integer'],
            'product_id' => ['nullable', 'integer'],
            'feature_value_id' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $userId = $this->resolveUserId($request);

        $query = carts::query()
            ->where('user_id', $userId)
            ->whereNull('order_id')
            ->whereNull('pack_id');

        if (!empty($validated['cart_id'])) {
            $query->whereKey($validated['cart_id']);
        } else {
            if (empty($validated['product_id'])) {
                throw ValidationException::withMessages([
                    'cart_id' => 'شناسه ردیف سبد خرید یا شناسه محصول لازم است.',
                ]);
            }

            $query->where('product_id', $validated['product_id']);

            if (!empty($validated['feature_value_id'])) {
                $query->where('feature_value_id', $validated['feature_value_id']);
            } else {
                $query->whereNull('feature_value_id');
            }
        }

        $cart = $query->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'ردیف موردنظر در سبد خرید پیدا نشد.',
            ], 404);
        }

        $stock = $cart->feature_value_id
            ? (int) optional($cart->featureValue)->count
            : (int) optional($cart->product)->count;

        if ($validated['quantity'] > $stock) {
            throw ValidationException::withMessages([
                'quantity' => 'تعداد درخواستی بیشتر از موجودی است.',
            ]);
        }

        $cart->quantity = (int) $validated['quantity'];
        $cart->line_total = (int) ($cart->unit_price ?? 0) * $cart->quantity;
        $cart->save();

        return response()->json([
            'success' => true,
            'cart' => $cart->load(['product', 'featureValue']),
        ]);
    }

    /**
     * دریافت اقلام سبد خرید.
     */
    public function showCarts(Request $request)
    {
        $userId = $this->resolveUserId($request);

        $carts = carts::query()
            ->with(['product.media', 'featureValue'])
            ->where('user_id', $userId)
            ->whereNull('order_id')
            ->get();

        $totalPrice = 0;
        $cartData = [];

        foreach ($carts as $cart) {
            if ($cart->product_id && $cart->product) {
                $product = $cart->product;

                $unitPrice = $cart->unit_price !== null
                    ? (int) $cart->unit_price
                    : $this->resolveProductPrice($product, $cart->featureValue);

                $mainImage = 'default.jpg';
                foreach ($product->media as $media) {
                    if ($media->is_main) {
                        $mainImage = $media->media_path;
                        break;
                    }
                }

                $options = $cart->snapshot_options;
                if (!$options && $cart->featureValue) {
                    $options = $this->buildFeatureSnapshot($cart->featureValue);
                }

                $lineTotal = $unitPrice * (int) $cart->quantity;
                $totalPrice += $lineTotal;

                $cartData[] = [
                    'id' => $cart->id,
                    'cart_id' => $cart->id,
                    'product_id' => $cart->product_id,
                    'feature_value_id' => $cart->feature_value_id,
                    'cart_key' => $cart->feature_value_id
                        ? $cart->product_id . ':' . $cart->feature_value_id
                        : 'product:' . $cart->product_id,
                    'summary' => $product->summary,
                    'user_id' => $cart->user_id,
                    'product_name' => $cart->snapshot_title ?: $product->title,
                    'selected_features' => $options ?? [],
                    'quantity' => (int) $cart->quantity,
                    'price' => $unitPrice,
                    'total' => $lineTotal,
                    'count' => $cart->feature_value_id
                        ? (int) optional($cart->featureValue)->count
                        : (int) ($product->count ?? 0),
                    'img' => $mainImage,
                ];
            } elseif ($cart->pack_id && $cart->pack) {
                $pack = $cart->pack;
                $unitPrice = $pack->secondary_price
                    ? (int) $pack->secondary_price
                    : (int) $pack->primary_price;

                $lineTotal = $unitPrice * (int) $cart->quantity;
                $totalPrice += $lineTotal;

                $cartData[] = [
                    'id' => $cart->id,
                    'cart_id' => $cart->id,
                    'pack_id' => $cart->pack_id,
                    'product_name' => $pack->title ?? $pack->name ?? 'پکیج',
                    'quantity' => (int) $cart->quantity,
                    'price' => $unitPrice,
                    'total' => $lineTotal,
                    'img' => $pack->image ?: 'default.jpg',
                ];
            }
        }

        return response()->json([
            'success' => true,
            'carts' => $cartData,
            'total_price' => $totalPrice,
            'count' => $carts->sum('quantity'),
        ]);
    }

    public function list()
    {



        $comments = staticUser::all();
        $support_informations = support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();

        $user = Auth::user();
        $flag = false;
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

                $is_mainpicture = '';
                $galleryPicture = [];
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

            // ویژگی‌ها و قیمت پیش‌فرض محصول متغیر
            $this->applyDefaultVariant($product);

            // دریافت تصویر اصلی محصول
            $mainImage = $product->medias
                ->firstWhere('is_main', 1);

            // اگر تصویر اصلی ثبت نشده بود، اولین تصویر را انتخاب کن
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

            // محاسبه درصد تخفیف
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

        foreach ($newProducts as $product) {
            $prepareProduct($product);
        }
        return view('client.cart.userCartList', [
            'user'=>$user,
            'newProducts' => $newProducts,
            'logo'=>$logo ,
            'hero'=>$hero ,
            'SI'=>$support_informations ,
            'advertisement'=>$advertisement,
            'product_label'=>$product_label,
            'comments'=>$comments,
            'banner'=>$banner,
            'products'=>$products,
            'localCash'=>$localCash,
            'parentCategories'=>$parentCategories,
            'categories'=>$categories,
            'category_products'=>$category_products,
            'subCats'=>$subCats,
            'brands'=>$brands,
        ]);
    }

    public function packStore(Request $request)
    {
        $validated = $request->validate([
            'packId' => ['required', 'integer', 'exists:packs,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'userId' => ['nullable', 'integer'],
        ]);

        $userId = $this->resolveUserId($request);
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'برای ثبت سبد خرید، شناسه کاربر لازم است.',
            ], 422);
        }

        $packId = (int) $validated['packId'];
        $quantity = (int) ($validated['quantity'] ?? 1);

        $cart = carts::where('user_id', $userId)
            ->where('pack_id', $packId)
            ->whereNull('order_id')
            ->first();

        if ($cart) {
            $cart->quantity += $quantity;
            $cart->save();
        } else {
            $cart = carts::create([
                'pack_id' => $packId,
                'user_id' => $userId,
                'quantity' => $quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'cart' => $cart,
        ]);
    }

    public function packUpdate(Request $request)
    {
        $request->validate([
            'cart_id' => ['nullable', 'integer'],
            'packId' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $userId = $this->resolveUserId($request);

        $query = carts::where('user_id', $userId)
            ->whereNull('order_id')
            ->whereNotNull('pack_id');

        if ($request->filled('cart_id')) {
            $query->whereKey($request->input('cart_id'));
        } else {
            $query->where('pack_id', $request->input('packId'));
        }

        $cart = $query->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'پکیج در سبد خرید پیدا نشد.',
            ], 404);
        }

        $cart->quantity = (int) $request->input('quantity');
        $cart->save();

        return response()->json([
            'success' => true,
            'cart' => $cart->load('pack'),
        ]);
    }

    public function packDelete(Request $request)
    {
        $request->validate([
            'cart_id' => ['nullable', 'integer'],
            'packId' => ['nullable', 'integer'],
        ]);

        $userId = $this->resolveUserId($request);

        $query = carts::where('user_id', $userId)
            ->whereNull('order_id')
            ->whereNotNull('pack_id');

        if ($request->filled('cart_id')) {
            $query->whereKey($request->input('cart_id'));
        } else {
            $query->where('pack_id', $request->input('packId'));
        }

        $cart = $query->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'پکیج در سبد خرید پیدا نشد.',
            ], 404);
        }

        $cartId = $cart->id;
        $cart->delete();

        $remainingItems = carts::where('user_id', $userId)
            ->whereNull('order_id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'پکیج از سبد خرید حذف شد.',
            'cart_id' => $cartId,
            'count' => $remainingItems->sum('quantity'),
        ]);
    }

    public function checkout()
    {
        $provinces = province_city::where('parent', 0)->get();
        $cities = province_city::where('parent', 1)->get();
        $comments=staticUser::all();
        $support_informations=support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();
        // $product=product::find(8);
        $user=Auth::user();
        $flag=false;
        $localCash='cashSave';
        if($localCash=='cashSave'){
            if($user){
                $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
                if(count($user->carts)>0){
                    foreach ($user->carts as $cart) {
                        if($cart->product->medias){
                            foreach ($cart->product->medias as $media) {
                                if($media->is_main==1){
                                    $cart->product->path=$media->path;
                                }
                            }
                        }
                        if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
                            $campare = $cart->product->price - $cart->product->discunt;
                            $x = $campare / $cart->product->price;
                            $cart->product->percent = intval($x * 100);
                        }
                        
                        
                    }
                }
                $is_mainpicture='';
                $galleryPicture=[];
            }
        }
        $parentCategories=category::where('parent_id',0)->get();
        $subCats=$this->recursiveCategory1();
        $brands=brand::where('show_in_home',1)->get();

        $categories = category::has('products')->get();
        $category_products=[];
        if(isset($categories[0]->products)){
            foreach ($categories[0]->products as $product) {
                foreach($product->medias as $media){
                    if($media->is_main!=1){
                        $product->is_main_image=$media->path;
                    }else{
                        $product->is_main_image=$media->path;
                    }
                }
                $category_products[]=$product;
            }
        }
        $products=product::all();
        foreach ($products as $product) {
            foreach ($product->medias as $media) {
                if($media->is_main!=1){
                    $product->is_main_image=$media->path;
                }else{
                    $product->is_main_image=$media->path;
                }
            }
        }

        $prepareProduct = function ($product) {

            if (!$product) {
                return;
            }

            // ویژگی‌ها و قیمت پیش‌فرض محصول متغیر
            $this->applyDefaultVariant($product);

            // دریافت تصویر اصلی محصول
            $mainImage = $product->medias
                ->firstWhere('is_main', 1);

            // اگر تصویر اصلی ثبت نشده بود، اولین تصویر را انتخاب کن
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

            // محاسبه درصد تخفیف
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

        foreach ($newProducts as $product) {
            $prepareProduct($product);
        }
        return view('client.cart.checkoutForm', [
            'provinces' => $provinces,
            'cities' => $cities,
            'user'=>$user,
            'logo'=>$logo ,
            'hero'=>$hero ,
            'SI'=>$support_informations ,
            'advertisement'=>$advertisement,
            'product_label'=>$product_label,
            'comments'=>$comments,
            'banner'=>$banner,
            'products'=>$products,
            'localCash'=>$localCash,
            'parentCategories'=>$parentCategories,
            'categories'=>$categories,
            'category_products'=>$category_products,
            'newProducts'=>$newProducts,
            'subCats'=>$subCats,
            'brands'=>$brands,
        ]);
    }

    public function showCities(Request $request)
    {
        $request->validate([
            'provinceId' => ['required', 'integer'],
        ]);

        $cities = province_city::where('parent', $request->input('provinceId'))->get();

        return response()->json($cities);
    }
    public function recursiveCategory1(){
        $cat=category::where('parent_id',0)->first();
        $cats=category::where('parent_id',$cat->id)->with('children')->get();
        $result=$this->recursiveCategory2($cats->all());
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

            // رد شدن از دسته بندی اصلی
            if ($category->id == 1) {
                $result .= $this->recursiveCategory2($children);
                continue;
            }

            // شروع ستون دسته بندی
            $result .= "
                <div class='flex flex-col gap-5'>

                <!-- عنوان دسته بندی -->
                <a href='{$category->id}'
                   class='flex items-center gap-2 text-sm font-bold text-gray-800 whitespace-nowrap hover:text-blue-600 transition'>

                    <span class='text-gray-500'>‹</span>

                        <span>{$category->title}</span>

                        <span class='w-[2px] h-[17px] bg-red-500 mr-auto'></span>

                    </a>

                    <!-- زیر دسته بندی ها -->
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

            // بررسی زیرمجموعه های عمیق تر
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


    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($features->isEmpty()) {
            return [];
        }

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


}
