@extends('header')

@section('title')
    {{ $product->title }}
@endsection

@section('content')

@php
    $hasFeatures = !empty($product->product_features);
    $hasAttributes = count($product->attributes) > 0;
    $primary = (int) ($product->primary_price ?? 0);
    $special = (int) ($product->secondary_price ?? 0);
    // تخفیف اولیه فقط برای محصول ساده؛ محصول ویژگی‌دار را JS مدیریت می‌کند
    $hasDiscount = !$hasFeatures && $special > 0 && $primary > $special;
    $discountPercent = $hasDiscount ? (int) round((1 - $special / $primary) * 100) : 0;
    // داده‌های نمایشی (استاتیک)
    $reviews = collect([
        (object) ['name' => 'مریم', 'rating' => 5, 'text' => 'کیفیت عالی و بوی خوبی داره، خیلی سریع خشک می‌شه.'],
        (object) ['name' => 'علی', 'rating' => 5, 'text' => 'برای کیف و محل کار خیلی کاربردیه. ارسال هم سریع بود.'],
    ]);
    $relatedProducts = collect([
        (object) ['title' => 'ژل ضدعفونی کننده', 'price' => 89000, 'image_url' => asset('assets/images/related-gel.png')],
        (object) ['title' => 'اسپری ضدعفونی کننده', 'price' => 79000, 'image_url' => asset('assets/images/related-spray.png')],
        (object) ['title' => 'دستمال مرطوب ضدعفونی', 'price' => 69000, 'image_url' => asset('assets/images/related-wipes.png')],
    ]);
    $tabs = [
        'desc' => 'توضیحات محصول',
        'specs' => 'مشخصات فنی',
        'reviews' => 'نظرات کاربران',
    ];
@endphp

<div class="pp-page bg-gradient-to-b from-sky-50 via-white to-sky-50 text-slate-800 pb-28 lg:pb-12"
     style="--pastel-purple:#0F8B8D; --cream-color:#EAF5F8;">
    <div class="mx-auto w-11/12 px-4 pt-6 sm:px-6">

        {{-- breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-6 flex w-fit max-w-full items-center gap-2 rounded-xl bg-sky-50 px-4 py-2 text-xs text-slate-500 shadow-sm shadow-sky-100">
            <a href="{{ url('/') }}" class="shrink-0 hover:text-teal-600">فروشگاه وفادار طب</a>
            <span>/</span>
            <a href="{{ route('product.single', $product->id) }}" class="truncate text-slate-700">{{ $product->title }}</a>
        </nav>

        <section id="singleProduct" class="grid items-start gap-8 lg:grid-cols-2 lg:gap-14">

            {{-- گالری --}}
            <div class="mx-auto w-full min-w-0 max-w-lg lg:order-2 lg:max-w-none">
                <div class="group relative aspect-square overflow-hidden rounded-[2rem] bg-sky-100 shadow-lg shadow-sky-100">
                    <img id="mainImage" src="{{ $mainImage }}" alt="{{ $product->title }}"
                         class="gallery_pack_single_primary_img h-full w-full cursor-zoom-in object-cover transition duration-500 group-hover:scale-105">
                    <button type="button" id="ppZoomBtn" aria-label="بزرگنمایی"
                            class="absolute left-4 top-4 flex size-11 cursor-pointer items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                </div>

                @if ($galleryMedia->isNotEmpty())
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-1 touch-pan-x" style="scrollbar-width:none;">
                        <div class="gallery w-20 shrink-0 cursor-pointer overflow-hidden rounded-2xl border-2 border-blue-500 sm:w-24">
                            <div class="gallery_pack_single aspect-square">
                                <img class="size-full object-cover" loading="lazy" src="{{ $mainImage }}" alt="{{ $product->title }}">
                            </div>
                        </div>
                        @foreach ($galleryMedia as $media)
                            <div class="gallery w-20 shrink-0 cursor-pointer overflow-hidden rounded-2xl border-2 border-transparent sm:w-24">
                                <div class="gallery_pack_single aspect-square">
                                    <img class="size-full object-cover" loading="lazy" src="{{ asset('storage/' . $media->media_path) }}" alt="{{ $product->title }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- اطلاعات محصول --}}
            <div class="flex min-w-0 flex-col gap-6 lg:order-1">
                <div>
                    @unless ($hasFeatures)
                        @if (($product->count ?? 0) > 0)
                            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-1.5 text-xs font-medium text-emerald-700">
                                <span class="size-2 rounded-full bg-emerald-500"></span> موجود در انبار
                            </span>
                        @else
                            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-rose-50 px-4 py-1.5 text-xs font-medium text-rose-700">
                                <span class="size-2 rounded-full bg-rose-500"></span> ناموجود
                            </span>
                        @endif
                    @endunless

                    <h1 class="text-2xl font-extrabold leading-relaxed text-slate-900 sm:text-4xl sm:leading-snug">{{ $product->title }}</h1>

                    @if ($product->brand)
                        <p class="mt-2 text-sm text-slate-500">{{ $product->brand->title }}</p>
                    @endif

                    @if ($reviews->isNotEmpty())
                        <p class="mt-3 flex items-center gap-2 text-sm">
                            <span class="text-lg text-amber-400">★</span>
                            <span class="font-bold">{{ number_format($reviews->avg('rating'), 1) }}</span>
                            <span class="text-xs text-slate-500">({{ $reviews->count() }} نظر)</span>
                        </p>
                    @endif

                    @if ($product->summary)
                        <p class="mt-4 text-sm leading-8 text-slate-500">{{ $product->summary }}</p>
                    @endif
                </div>

                @if ($hasFeatures)
                    <div class="space-y-4 border-t border-slate-200 pt-5" id="productFeatureSelector">
                        <div>
                            <h3 class="text-sm font-bold">انتخاب ویژگی‌های محصول</h3>
                            <p class="mt-1 text-xs text-slate-400">برای مشاهده گزینه‌های بعدی، ابتدا یک مورد را انتخاب کنید.</p>
                        </div>
                        <div id="productFeatureLevels" class="space-y-4"></div>
                        <p id="featureSelectionHint" class="text-xs text-slate-400">لطفاً ویژگی‌های محصول را انتخاب کنید.</p>
                    </div>
                @endif

                {{-- قیمت و خرید --}}
                <div class="products border-t border-slate-200 pt-5" data-product-id="{{ $product->id }}">
                    <div class="flex flex-wrap items-baseline gap-x-6 gap-y-2" id="priceBox">
                        <div class="{{ $hasDiscount ? 'flex' : 'hidden' }} items-center gap-2 secondary-price" id="featureOldPriceWrap">
                            <span class="in-fa abolished text-xl text-slate-400 line-through" id="featureOldPrice">{{ $hasDiscount ? number_format($primary) : '' }}</span>
                            <span class="{{ $hasDiscount ? '' : 'hidden' }} percent in-fa rounded-full bg-rose-50 px-2 py-1 text-xs font-medium text-rose-600" id="featureDiscount">{{ $hasDiscount ? $discountPercent . '٪' : '' }}</span>
                        </div>
                        <div class="flex items-baseline gap-2 text-slate-900">
                            <span class="in-fa mainPrice text-3xl font-extrabold sm:text-4xl" id="featureMainPrice">{{ number_format($product->secondary_price ?: $product->primary_price) }}</span>
                            <span class="text-base font-semibold">تومان</span>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-3">
                        <div class="addToCartBtns hidden h-14 min-w-0 flex-1 lg:block sm:h-16"
                             data-product-id="{{ $product->id }}"
                             data-count="{{ $product->count ?? 0 }}"
                             data-value-ids="[]"
                             data-feature-value-id=""
                             data-cart-key="product:{{ $product->id }}"
                             data-original-price="{{ $product->primary_price ?? 0 }}"
                             data-special-price="{{ $product->secondary_price ?? '' }}"
                             data-selected-features="[]">
                            <button type="button"
                                    {{ ($product->count ?? 0) < 1 ? 'disabled' : '' }}
                                    onclick="addToCart(this)"
                                    aria-label="افزودن به سبد خرید"
                                    title="افزودن به سبد خرید"
                                    data-product-id="{{ $product->id }}"
                                    class="grid h-full w-full cursor-pointer place-items-center rounded-2xl bg-teal-600 px-3 text-base font-bold text-white shadow-lg shadow-teal-600/25 transition hover:bg-teal-700 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50">
                                افزودن به سبد خرید
                            </button>
                        </div>

                        <button type="button" id="ppWishBtn" data-id="{{ $product->id }}" aria-label="افزودن به علاقه‌مندی‌ها" aria-pressed="false"
                                class="flex size-14 shrink-0 cursor-pointer items-center justify-center rounded-2xl border border-slate-100 bg-white text-slate-700 shadow-sm transition hover:text-rose-500 active:scale-90 sm:size-16">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                        </button>
                    </div>

                    <p class="mt-2 hidden text-xs text-rose-500" data-feature-stock-message></p>
                </div>

                <div class="grid grid-cols-3 gap-2 rounded-2xl bg-sky-50 px-3 py-5 text-center text-xs text-slate-600 sm:text-sm">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="size-7 text-blue-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        ضمانت اصالت کالا
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <svg class="size-7 text-blue-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M1 3h15v13H1zM16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2"/><circle cx="18.5" cy="18.5" r="2"/></svg>
                        ارسال سریع
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <svg class="size-7 text-blue-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1v-7h3zM3 19a2 2 0 0 0 2 2h1v-7H3z"/></svg>
                        پشتیبانی ۲۴/۷
                    </div>
                </div>
            </div>
        </section>

        {{-- تب‌ها --}}
            <section class="mt-12 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-xl shadow-sky-100/70">
                <div role="tablist" class="flex overflow-x-auto border-b border-slate-100 bg-sky-50/60">
                    @foreach ($tabs as $key => $label)
                        <button type="button" role="tab" data-pp-tab="{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                class="flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm {{ $loop->first ? 'border-teal-600 bg-white text-slate-900' : 'border-transparent text-slate-500' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                    <div role="tabpanel" data-pp-panel="desc" class="{{ array_key_first($tabs) === 'desc' ? '' : 'hidden' }} break-words p-6 text-sm leading-9 text-slate-600 sm:p-10">
                        @if ($product->description)
                            {!! $product->description !!}
                        @else
                            <p class="text-slate-400">برای این محصول هنوز توضیحاتی ثبت نشده است.</p>
                        @endif
                    </div>

                    <div role="tabpanel" data-pp-panel="specs" class="{{ array_key_first($tabs) === 'specs' ? '' : 'hidden' }} p-6 sm:p-10">
                        <dl class="divide-y divide-slate-100 text-sm">
                            @if (!$hasAttributes)
                                <p class="text-slate-400">مشخصاتی ثبت نشده است.</p>
                            @endif
                            @foreach ($product->attributes ?? [] as $attribute)
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-slate-500">{{ $attribute['key'] }}</dt>
                                    <dd class="font-medium">
                                        @if (($attribute['key'] ?? '') === 'رنگ')
                                            <div class="size-7 rounded-full border border-gray-300 shadow-sm" style="background-color: {{ $attribute['value'] }}"></div>
                                        @else
                                            {{ $attribute['value'] }}
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div role="tabpanel" data-pp-panel="reviews" class="{{ array_key_first($tabs) === 'reviews' ? '' : 'hidden' }} p-6 sm:p-10 ">

                            <form id="ppReviewForm" action="#" method="post" class="mt-8 space-y-4 rounded-2xl bg-sky-50 p-5">
                                <h3 class="font-bold">دیدگاه خود را ثبت کنید</h3>
                                <select name="rating" required aria-label="امتیاز" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
                                    <option value="">امتیاز شما</option>
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}">{{ str_repeat('★', $i) }}</option>
                                    @endfor
                                </select>
                                <input type="text" name="name" required placeholder="نام شما" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
                                <textarea name="text" rows="3" required placeholder="متن دیدگاه..." class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm"></textarea>
                                <button type="submit" class="cursor-pointer rounded-xl bg-teal-600 px-8 py-3 text-sm font-semibold text-white hover:bg-teal-700">ثبت دیدگاه</button>
                                <p id="ppReviewNotice" role="alert" class="hidden text-sm text-rose-600">ثبت دیدگاه فعلاً نمایشی است و ذخیره نمی‌شود.</p>
                            </form>
                            <div class="space-y-4">
                                @forelse ($reviews as $review)
                                    <div class="rounded-2xl border border-slate-100 p-4">
                                        <div class="flex items-center justify-between">
                                            <strong>{{ $review->name }}</strong>
                                            <span class="text-amber-400" dir="ltr">{{ str_repeat('★', (int) $review->rating) }}</span>
                                        </div>
                                        <p class="mt-2 text-sm leading-8 text-slate-600">{{ $review->text }}</p>
                                    </div>
                                @empty
                                    <p class="text-sm text-slate-400">هنوز دیدگاهی ثبت نشده است.</p>
                                @endforelse
                            </div>
                    </div>
            </section>

        {{-- محصولات مشابه --}}
            <section class="mt-14">
                <div class="mb-6 flex items-center gap-4">
                    <span class="h-px flex-1 bg-sky-200"></span>
                    <h2 class="text-xl font-extrabold text-slate-900">محصولات مشابه</h2>
                    <span class="h-px flex-1 bg-sky-200"></span>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                    @forelse ($relatedProducts as $related)
                        <a href="#" class="group overflow-hidden rounded-2xl bg-white shadow-lg shadow-sky-100/80 transition hover:-translate-y-1">
                            @if (!empty($related->image_url ?? null))
                                <div class="overflow-hidden bg-sky-50">
                                    <img src="{{ $mainImage }}"  loading="lazy" class="aspect-[10/7] w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>
                            @endif
                            <div class="p-4 text-center">
                                <h3 class="font-medium">{{ $related->title }}</h3>
                                <p class="mt-3 font-bold"><span class="in-fa">{{ number_format($related->price) }}</span> <span class="text-sm">تومان</span></p>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full text-center text-sm text-slate-400">محصول مشابهی پیدا نشد.</p>
                    @endforelse
                </div>
            </section>
    </div>
</div>

{{-- لایت‌باکس --}}
<div id="ppLightbox" class="invisible fixed inset-0 z-[22223] flex items-center justify-center bg-slate-900/80 p-4 opacity-0 transition-all duration-300">
    <button type="button" id="ppLightboxClose" aria-label="بستن" class="absolute right-4 top-4 flex size-11 cursor-pointer items-center justify-center rounded-full bg-white text-2xl">×</button>
    <img id="ppLightboxImg" alt="{{ $product->title }}" class="max-h-[85vh] max-w-full rounded-3xl">
</div>

    <!-- login popup -->
    <div class="w-full h-svh bg-black/30 transition-all duration-300 fixed top-0 right-0 z-[22222] pt-[5%] opacity-0 invisible"
         id="login">
        <div class="size-full relative">
            <div class="absolute size-10 right-[30%] -top-[10%] cursor-pointer bg-white rounded-full flex flex-row justify-center items-center"
                 onclick="login('close')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 384 512">
                    <path fill="var(--color-fill)"
                          d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8 0-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8 0-45.3 0s-32.8 12.5 0 45.3L146.7 256 41.4 361.4c-12.5-12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5-12.5 32.8 0 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                </svg>
            </div>

            <div class="kt-card max-w-[370px] m-auto transition-all duration-300 opacity-0 scale-75">
                <form action="{{ route('user.check') }}" method="post" class="flex flex-col gap-5 p-10 bg-white">
                    @csrf

                    <div class="text-center mb-2.5">
                        <h3 class="text-lg font-medium text-mono leading-none mb-2.5">ورود</h3>
                        <div class="flex items-center justify-center">
                            <span class="text-sm text-secondary-foreground me-1.5">اکانت ندارید؟</span>
                            <a href="{{ route('user.store') }}" class="text-sm">ثبت نام</a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="#" class="kt-btn kt-btn-outline flex items-center justify-center">
                            <img src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/google.svg"
                                 class="size-3.5 shrink-0" alt="Google">
                            استفاده از گوگل
                        </a>

                        <a href="#" class="kt-btn kt-btn-outline flex items-center justify-center">
                            <img src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/apple-black.svg"
                                 class="size-3.5 shrink-0" alt="Apple">
                            استفاده از اپل
                        </a>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="border-t border-[#eeeaeb] w-full"></span>
                        <span class="text-xs text-[#1b1718] uppercase">یا</span>
                        <span class="border-t border-[#eeeaeb] w-full"></span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="phoneNumber" class="kt-form-label text-[#0b0809]">شماره تلفن</label>
                        <input type="tel" inputmode="numeric" name="phoneNumber" id="phoneNumber"
                               class="kt-input" placeholder="09141234567" required>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="password" class="kt-form-label text-[#0b0809]">گذرواژه</label>
                        <input type="password" name="password" id="password" class="kt-input outline-none" required>
                    </div>

                    <div class="flex flex-row justify-start items-center">
                        <span class="text-sm text-[#0b0809] mr-2 flex flex-row justify-start items-center">
                            گذرواژه خود را
                            <a href="#" class="text-blue-500 mr-1">فراموش کردم</a>
                        </span>
                    </div>

                    <button type="submit"
                            class="py-1.5 rounded-md text-white text-sm font-bold bg-[#2b7fff] cursor-pointer hover:bg-[#2b7fff]/90">
                        ورود
                    </button>
                </form>
            </div>
        </div>
    </div>
    <!-- /login popup -->

<!-- buy bar (mobile) -->
<div class="fixed bottom-0 right-0 z-40 w-full border-t border-slate-100 bg-white px-3 py-3 text-slate-800 shadow-2xl lg:hidden">
    <div class="flex items-center justify-between gap-3">
        <div class="addToCartBtns h-12 w-1/2"
             data-product-id="{{ $product->id }}"
             data-count="{{ $product->count ?? 0 }}"
             data-value-ids="[]"
             data-feature-value-id=""
             data-cart-key="product:{{ $product->id }}"
             data-original-price="{{ $product->primary_price ?? 0 }}"
             data-special-price="{{ $product->secondary_price ?? '' }}"
             data-selected-features="[]">
            <button type="button"
                    {{ ($product->count ?? 0) < 1 ? 'disabled' : '' }}
                    onclick="addToCart(this)"
                    aria-label="افزودن به سبد خرید"
                    title="افزودن به سبد خرید"
                    data-product-id="{{ $product->id }}"
                    class="grid h-full w-full cursor-pointer place-items-center rounded-xl bg-teal-600 px-3 text-xs font-bold text-white active:scale-95 disabled:cursor-not-allowed disabled:opacity-50">
                افزودن به سبد خرید
            </button>
        </div>

        <div class="flex items-center gap-2 text-sm" id="footer-price">
            <span class="{{ $hasDiscount ? '' : 'hidden' }} in-fa abolished text-xs font-bold text-gray-400 line-through" id="mobileOldPrice">{{ $hasDiscount ? number_format($primary) : '' }}</span>
            <span class="in-fa mainPrice font-bold" id="mobileMainPrice">{{ number_format($product->secondary_price ?: $product->primary_price) }}</span>
            <span class="text-xs font-medium">تومان</span>
        </div>
    </div>
</div>
<!-- /buy bar (mobile) -->

<script>
    window.productId = @json((string) $product->id);
    window.productFeatureTree = @json($product->product_features ?? []);

    // ---------- گالری ----------
    document.querySelectorAll('.gallery').forEach(item => {
        item.addEventListener('click', () => {
            const image = item.querySelector('img');
            const main = document.getElementById('mainImage');

            if (image && main) main.src = image.src;
        });
    });

    (() => {
        const tree = Array.isArray(window.productFeatureTree)
            ? window.productFeatureTree
            : [];

        const levels = document.getElementById('productFeatureLevels');
        const hint = document.getElementById('featureSelectionHint');
        const selectorExists = !!levels;
        const selectedPath = [];
        let selectedLeaf = null;

        const CART_ICON = `افزودن به سبد خرید`;

        const ADD_BTN_CLASS =
            'grid w-full h-full px-3 py-1.5 text-white font-bold text-xs shrink-0 place-items-center rounded-[7px] bg-[#0F8B8D] transition-all duration-200 hover:brightness-110 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5';

        const money = value => Number(value || 0).toLocaleString('fa-IR');
        const getValues = feature => Array.isArray(feature?.values) ? feature.values : [];
        const getChildren = value => Array.isArray(value?.children) ? value.children : [];

        const isDefaultValue = value =>
            value?.is_default === true ||
            value?.is_default === 1 ||
            value?.is_default === '1' ||
            value?.isDefault === true ||
            value?.isDefault === 1 ||
            value?.isDefault === '1';

        // ---------- ابزارهای سبد خرید ----------
        function getCartProducts() {
            try {
                const products = JSON.parse(localStorage.getItem('vafadarLocalStorageProducts') || '[]');
                return Array.isArray(products) ? products : [];
            } catch (error) {
                return [];
            }
        }

        // پکیج‌ها از کلید اختصاصی خودشان خوانده می‌شوند.
        function getCartPacks() {
            try {
                const packs = JSON.parse(localStorage.getItem('vafadarLocalStoragePacks') || '[]');
                return Array.isArray(packs) ? packs : [];
            } catch (error) {
                return [];
            }
        }

        function getCartItemKey(product) {
            if (typeof getProductCartKey === 'function') {
                return String(getProductCartKey(product));
            }

            return String(
                product.cart_key ||
                (product.feature_value_id
                    ? `${product.id}:${product.feature_value_id}`
                    : `product:${product.id}`)
            );
        }

        function findInCart(cartKey, products = getCartProducts()) {
            if (!cartKey) return null;

            return products.find(product => getCartItemKey(product) === String(cartKey)) || null;
        }

        // همه‌ی کنترل‌ها (دسکتاپ + نوار پایین موبایل) را با سبد همگام می‌کند
        function syncAllControls() {
            const products = getCartProducts();

            document.querySelectorAll('.addToCartBtns').forEach(control => {
                let cartKey = String(control.dataset.cartKey || '');
                let saved = cartKey ? findInCart(cartKey, products) : null;

                // بازیابی محصول ساده؛ محصول دارای ویژگی از انتخاب‌گر همین Blade پیروی می‌کند.
                if (!selectorExists) {
                    const simpleProduct = products.find(item =>
                        String(item.id) === String(window.productId) &&
                        !item.feature_value_id
                    );

                    if (simpleProduct) {
                        cartKey = String(simpleProduct.cart_key || `product:${simpleProduct.id}`);
                        control.dataset.cartKey = cartKey;
                        saved = simpleProduct;
                    }
                }

                if (saved && typeof renderProductQuantityControl === 'function') {
                    renderProductQuantityControl(control, saved);
                }
            });
        }

        // ---------- پیش‌فرض‌ها ----------
        function resolveDefaultLeaf(value) {
            if (!value) return null;

            let currentValue = value;
            let safety = 0;

            while (getChildren(currentValue).length) {
                if (++safety > 100) return null;

                const childFeatures = getChildren(currentValue);

                if (childFeatures.length !== 1) return null;

                const childFeature = childFeatures[0];
                const defaults = getValues(childFeature).filter(isDefaultValue);

                if (defaults.length !== 1) return null;

                currentValue = defaults[0];
            }

            return currentValue;
        }

        function markOptionSelected(option) {
            if (!option) return;

            const siblings = option.parentElement?.children || [];

            [...siblings].forEach(element => {
                element.classList.remove('ring-3', 'ring-blue-500');
                element.classList.add('ring-1', 'ring-gray-400');
            });

            option.classList.remove('ring-1', 'ring-gray-400');
            option.classList.add('ring-3', 'ring-blue-500');
        }

        function updatePrice(value) {
            const primary = Number(value?.original_price || 0);
            const special = Number(value?.special_price || 0);
            const hasDiscount = special > 0 && primary > special;
            const finalPrice = hasDiscount ? special : primary;

            const oldWrap = document.getElementById('featureOldPriceWrap');
            const oldPrice = document.getElementById('featureOldPrice');
            const discount = document.getElementById('featureDiscount');
            const main = document.getElementById('featureMainPrice');
            const mobileOld = document.getElementById('mobileOldPrice');
            const mobileMain = document.getElementById('mobileMainPrice');

            if (main) main.textContent = money(finalPrice);
            if (mobileMain) mobileMain.textContent = money(finalPrice);

            if (oldWrap) {
                oldWrap.classList.toggle('hidden', !hasDiscount);
                oldWrap.classList.toggle('flex', hasDiscount);
            }

            if (oldPrice) oldPrice.textContent = money(primary);

            if (mobileOld) {
                mobileOld.textContent = money(primary);
                mobileOld.classList.toggle('hidden', !hasDiscount);
            }

            if (discount) {
                discount.textContent = hasDiscount
                    ? Math.round((1 - special / primary) * 100).toLocaleString('fa-IR') + '٪'
                    : '';

                discount.classList.toggle('hidden', !hasDiscount);
            }
        }

        function updateCartControls(value, path = []) {
            selectedLeaf = value;

            const isLeaf = !!value && getChildren(value).length === 0;
            const stock = isLeaf ? Number(value.count || 0) : 0;
            const valueId = isLeaf ? value.id : '';
            const cartKey = isLeaf ? `${window.productId}:${valueId}` : '';
            const selectedFeatures = isLeaf ? path : [];

            document.querySelectorAll('.addToCartBtns').forEach(control => {
                if (isLeaf) {
                    const inCart = findInCart(cartKey);

                    if (inCart && typeof renderProductQuantityControl === 'function') {
                        renderProductQuantityControl(control, inCart);
                    } else if (typeof restoreProductAddButton === 'function') {
                        restoreProductAddButton(control);
                    } else {
                        control.innerHTML = `
                            <button type="button"
                                    onclick="addToCart(this)"
                                    aria-label="افزودن به سبد خرید"
                                    title="افزودن به سبد خرید"
                                    class="${ADD_BTN_CLASS}">
                                ${CART_ICON}
                            </button>`;
                    }
                } else if (typeof restoreProductAddButton === 'function') {
                    restoreProductAddButton(control);
                }

                control.dataset.productId = String(window.productId);
                control.dataset.featureValueId = isLeaf ? String(valueId) : '';
                control.dataset.cartKey = cartKey;
                control.dataset.count = String(stock);

                control.dataset.originalPrice = isLeaf && value.original_price != null
                    ? String(value.original_price)
                    : '';

                control.dataset.specialPrice = isLeaf && value.special_price != null
                    ? String(value.special_price)
                    : '';

                control.dataset.selectedFeatures = JSON.stringify(selectedFeatures);

                control.dataset.valueIds = JSON.stringify(
                    isLeaf ? path.map(item => Number(item.id)) : []
                );

                const quantityInput = control.querySelector('input[type="number"]');
                const plusButton = control.querySelector('button[data-state="+"]');

                if (quantityInput && plusButton) {
                    const currentQuantity = Number(quantityInput.value || 0);
                    const reachedStock = stock < 1 || currentQuantity >= stock;

                    plusButton.disabled = reachedStock;
                    plusButton.classList.toggle('cursor-no-drop', reachedStock);
                    plusButton.classList.toggle('opacity-50', reachedStock);
                    plusButton.classList.toggle('cursor-pointer', !reachedStock);
                }

                // اگر کنترل +/- نمایش داده می‌شود، دیگر دکمه‌ی افزودن را دست نزن
                if (quantityInput) return;

                const button = control.querySelector('button');
                if (!button) return;

                button.disabled = !isLeaf || stock < 1;
                button.classList.toggle('opacity-50', !isLeaf || stock < 1);
                button.classList.toggle('cursor-not-allowed', !isLeaf || stock < 1);

                if (!isLeaf) {
                    button.innerHTML = `
                        <span class="text-xs font-bold">
                            ابتدا زیرمجموعه را انتخاب کنید
                        </span>`;

                    button.removeAttribute('onclick');
                } else if (stock < 1) {
                    button.innerHTML = `
                        <span class="text-xs flex items-center justify-center">
                            <svg class="size-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                            </svg>
                        </span>`;

                    button.removeAttribute('onclick');
                } else {
                    button.innerHTML = CART_ICON;
                    button.setAttribute('onclick', 'addToCart(this)');
                    button.setAttribute('aria-label', 'افزودن به سبد خرید');
                    button.setAttribute('title', 'افزودن به سبد خرید');
                }
            });

            document.querySelectorAll('[data-feature-stock-message]').forEach(stockMessage => {
                stockMessage.textContent = isLeaf
                    ? (stock > 0
                        ? `موجودی: ${stock.toLocaleString('fa-IR')} عدد`
                        : 'این ترکیب در حال حاضر موجود نیست.')
                    : '';

                stockMessage.classList.toggle('hidden', !isLeaf);
            });

            if (isLeaf) updatePrice(value);
        }

        function renderFeature(feature, depth) {
            if (!feature || !levels) return;

            const values = getValues(feature);
            if (!values.length) return;

            const wrapper = document.createElement('section');
            wrapper.className = 'space-y-2';

            const title = document.createElement('h4');
            title.className = 'text-sm font-bold';
            title.textContent = feature.name || feature.title || 'انتخاب ویژگی';

            wrapper.appendChild(title);

            const options = document.createElement('div');
            options.className = 'flex flex-wrap gap-4';

            values.forEach(value => {
                const option = document.createElement('button');

                option.type = 'button';
                option.dataset.valueId = String(value.id ?? '');
                option.dataset.featureDepth = String(depth);

                if (feature.name == 'رنگ') {
                    option.className =
                        `rounded-full border border-gray-800 size-7 bg-[${value.name}] text-xs transition hover:border-(--pastel-purple) ring-1 ring-offset-2 ring-gray-400 featureButtons`;
                } else {
                    option.className =
                        'rounded-lg border border-gray-800 px-3 py-2 text-xs transition hover:border-(--pastel-purple) ring-1 ring-offset-2 ring-gray-400 featureButtons';

                    option.textContent = value.name || value.title || '—';
                }

                option.addEventListener('click', () => {
                    selectedPath.splice(depth);

                    selectedPath.push({
                        feature: feature.name || feature.title || '',
                        value: value.name || value.title || '',
                        id: value.id
                    });

                    markOptionSelected(option);

                    while (levels.children.length > depth + 1) {
                        levels.lastElementChild.remove();
                    }

                    const children = getChildren(value);

                    if (children.length) {
                        children.forEach(childFeature =>
                            renderFeature(childFeature, depth + 1)
                        );

                        const defaultLeaf = resolveDefaultLeaf(value);

                        if (defaultLeaf) {
                            const defaultPath = [...selectedPath];
                            let currentValue = value;
                            let defaultDepth = depth + 1;

                            while (getChildren(currentValue).length) {
                                const childFeature = getChildren(currentValue)[0];
                                const defaultValue = getValues(childFeature).find(isDefaultValue);

                                if (!defaultValue) break;

                                defaultPath.push({
                                    feature: childFeature.name || childFeature.title || '',
                                    value: defaultValue.name || defaultValue.title || '',
                                    id: defaultValue.id,
                                    is_default: true
                                });

                                const defaultOption = [
                                    ...levels.querySelectorAll('[data-feature-depth]')
                                ].find(element =>
                                    element.dataset.featureDepth === String(defaultDepth) &&
                                    element.dataset.valueId === String(defaultValue.id)
                                );

                                if (defaultOption) markOptionSelected(defaultOption);

                                defaultDepth++;
                                currentValue = defaultValue;
                            }

                            selectedPath.splice(0, selectedPath.length, ...defaultPath);

                            updateCartControls(defaultLeaf, defaultPath);

                            if (hint) {
                                hint.textContent =
                                    'قیمت و موجودی بر اساس زیرشاخه پیش‌فرض محاسبه شده است؛ در صورت تمایل می‌توانید گزینه دیگری انتخاب کنید.';
                            }
                        } else {
                            updateCartControls(null);

                            if (hint) {
                                hint.textContent =
                                    'برای مشاهده قیمت و موجودی، زیرشاخه را انتخاب کنید.';
                            }
                        }
                    } else {
                        updateCartControls(value, [...selectedPath]);

                        if (hint) hint.textContent = 'ترکیب موردنظر انتخاب شد.';
                    }
                });

                options.appendChild(option);
            });

            wrapper.appendChild(options);
            levels.appendChild(wrapper);
        }

        // ---------- راه‌اندازی ----------
        if (selectorExists && tree.length) {
            tree.forEach(feature => renderFeature(feature, 0));

            const cartProduct = getCartProducts().find(item =>
                String(item.id) === String(window.productId) &&
                Array.isArray(item.selected_features) &&
                item.selected_features.length
            );

            let restored = false;

            // بازیابی مسیر انتخاب‌شده از سبد خرید
            if (cartProduct) {
                const savedPath = cartProduct.selected_features;

                for (let depth = 0; depth < savedPath.length; depth++) {
                    const option = [...levels.querySelectorAll('[data-feature-depth]')]
                        .find(element =>
                            element.dataset.featureDepth === String(depth) &&
                            element.dataset.valueId === String(savedPath[depth].id)
                        );

                    if (!option) break;

                    option.click();
                    restored = true;
                }
            }

            // اگر چیزی بازیابی نشد، انتخاب پیش‌فرض
            if (!restored) {
                const firstRootValue = getValues(tree[0])[0];

                const firstRootOption = firstRootValue
                    ? [...levels.querySelectorAll('[data-feature-depth="0"]')]
                        .find(element => element.dataset.valueId === String(firstRootValue.id))
                    : null;

                if (firstRootOption) {
                    firstRootOption.click();
                } else {
                    updateCartControls(null);
                }
            }

        } else if (selectorExists) {
            document.getElementById('productFeatureSelector')?.classList.add('hidden');

        } else {
            document.querySelectorAll('.addToCartBtns').forEach(control => {
                const stock = Number(control.dataset.count || 0);
                const button = control.querySelector('button');

                if (!button) return;

                const simpleProductInCart = getCartProducts().find(item =>
                    String(item.id) === String(window.productId) &&
                    !item.feature_value_id
                );

                if (!simpleProductInCart && stock < 1) {
                    button.disabled = true;
                    button.removeAttribute('onclick');

                    button.classList.add('opacity-50', 'cursor-not-allowed');
                    button.classList.remove('cursor-pointer', 'hover:bg-(--green-btn)', 'group');

                    button.innerHTML = `
                        <span class="lg:text-sm text-[10px] text-white font-bold">
                            عدم موجودی
                        </span>`;
                }
            });
        }

        // ---------- همگام‌سازی نهایی با سبد خرید ----------
        // بعد از کامل شدن همه‌ی اسکریپت‌ها (رفرش، و برگشت از کش موبایل)
        function runFinalSync() {
            requestAnimationFrame(syncAllControls);
        }

        if (document.readyState === 'complete') {
            runFinalSync();
        } else {
            window.addEventListener('load', runFinalSync, { once: true });
        }

        window.addEventListener('pageshow', event => {
            if (event.persisted) runFinalSync();
        });
    })();
</script>

<script>
    // ---------- امکانات ظاهری جدید ----------
    (() => {
        // تب‌ها
        const tabs = document.querySelectorAll('[data-pp-tab]');
        tabs.forEach(tab => tab.addEventListener('click', () => {
            tabs.forEach(t => {
                const on = t === tab;
                ['border-teal-600', 'bg-white', 'text-slate-900'].forEach(c => t.classList.toggle(c, on));
                ['border-transparent', 'text-slate-500'].forEach(c => t.classList.toggle(c, !on));
                t.setAttribute('aria-selected', on);
            });
            document.querySelectorAll('[data-pp-panel]').forEach(panel =>
                panel.classList.toggle('hidden', panel.dataset.ppPanel !== tab.dataset.ppTab));
        }));

        // حاشیه‌ی تصویر انتخاب‌شده
        const thumbs = document.querySelectorAll('.gallery');
        thumbs.forEach(thumb => thumb.addEventListener('click', () => {
            thumbs.forEach(t => {
                t.classList.toggle('border-blue-500', t === thumb);
                t.classList.toggle('border-transparent', t !== thumb);
            });
        }));

        // فرم نمایشی است و ارسال نمی‌شود
        const reviewForm = document.getElementById('ppReviewForm');
        reviewForm.addEventListener('submit', e => {
            e.preventDefault();
            document.getElementById('ppReviewNotice').classList.remove('hidden');
        });

        // بزرگنمایی
        const box = document.getElementById('ppLightbox');
        const boxImg = document.getElementById('ppLightboxImg');
        const main = document.getElementById('mainImage');
        const open = () => { boxImg.src = main.src; box.classList.remove('invisible', 'opacity-0'); };
        const close = () => box.classList.add('invisible', 'opacity-0');

        main.addEventListener('click', open);
        document.getElementById('ppZoomBtn').addEventListener('click', open);
        box.addEventListener('click', e => { if (e.target !== boxImg) close(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

        // علاقه‌مندی (فعلاً فقط در مرورگر کاربر)
        const wishBtn = document.getElementById('ppWishBtn');
        const KEY = 'vafadarLocalStorageWishlist';
        const read = () => {
            try {
                const list = JSON.parse(localStorage.getItem(KEY) || '[]');
                return Array.isArray(list) ? list : [];
            } catch (error) {
                return [];
            }
        };
        const paint = () => {
            const on = read().includes(wishBtn.dataset.id);
            wishBtn.classList.toggle('text-rose-500', on);
            wishBtn.classList.toggle('text-slate-700', !on);
            wishBtn.querySelector('svg').setAttribute('fill', on ? 'currentColor' : 'none');
            wishBtn.setAttribute('aria-pressed', on);
        };

        wishBtn.addEventListener('click', () => {
            const id = wishBtn.dataset.id;
            const list = read();
            const next = list.includes(id) ? list.filter(item => item !== id) : [...list, id];
            localStorage.setItem(KEY, JSON.stringify(next));
            paint();
        });
        paint();
    })();
</script>
@endsection
