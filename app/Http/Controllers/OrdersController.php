<?php
namespace App\Http\Controllers;
use App\Models\address;
use App\Models\carts;
use App\Models\category;
use App\Models\orders;
use App\Models\product;
use App\Models\ProductFeatureValue;
use App\Models\User;
use App\Models\role_user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\headerSetting;

class OrdersController extends Controller
{
    public function create()
    {
        return view('user.order.create', []);
    }

    /**
     * تبدیل محصولات ارسالی checkout به آرایه
     */
    private function decodeCheckoutItems($items, string $field): array
    {
        if (is_string($items)) {
            $items = json_decode($items, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    $field => 'اطلاعات اقلام سفارش معتبر نیست.',
                ]);
            }
        }

        if ($items === null || $items === '') {
            return [];
        }

        if (!is_array($items)) {
            throw ValidationException::withMessages([
                $field => 'ساختار اقلام سفارش معتبر نیست.',
            ]);
        }

        return $items;
    }

    /**
     * ساخت snapshot مسیر ویژگی‌ها از leaf تا ریشه
     */
    private function buildFeatureSnapshot(ProductFeatureValue $value): array
    {
        $snapshot = [];
        $current = $value;
        $visited = [];

        while ($current && !in_array((int) $current->id, $visited, true)) {
            $visited[] = (int) $current->id;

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
     * دریافت قیمت نهایی محصول از دیتابیس
     */
    private function resolveOrderUnitPrice(
        product $product,
        ?ProductFeatureValue $featureValue
    ): int {
        if ($featureValue) {
            if ($featureValue->special_price !== null) {
                return (int) $featureValue->special_price;
            }

            if ($featureValue->original_price !== null) {
                return (int) $featureValue->original_price;
            }
        }

        if (
            $product->secondary_price !== null &&
            (int) $product->secondary_price > 0
        ) {
            return (int) $product->secondary_price;
        }

        return (int) ($product->primary_price ?? 0);
    }

    /**
     * دریافت قیمت اصلی محصول
     */
    private function resolveOriginalUnitPrice(
        product $product,
        ?ProductFeatureValue $featureValue,
        int $finalUnitPrice
    ): int {
        if ($featureValue) {
            $originalPrice = (int) (
                $featureValue->original_price ?? $finalUnitPrice
            );
        } else {
            $originalPrice = (int) (
                $product->primary_price ?? $finalUnitPrice
            );
        }

        return max($originalPrice, $finalUnitPrice);
    }

    /**
     * ثبت سفارش
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'family' => ['required', 'string', 'max:191'],
            'phoneNumber' => ['required', 'string', 'max:30'],
            'cityId' => ['required', 'integer', 'exists:province_cities,id'],
            'location' => ['required', 'string', 'max:2000'],
            'receipt' => ['required', 'image', 'max:5120'],
            'postalCode' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:191'],
            'products' => ['nullable'],
            'packs' => ['nullable'],
            'description' => ['nullable', 'string'],
            'descriptoin' => ['nullable', 'string'],
        ], [
            'name.required' => 'وارد کردن نام ضروری است.',
            'family.required' => 'وارد کردن نام خانوادگی ضروری است.',
            'phoneNumber.required' => 'وارد کردن شماره تلفن ضروری است.',
            'cityId.required' => 'انتخاب شهر ضروری است.',
            'location.required' => 'وارد کردن آدرس ضروری است.',
            'receipt.required' => 'بارگذاری رسید پرداخت ضروری است.',
            'receipt.image' => 'فایل رسید باید تصویر باشد.',
            'receipt.max' => 'حجم تصویر رسید نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $products = $this->decodeCheckoutItems(
            $request->input('products'),
            'products'
        );

        $packs = $this->decodeCheckoutItems(
            $request->input('packs'),
            'packs'
        );

        if (empty($products) && empty($packs)) {
            throw ValidationException::withMessages([
                'products' => 'سبد خرید خالی است. لطفاً ابتدا محصولی به سبد خرید اضافه کنید.',
            ]);
        }

        // نرمال‌سازی محصولات
        $products = array_values(array_map(function ($item) {
            if (!is_array($item)) {
                return [];
            }

            return [
                'product_id' => (int) ($item['product_id'] ?? $item['id'] ?? 0),
                'feature_value_id' => !empty($item['feature_value_id'])
                    ? (int) $item['feature_value_id']
                    : null,
                'quantity' => (int) ($item['quantity'] ?? 0),
            ];
        }, $products));

        // نرمال‌سازی پکیج‌ها
        $packs = array_values(array_map(function ($item) {
            if (!is_array($item)) {
                return [];
            }

            return [
                'pack_id' => (int) ($item['pack_id'] ?? $item['id'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 0),
            ];
        }, $packs));

        foreach ($products as $item) {
            if ($item['product_id'] < 1 || $item['quantity'] < 1) {
                throw ValidationException::withMessages([
                    'products' => 'شناسه یا تعداد یکی از محصولات سبد خرید معتبر نیست.',
                ]);
            }
        }

        foreach ($packs as $item) {
            if ($item['pack_id'] < 1 || $item['quantity'] < 1) {
                throw ValidationException::withMessages([
                    'packs' => 'شناسه یا تعداد یکی از پکیج‌های سبد خرید معتبر نیست.',
                ]);
            }
        }

        // در نسخه فعلی، منطق ذخیره پکیج‌ها غیرفعال است؛
        // جلوگیری می‌کنیم از ثبت سفارش خالی در صورت ارسال صرفاً پکیج.
        if (!empty($packs)) {
            throw ValidationException::withMessages([
                'packs' => 'ثبت پکیج در سفارش هنوز در این بخش فعال نشده است.',
            ]);
        }

        // ذخیره تصویر رسید
        $receipt = $request->file('receipt');

        $receiptName = now()->format('YmdHis')
            . '_' . Str::uuid()
            . '.' . $receipt->getClientOriginalExtension();

        $receiptPath = $receipt->storeAs(
            'receipts',
            $receiptName,
            'public'
        );

        if (!$receiptPath) {
            return back()->withInput()->withErrors([
                'receipt' => 'ذخیره فایل رسید انجام نشد. لطفاً دوباره تلاش کنید.',
            ]);
        }

        $name = $request->input('name');
        $family = $request->input('family');
        $cityId = (int) $request->input('cityId');
        $addressText = $request->input('location');
        $postalCode = $request->input('postalCode');
        $phoneNumber = $request->input('phoneNumber');
        $email = $request->input('email');
        $discuntCode_id = $request->input('discuntCode');

        $totalPrice = $request->input('totalPrice', 0);

        $totalPrice = str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٬', ',', ' '],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '', '', ''],
            (string) $totalPrice
        );

        $totalPrice = (int) $totalPrice;

        $province_id = $request->input('province_id');
        $description = $request->input(
            'description',
            $request->input('descriptoin')
        );

        $password =Hash::make(1234);
         

        try {
            DB::transaction(function () use (
                $name,
                $family,
                $cityId,
                $addressText,
                $postalCode,
                $phoneNumber,
                $email,
                $description,
                $password,
                $discuntCode_id,
                $totalPrice,
                $province_id,
                $receiptPath,
                $products,
                $packs
            ) {

                // ثبت یا بروزرسانی کاربر
                $userData = [
                    'name' => $name,
                    'family' => $family,
                    'phoneNumber' => $phoneNumber,
                    'email' => $email,
                ];

                if ($password !== null) {
                    $userData['password'] = $password;
                }

                User::upsert(
                    [$userData],
                    ['phoneNumber'],
                    $password !== null
                        ? ['name', 'family', 'email', 'password']
                        : ['name', 'family', 'email']
                );

                $user = User::where('phoneNumber', $phoneNumber)
                    ->firstOrFail();

                $userRoleIds = $user->roles
                    ->pluck('id')
                    ->map(fn($id) => (int) $id)
                    ->all();

                Auth::login($user);

                if (
                    !in_array(1, $userRoleIds, true) &&
                    !in_array(2, $userRoleIds, true)
                ) {
                    role_user::firstOrCreate([
                        'role_id' => 2,
                        'user_id' => $user->id,
                    ]);
                }

                // ثبت آدرس مطابق نام‌گذاری اصلی پروژه
                $address = address::firstOrCreate([
                    'user_id' => $user->id,
                    'city_id' => $cityId,
                    'location' => $addressText,
                    'phoneNumber' => $user->phoneNumber,
                    'postalCode' => $postalCode,
                    'province_id' => $province_id,
                    'title' => 'بدون عنوان',
                ]);

                // تاریخ و ساعت
                $dateTime = explode(' ', (string) verta());

                $date = isset($dateTime[0])
                    ? implode('/', explode('-', $dateTime[0]))
                    : now()->format('Y/m/d');

                $time = isset($dateTime[1])
                    ? implode(':', array_slice(explode(':', $dateTime[1]), 0, 2))
                    : now()->format('H:i');

                // ایجاد سفارش
                $order = orders::create([
                    'user_id' => $user->id,
                    'description' => $description,
                    'receipt' => $receiptPath,
                    'onlinePayment' => 0,
                    'address_id' => $address->id,
                    'order_status_id' => 1,
                    'discuntCode_id' => $discuntCode_id ?? null,
                    'cost' => $totalPrice,
                    'date' => $date,
                    'time' => $time,
                ]);

                $order->update([
                    'order_code' => '100' . $order->id,
                ]);

                // ثبت محصولات
                foreach ($products as $item) {

                    $dbProduct = product::query()
                        ->lockForUpdate()
                        ->find($item['product_id']);

                    if (!$dbProduct) {
                        throw ValidationException::withMessages([
                            'products' => 'یکی از محصولات سبد خرید دیگر وجود ندارد.',
                        ]);
                    }

                    $hasVariableFeatures = DB::table('product_features')
                        ->where('product_id', $dbProduct->id)
                        ->whereNull('parent_value_id')
                        ->exists();

                    $featureValue = null;
                    $featureValueId = $item['feature_value_id'];

                    if ($hasVariableFeatures && !$featureValueId) {
                        throw ValidationException::withMessages([
                            'products' => "برای محصول «{$dbProduct->title}» باید یک ترکیب نهایی انتخاب شود.",
                        ]);
                    }

                    if (!$hasVariableFeatures && $featureValueId) {
                        throw ValidationException::withMessages([
                            'products' => "محصول «{$dbProduct->title}» ساده است و ترکیب ویژگی ندارد.",
                        ]);
                    }

                    if ($featureValueId) {

                        $featureValue = ProductFeatureValue::query()
                            ->with(['feature.parentValue.feature'])
                            ->lockForUpdate()
                            ->find($featureValueId);

                        if (
                            !$featureValue ||
                            !$featureValue->feature ||
                            (int) $featureValue->feature->product_id !== (int) $dbProduct->id
                        ) {
                            throw ValidationException::withMessages([
                                'products' => "ترکیب انتخاب‌شده برای محصول «{$dbProduct->title}» معتبر نیست.",
                            ]);
                        }

                        // بررسی نهایی بودن مقدار ویژگی
                        $hasChildren = DB::table('product_features')
                            ->where('parent_value_id', $featureValue->id)
                            ->exists();

                        if ($hasChildren) {
                            throw ValidationException::withMessages([
                                'products' => "برای محصول «{$dbProduct->title}» باید آخرین زیرمقدار ویژگی انتخاب شود.",
                            ]);
                        }

                        // بررسی موجودی ویژگی
                        $availableCount = (int) $featureValue->count;

                        if ($item['quantity'] > $availableCount) {
                            throw ValidationException::withMessages([
                                'products' => "موجودی ترکیب «{$featureValue->name}» برای محصول «{$dbProduct->title}» کافی نیست.",
                            ]);
                        }

                        $featureValue->decrement(
                            'count',
                            $item['quantity']
                        );

                    } else {

                        // بررسی موجودی محصول ساده
                        $availableCount = (int) ($dbProduct->count ?? 0);

                        if ($item['quantity'] > $availableCount) {
                            throw ValidationException::withMessages([
                                'products' => "موجودی محصول «{$dbProduct->title}» کافی نیست.",
                            ]);
                        }

                        $dbProduct->decrement(
                            'count',
                            $item['quantity']
                        );
                    }

                    // قیمت نهایی محصول
                    $unitPrice = $this->resolveOrderUnitPrice(
                        $dbProduct,
                        $featureValue
                    );

                    // قیمت اصلی محصول
                    $originalUnitPrice = $this->resolveOriginalUnitPrice(
                        $dbProduct,
                        $featureValue,
                        $unitPrice
                    );

                    // ذخیره مشخصات ویژگی‌ها
                    $snapshotOptions = $featureValue
                        ? $this->buildFeatureSnapshot($featureValue)
                        : null;

                    // ذخیره محصول در سفارش
                    carts::create([
                        'product_id' => $dbProduct->id,
                        'feature_value_id' => $featureValue?->id,
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'quantity' => $item['quantity'],

                        'snapshot_title' => $dbProduct->title,
                        'snapshot_options' => $snapshotOptions,
                        'snapshot_sku' => null,

                        'original_unit_price' => $originalUnitPrice,
                        'final_unit_price' => $unitPrice,

                        'unit_price' => $unitPrice,
                        'line_total' => $unitPrice * $item['quantity'],
                    ]);
                }

                // ثبت پکیج‌ها
                // foreach ($packs as $item) {

                //     $pack = \App\Models\pack::query()
                //         ->lockForUpdate()
                //         ->find($item['pack_id']);

                //     if (!$pack) {
                //         throw ValidationException::withMessages([
                //             'packs' => 'یکی از پکیج‌های سبد خرید دیگر وجود ندارد.',
                //         ]);
                //     }

                //     $originalUnitPrice = (int) (
                //         $pack->primary_price ?? 0
                //     );

                //     $unitPrice = (
                //         $pack->secondary_price !== null &&
                //         (int) $pack->secondary_price > 0
                //     )
                //         ? (int) $pack->secondary_price
                //         : $originalUnitPrice;

                //     $originalUnitPrice = max(
                //         $originalUnitPrice,
                //         $unitPrice
                //     );

                //     carts::create([
                //         'pack_id' => $pack->id,
                //         'user_id' => $user->id,
                //         'order_id' => $order->id,
                //         'quantity' => $item['quantity'],

                //         'snapshot_title' => $pack->title
                //             ?? $pack->name
                //             ?? 'پکیج',

                //         'original_unit_price' => $originalUnitPrice,
                //         'final_unit_price' => $unitPrice,

                //         'unit_price' => $unitPrice,
                //         'line_total' => $unitPrice * $item['quantity'],
                //     ]);
                // }
            });

        } catch (\Throwable $exception) {

            Storage::disk('public')->delete($receiptPath);

            throw $exception;
        }

        return redirect('/')
            ->with('clearStorage', true)
            ->with('message', 'سفارش شما با موفقیت ثبت شد.');
    }

    /**
     * لیست سفارش‌ها در پنل مدیریت
     */
    public function list()
    {
        $logo = headerSetting::first();
        $orders = orders::with([
            'user',
            'state',
            'address',
            'carts.product',
            // 'carts.pack',
            'carts.featureValue',
        ])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        $categories = category::with('products')
            ->has('products')
            ->get();

        $products = product::where('show_in_home', 1)
            ->with('medias')
            ->get();

        foreach ($products as $product) {
            $mainMedia = $product->medias->firstWhere('is_main', 1);

            $product->mainImg = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';
        }

        return view('admin.order.list', [
            'categories' => $categories,
            'logo' => $logo,
            'products' => $products,
            'orders' => $orders,
        ]);
    }

    /**
     * سفارش‌های کاربر
     */
    public function userOrders()
    {
        $logo = headerSetting::first();
        $orders = Auth::user()->orders()
            ->with([
                'user',
                'state',
                'address',
                'carts.product',
                'carts.featureValue',
            ])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        $categories = category::with('products')
            ->has('products')
            ->get();

        $products = product::where('show_in_home', 1)
            ->with('medias')
            ->get();

        foreach ($products as $product) {
            $mainMedia = $product->medias->firstWhere('is_main', 1);

            $product->mainImg = $mainMedia
                ? $mainMedia->media_path
                : 'defaultPicture.png';
        }

        return view('client.order.userOrders', [
            'categories' => $categories,
            'logo' => $logo,
            'products' => $products,
            'orders' => $orders,
        ]);
    }

    /**
     * دریافت جزئیات سفارش و محاسبه مبالغ فاکتور
     */
    public function showItems(orders $order)
    {
        $order->load([
            'user',
            'state',
            'address',
            'carts' => function ($query) {
                $query->with([
                    'product.medias',
                    // 'pack',
                    'featureValue.feature.parentValue.feature',
                ]);
            },
        ]);

        $orderTotal = 0;
        $productsFinalTotal = 0;

        foreach ($order->carts as $cart) {
            if ($cart->product) {
                // در مدل محصول نام رابطه medias است؛ فرانت فعلی media می‌خواند.
                $cart->product->setAttribute('media', $cart->product->medias);
            }

            $quantity = (int) ($cart->quantity ?? 0);

            $finalUnitPrice = (int) (
                $cart->final_unit_price
                ?? $cart->unit_price
                ?? 0
            );

            $finalTotal = (int) (
                $cart->line_total
                ?? ($finalUnitPrice * $quantity)
            );

            $originalUnitPrice = (int) (
                $cart->original_unit_price
                ?? $finalUnitPrice
            );

            $originalUnitPrice = max(
                $originalUnitPrice,
                $finalUnitPrice
            );

            $orderTotal += $originalUnitPrice * $quantity;
            $productsFinalTotal += $finalTotal;
        }

        $totalDiscount = max(
            0,
            $orderTotal - $productsFinalTotal
        );

        $shippingCost = (int) ($order->cost ?? 0);

        $order->setAttribute('orderTotal', $orderTotal);
        $order->setAttribute('totalDiscount', $totalDiscount);
        $order->setAttribute('productsFinalTotal', $productsFinalTotal);
        $order->setAttribute('shippingCost', $shippingCost);

        // هماهنگ‌سازی نام فیلد آدرس در خروجی
        if ($order->address) {
            $order->address->setAttribute(
                'address',
                $order->address->location
            );
        }

        return response()->json($order);
    }

    /**
     * خالی کردن سبد خرید کاربر
     */
    public function cancelAll(User $user)
    {
        carts::where('user_id', $user->id)
            ->whereNull('order_id')
            ->delete();

        return response()->json('ok');
    }

    /**
     * تغییر وضعیت سفارش
     */
    public function acceptOrder(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'status' => ['required', 'integer', 'in:1,2,3'],
        ]);

        $order = orders::with('state')->findOrFail($validated['order_id']);
        $currentStatus = (int) $validated['status'];

        // وضعیت ارسالی باید با وضعیت فعلی سفارش یکی باشد تا درخواست تکراری
        // یا قدیمی باعث جابه‌جایی اشتباه وضعیت نشود.
        if ((int) $order->order_status_id !== $currentStatus) {
            return response()->json([
                'message' => 'وضعیت سفارش تغییر کرده است؛ صفحه را به‌روزرسانی کنید.',
            ], 409);
        }

        $order->order_status_id = $currentStatus + 1;
        $order->save();
        $order->load('state');

        return response()->json($order);
    }

    /**
     * حذف سفارش و بازگرداندن موجودی کالاهای آن
     */
    public function deleteOrder(orders $order)
    {
        $receiptPath = $order->receipt;

        DB::transaction(function () use ($order) {
            $lockedOrder = orders::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            $orderCarts = carts::query()
                ->where('order_id', $lockedOrder->id)
                ->lockForUpdate()
                ->get();

            foreach ($orderCarts as $cart) {
                if (!empty($cart->feature_value_id)) {
                    $featureValue = ProductFeatureValue::query()
                        ->lockForUpdate()
                        ->find($cart->feature_value_id);

                    if ($featureValue) {
                        $featureValue->increment('count', (int) $cart->quantity);
                    }

                    continue;
                }

                if (!empty($cart->product_id)) {
                    $product = product::query()
                        ->lockForUpdate()
                        ->find($cart->product_id);

                    if ($product) {
                        $product->increment('count', (int) $cart->quantity);
                    }
                }
            }

            carts::where('order_id', $lockedOrder->id)->delete();
            $lockedOrder->delete();
        });

        if ($receiptPath) {
            Storage::disk('public')->delete($receiptPath);
        }

        return response()->json([
            'success' => true,
            'message' => 'سفارش با موفقیت حذف شد.',
        ]);
    }
}
