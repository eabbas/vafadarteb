@extends('app.document')

@section('title')
    باسکول درختی | {{ $product->title }}
@endsection

@section('content')
    @php
        $primaryPrice = (float) ($product->primary_price ?? 0);
        $secondaryPrice = (float) ($product->secondary_price ?? 0);
        $thirdPrice = (float) ($product->third_price ?? 0);
        $hasThirdPrice = $product->third_price !== null && $product->third_price !== '';
        $isFreeByThirdPrice = $hasThirdPrice && $thirdPrice == 0;
        $finalProductPrice = $hasThirdPrice ? $thirdPrice : ($secondaryPrice > 0 ? $secondaryPrice : $primaryPrice);
        $needsPriceInquiry = !$hasThirdPrice && $finalProductPrice <= 0;
        // اگر قیمت ویژه (third_price) یا قیمت دوم باشد، قیمت اصلی خط می‌خورد (برای رایگان هم قیمت اصلی خط می‌خورد)
        // محصول متغیر موجودی را از خود ترکیب می‌گیرد (با جاوااسکریپت)؛ موجودی صفر فقط برای محصول ساده اینجا بررسی می‌شود
        $isVariableProduct = count($product->product_features ?? []) > 0;
        $outOfStockSimple = !$isVariableProduct && ((int) ($product->count ?? 0)) < 1;
        $hasDisplayedDiscount = !$needsPriceInquiry && $primaryPrice > 0 && $finalProductPrice < $primaryPrice;
    @endphp
                    @php
                        // ویژگی‌های هم‌نام (مثلاً چند «رنگ») یک‌جا جمع می‌شوند: رنگ: اولی / دومی / سومی
                        $groupedAttributes = collect($product->attributes)
                            ->groupBy(fn($attr) => data_get($attr, 'key'))
                            ->map(fn($items) => $items
                                ->map(fn($item) => data_get($item, 'value'))
                                ->filter(fn($value) => $value !== null && $value !== '')
                                ->unique()
                                ->values())
                            ->filter(fn($values) => $values->isNotEmpty());
                    @endphp

    @php $isFavorite = in_array($product->id, $favoriteProductIds ?? []); @endphp
<style>
.pp-page{--pastel-purple:#0F8B8D;--cream-color:#EAF5F8;overflow-x:clip}
.pp-cart>div{width:100%;height:100%}
.pp-cart>div>button:not([data-state]),.pp-cart>div>a{width:100%;height:100%;display:flex;align-items:center;justify-content:center;gap:.5rem;border:0;border-radius:1rem;background:#0d9488!important;color:#fff!important;font-size:1rem;font-weight:700;box-shadow:0 10px 15px -3px rgba(13,148,136,.25);transition:.2s;cursor:pointer}
.pp-cart>div>button:not([data-state]):hover:enabled,.pp-cart>div>a:hover{background:#0f766e!important}
.pp-cart>div>button:active:enabled{transform:scale(.96)}
.pp-cart>div>button:disabled{opacity:.5!important;cursor:not-allowed}
.pp-cart>div>div{width:100%;height:100%;padding:0;gap:0;overflow:hidden;border:1px solid #e2e8f0;border-radius:1rem;background:#fff!important}
.pp-cart [data-state]{height:100%;font-size:26px;color:#0f766e!important}
.pp-cart input{color:#0f172a!important}
.pp-cart .animate-spin{border-color:#0d9488;border-top-color:transparent}
@media (max-width:1023.98px){.pp-cart>div>button:not([data-state]),.pp-cart>div>a{font-size:.8rem;border-radius:.75rem}}
.pp-desc a{color:#0d9488;text-decoration:underline}
.pp-desc img{max-width:100%;height:auto}
.pp-desc ul{list-style:disc;padding-inline-start:1.5rem}
.pp-desc ol{list-style:decimal;padding-inline-start:1.5rem}
</style>

<div class="pp-page bg-gradient-to-b from-sky-50 via-white to-sky-50 text-slate-800 pb-28 lg:pb-12">
    <div class="mx-auto w-11/12 max-w-[1800px] pt-6">

        {{-- breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-6 flex w-fit max-w-full items-center gap-2 rounded-xl bg-sky-50 px-4 py-2 text-xs text-slate-500 shadow-sm shadow-sky-100">
            <a href="{{ route('home') }}" class="shrink-0 hover:text-teal-600">صفحه اصلی</a>
            <span>/</span>
            @if ($category)
                <form action="{{ route('search.page') }}" method="POST" class="shrink-0">
                    @csrf
                    <input type="hidden" name="categoryId" value="{{ $category->id }}">
                    <button type="submit" class="cursor-pointer hover:text-teal-600">{{ $category->title }}</button>
                </form>
            @else
                <span class="shrink-0">بدون دسته بندی</span>
            @endif
            <span>/</span>
            <a href="{{ route('product.show', $product->id) }}" class="truncate text-slate-700">{{ $product->title }}</a>
        </nav>

        <section id="singleProduct" class="grid items-start gap-8 lg:grid-cols-2 lg:gap-14">

            {{-- گالری --}}
            <div class="mx-auto w-full min-w-0 max-w-lg lg:order-2 lg:max-w-none">
                <div class="group relative aspect-square overflow-hidden rounded-[2rem] bg-sky-100 shadow-lg shadow-sky-100">
                    <img id="mainImage" src="{{ $mainImage ?: asset('storage/default.png') }}" alt="{{ $product->title }}" class="h-full w-full cursor-zoom-in object-cover transition duration-500 group-hover:scale-105">
                    @if ($product->is_best_seller ?? false)
                        <span class="absolute right-4 top-4 rounded-full bg-amber-300 px-4 py-1.5 text-xs font-bold">پر فروش</span>
                    @endif
                    <button type="button" id="ppZoomBtn" aria-label="بزرگنمایی" class="absolute left-4 top-4 z-10 flex size-11 cursor-pointer items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                    <div class="absolute bottom-4 right-4 z-10 flex gap-2">
                        <button type="button" data-step="-1" aria-label="تصویر قبلی" class="size-9 cursor-pointer rounded-full bg-white text-2xl shadow-md transition hover:scale-110">‹</button>
                        <button type="button" data-step="1" aria-label="تصویر بعدی" class="size-9 cursor-pointer rounded-full bg-white text-2xl shadow-md transition hover:scale-110">›</button>
                    </div>
                </div>

                <div class="mt-4 flex gap-3 overflow-x-auto p-1 touch-pan-x" style="scrollbar-width:none;">
                    <div class="gallery ds-thumb w-20 sm:w-24 aspect-square shrink-0 cursor-pointer overflow-hidden rounded-2xl border-2 border-blue-500 ring-2 ring-blue-500">
                        <img class="size-full object-cover" src="{{ $mainImage ?: asset('storage/default.png') }}" alt="{{ $product->title }}">
                    </div>
                    @foreach ($galleryMedia as $media)
                        <div class="gallery ds-thumb w-20 sm:w-24 aspect-square shrink-0 cursor-pointer overflow-hidden rounded-2xl border-2 border-transparent">
                            <img class="size-full object-cover" loading="lazy" src="{{ asset('storage/' . ($media->media_path ?? 'default.png')) }}" alt="{{ $product->title }}">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- اطلاعات محصول --}}
            <div class="flex min-w-0 flex-col gap-6 lg:order-1">
                <div>
                    @unless ($isVariableProduct)
                        @if ($outOfStockSimple)
                            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-rose-50 px-4 py-1.5 text-xs font-medium text-rose-700"><span class="size-2 rounded-full bg-rose-500"></span> ناموجود</span>
                        @else
                            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-1.5 text-xs font-medium text-emerald-700"><span class="size-2 rounded-full bg-emerald-500"></span> موجود در انبار</span>
                        @endif
                    @endunless

                    <h1 class="text-2xl font-extrabold leading-relaxed text-slate-900 sm:text-4xl sm:leading-snug">{{ $product->title }}</h1>

                    @if ($product->brand)
                        <div class="mt-2 flex items-center gap-3 text-sm text-slate-500">
                            @if ($product->brand->logo_path)
                                <img src="{{ asset('storage/' . $product->brand->logo_path) }}" alt="" class="h-8 max-w-24 object-contain">
                            @endif
                            <span>{{ $product->brand->title }}</span>
                        </div>
                    @endif

                    @if ($product->summary)
                        <div class="mt-4 text-sm leading-8 text-slate-500">{!! $product->summary !!}</div>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($groupedAttributes->except('رنگ')->take(4) as $key => $values)
                            <span class="rounded-full bg-sky-50 px-3 py-1.5 text-xs text-slate-600">{{ $key }}: {{ $values->implode(' / ') }}</span>
                        @endforeach
                    </div>
                </div>

                @if (!empty($product->product_features))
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
                <div class="border-t border-slate-200 pt-5">
                    <div class="flex flex-wrap items-baseline gap-x-6 gap-y-2 {{ $needsPriceInquiry ? 'hidden' : '' }}" id="priceBox">
                        <div class="{{ $hasDisplayedDiscount ? 'flex' : 'hidden' }} items-center gap-2 secondary-price" id="featureOldPriceWrap">
                            <del class="in-fa abolished text-xl text-slate-400" id="featureOldPrice">{{ $hasDisplayedDiscount ? number_format($primaryPrice) : '' }}</del>
                            <span class="percent in-fa rounded-full bg-rose-50 px-2 py-1 text-xs font-medium text-rose-600 {{ $hasDisplayedDiscount ? '' : 'hidden' }}" id="featureDiscount">{{ $hasDisplayedDiscount ? round((1 - $finalProductPrice / $primaryPrice) * 100) . '٪' : '' }}</span>
                        </div>
                        <div class="flex items-baseline gap-2 text-slate-900">
                            <span class="in-fa mainPrice text-3xl font-extrabold sm:text-4xl" id="featureMainPrice">{{ $isFreeByThirdPrice ? 'رایگان' : ($needsPriceInquiry ? '' : number_format($finalProductPrice)) }}</span>
                            <span class="text-base font-semibold" id="featurePriceUnit">{{ (!$isFreeByThirdPrice && !$needsPriceInquiry) ? 'تومان' : '' }}</span>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end gap-3">
                        <div class="pp-cart hidden h-14 min-w-0 flex-1 sm:h-16 lg:block">
                            <div class="addToCartBtns" data-product-id="{{ $product->id }}"
                                     data-count="{{ $product->count ?? 0 }}" data-value-ids="[]" data-feature-value-id="" data-weight="{{ $product->weight ?? 0 }}"
                                     data-cart-key="product:{{ $product->id }}"
                                     data-original-price="{{ $product->primary_price ?? 0 }}"
                                     data-special-price="{{ $product->secondary_price ?? '' }}"
                                     data-third-price="{{ $product->third_price ?? '' }}"
                                     data-selected-features="[]">

                                    @if ($needsPriceInquiry)
                                        <a href="tel:{{ $setting['footerPhone'] ?? '' }}">
                                            استعلام قیمت
                                        </a>
                                    @elseif ($outOfStockSimple)
                                        <button type="button" disabled>
                                            ناموجود
                                        </button>
                                    @else
                                        <button type="button" {{ (($product->count ?? 0) < 1) ? 'disabled' : '' }}
                                            onclick="addToCart(this)" data-product-id="{{ $product->id }}">
                                            <svg class="size-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path d="M24 0C10.7 0 0 10.7 0 24S10.7 48 24 48H69.5c3.8 0 7.1 2.7 7.9 6.5l51.6 271c6.5 34 36.2 58.5 70.7 58.5H488c13.3 0 24-10.7 24-24s-10.7-24-24-24H199.7c-11.5 0-21.4-8.2-23.6-19.5L170.7 288H459.2c32.6 0 61.1-21.8 69.5-53.3l41-152.3C576.6 57 557.4 32 531.1 32h-411C111 12.8 91.6 0 69.5 0H24zM131.1 80H520.7L482.4 222.2c-2.8 10.5-12.3 17.8-23.2 17.8H161.6L131.1 80zM176 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm336-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z"/></svg><span>افزودن به سبد خرید</span>
                                        </button>
                                    @endif
                                </div>
                        </div>

                        <button type="button" class="favorite-btn flex size-14 shrink-0 cursor-pointer items-center justify-center rounded-2xl border border-slate-100 bg-white shadow-sm transition hover:text-rose-500 active:scale-90 disabled:opacity-60 sm:size-16"
                            data-favorited="{{ $isFavorite ? '1' : '0' }}"
                            data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                            data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                            aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}">
                            <svg class="favorite-icon size-6 {{ $isFavorite ? 'text-rose-500' : 'text-slate-700' }}" viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </button>
                    </div>

                    <p class="mt-2 hidden text-xs text-rose-500" data-feature-stock-message></p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 rounded-2xl bg-sky-50 px-3 py-5 text-center text-xs text-slate-600">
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
                        پشتیبانی تخصصی
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <svg class="size-7 text-blue-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                        ۷ روز ضمانت بازگشت
                    </div>
                </div>
            </div>
        </section>

        {{-- تب‌ها --}}
        <section id="productTabs" class="mt-12 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-xl shadow-sky-100/70">
            <div role="tablist" class="flex overflow-x-auto border-b border-slate-100 bg-sky-50/60">
                <button type="button" role="tab" data-tab="description" aria-selected="true" class="product-tab-btn flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm border-teal-600 bg-white text-slate-900">توضیحات محصول</button>
                <button type="button" role="tab" data-tab="specifications" aria-selected="false" class="product-tab-btn flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm border-transparent text-slate-500">مشخصات فنی</button>
                <button type="button" role="tab" data-tab="reviews" aria-selected="false" class="product-tab-btn flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm border-transparent text-slate-500">نظرات کاربران</button>
            </div>

            <div class="product-tab-content pp-desc break-words p-6 text-sm leading-9 text-slate-600 sm:p-10" id="description">
                @if ($product->description)
                    {!! $product->description !!}
                @elseif ($product->summary)
                    {!! $product->summary !!}
                @else
                    <p class="text-slate-400">توضیحاتی برای این محصول ثبت نشده است.</p>
                @endif
            </div>

            <div class="product-tab-content hidden p-6 sm:p-10" id="specifications">
                <dl class="divide-y divide-slate-100 text-sm">
                    @forelse ($groupedAttributes as $attrKey => $attrValues)
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-slate-500">{{ $attrKey }}</dt>
                            <dd class="font-medium">
                                @if ($attrKey === 'رنگ')
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($attrValues as $color)
                                            <span class="size-7 rounded-full border border-gray-300 shadow-sm" style="background-color: {{ $color }}" title="{{ $color }}"></span>
                                        @endforeach
                                    </div>
                                @else
                                    {{ $attrValues->implode(' / ') }}
                                @endif
                            </dd>
                        </div>
                    @empty
                        <p class="text-slate-400">مشخصاتی برای این محصول ثبت نشده است.</p>
                    @endforelse
                </dl>
            </div>

            <div class="product-tab-content hidden p-6 sm:p-10" id="reviews">
                <form id="ppReviewForm" action="#" method="post" class="space-y-4 rounded-2xl bg-sky-50 p-5">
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
                <p class="mt-6 text-sm text-slate-400">هنوز دیدگاهی ثبت نشده است.</p>
            </div>
        </section>

        {{-- محصولات مشابه --}}
        @if (collect($relatedProducts ?? [])->isNotEmpty())
        <section class="mt-14">
            <div class="mb-6 flex items-center gap-4">
                <span class="h-px flex-1 bg-sky-200"></span>
                <h2 class="text-xl font-extrabold text-slate-900">محصولات مشابه</h2>
                <span class="h-px flex-1 bg-sky-200"></span>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($relatedProducts as $related)
                    @php
                        $relatedHasThird = $related->third_price !== null && $related->third_price !== '';
                        $relatedPrice = (float) ($relatedHasThird ? $related->third_price : ($related->secondary_price > 0 ? $related->secondary_price : $related->primary_price));
                    @endphp
                    <a href="{{ route('product.show', $related->id) }}" class="group overflow-hidden rounded-2xl bg-white shadow-lg shadow-sky-100/80 transition hover:-translate-y-1">
                        <div class="overflow-hidden bg-sky-50">
                            <img src="{{ asset('storage/' . ($related->image ?? 'default.png')) }}" alt="{{ $related->title }}" loading="lazy" class="aspect-[10/7] w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-4 text-center">
                            <h3 class="font-medium">{{ $related->title }}</h3>
                            <p class="mt-3 font-bold">
                                @if (count($related->product_features ?? []) > 0)
                                    مشاهده قیمت
                                @elseif ($relatedPrice > 0)
                                    <span class="in-fa">{{ number_format($relatedPrice) }}</span> <span class="text-sm">تومان</span>
                                @elseif ($relatedHasThird)
                                    رایگان
                                @else
                                    استعلام قیمت
                                @endif
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</div>

<div id="ppLightbox" class="invisible fixed inset-0 z-[22223] flex items-center justify-center bg-slate-900/80 p-4 opacity-0 transition-all duration-300">
    <button type="button" id="ppLightboxClose" aria-label="بستن" class="absolute right-4 top-4 flex size-11 cursor-pointer items-center justify-center rounded-full bg-white text-2xl">×</button>
    <img id="ppLightboxImg" alt="{{ $product->title }}" class="max-h-[85vh] max-w-full rounded-3xl">
</div>

{{-- نوار خرید موبایل --}}
<div class="fixed bottom-0 right-0 z-40 w-full border-t border-slate-100 bg-white px-3 py-3 text-slate-800 shadow-2xl lg:hidden">
    <div class="flex items-center justify-between gap-3">
        <div id="mobileCartControl" class="pp-cart h-12 {{ $needsPriceInquiry ? 'w-full' : 'w-1/2' }}">
            <div class="addToCartBtns" data-product-id="{{ $product->id }}"
                                     data-count="{{ $product->count ?? 0 }}" data-value-ids="[]" data-feature-value-id="" data-weight="{{ $product->weight ?? 0 }}"
                                     data-cart-key="product:{{ $product->id }}"
                                     data-original-price="{{ $product->primary_price ?? 0 }}"
                                     data-special-price="{{ $product->secondary_price ?? '' }}"
                                     data-third-price="{{ $product->third_price ?? '' }}"
                                     data-selected-features="[]">

                                    @if ($needsPriceInquiry)
                                        <a href="tel:{{ $setting['footerPhone'] ?? '' }}">
                                            استعلام قیمت
                                        </a>
                                    @elseif ($outOfStockSimple)
                                        <button type="button" disabled>
                                            ناموجود
                                        </button>
                                    @else
                                        <button type="button" {{ (($product->count ?? 0) < 1) ? 'disabled' : '' }}
                                            onclick="addToCart(this)" data-product-id="{{ $product->id }}">
                                            <svg class="size-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path d="M24 0C10.7 0 0 10.7 0 24S10.7 48 24 48H69.5c3.8 0 7.1 2.7 7.9 6.5l51.6 271c6.5 34 36.2 58.5 70.7 58.5H488c13.3 0 24-10.7 24-24s-10.7-24-24-24H199.7c-11.5 0-21.4-8.2-23.6-19.5L170.7 288H459.2c32.6 0 61.1-21.8 69.5-53.3l41-152.3C576.6 57 557.4 32 531.1 32h-411C111 12.8 91.6 0 69.5 0H24zM131.1 80H520.7L482.4 222.2c-2.8 10.5-12.3 17.8-23.2 17.8H161.6L131.1 80zM176 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm336-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z"/></svg><span>افزودن به سبد خرید</span>
                                        </button>
                                    @endif
                                </div>
        </div>
        <div class="{{ $needsPriceInquiry ? 'hidden' : 'flex' }} items-center gap-2 text-sm" id="footer-price">
            <del class="in-fa text-xs font-bold text-gray-400 {{ $hasDisplayedDiscount ? '' : 'hidden' }}" id="mobileOldPrice">{{ $hasDisplayedDiscount ? number_format($primaryPrice) : '' }}</del>
            <span class="in-fa mainPrice font-bold" id="mobileMainPrice">{{ $isFreeByThirdPrice ? 'رایگان' : ($needsPriceInquiry ? '' : number_format($finalProductPrice)) }}</span>
            <span class="text-xs font-medium" id="mobilePriceUnit">{{ (!$isFreeByThirdPrice && !$needsPriceInquiry) ? 'تومان' : '' }}</span>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('[data-step]').forEach(b=>b.addEventListener('click',()=>{
 const t=[...document.querySelectorAll('.ds-thumb')];if(!t.length)return;
 const i=Math.max(0,t.findIndex(x=>x.classList.contains('ring-2')));
 t[(i+Number(b.dataset.step)+t.length)%t.length].click();}));
document.querySelectorAll('.ds-thumb').forEach(x=>x.addEventListener('click',()=>{
 document.querySelectorAll('.ds-thumb').forEach(y=>{y.classList.remove('ring-2','ring-blue-500','border-blue-500');y.classList.add('border-transparent');});x.classList.remove('border-transparent');x.classList.add('ring-2','ring-blue-500','border-blue-500');}));
</script>
    <script>
        window.productId = @json((string) $product->id);
        window.productFeatureTree = @json($product->product_features ?? []);
        const inquiryPhone = @json($setting['footerPhone'] ?? '');
        window.footerPhone = inquiryPhone;

        // ---------- گالری ----------
        document.querySelectorAll('.gallery').forEach(item => {
            item.addEventListener('click', () => {
                const image = item.querySelector('img');
                const main = document.getElementById('mainImage');

                if (image && main) main.src = image.src;
            });
        });

        (() => {
            const tree = Array.isArray(window.productFeatureTree) ?
                window.productFeatureTree :
                [];

            const levels = document.getElementById('productFeatureLevels');
            const hint = document.getElementById('featureSelectionHint');
            const selectorExists = !!levels;
            const selectedPath = [];
            let selectedLeaf = null;

            const CART_ICON = `افزودن به سبد خرید`;

            const ADD_BTN_CLASS =
                'grid w-full h-full place-items-center rounded-2xl bg-teal-600 px-3 text-base font-bold text-white transition disabled:cursor-not-allowed disabled:opacity-50';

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

            const inquiryHtml = () => `
                <a href="tel:${inquiryPhone}" aria-label="استعلام قیمت" title="استعلام قیمت"
                   class="${ADD_BTN_CLASS} cursor-pointer">
                    <span class="text-xs font-bold">استعلام قیمت</span>
                </a>`;

            const outOfStockHtml = () => `
                <button type="button" disabled aria-label="ناموجود" title="ناموجود"
                        class="${ADD_BTN_CLASS} opacity-50 cursor-not-allowed">
                    <span class="text-xs font-bold">ناموجود</span>
                </button>`;

            // ---------- ابزارهای سبد خرید ----------
            function getCartProducts() {
                try {
                    const products = JSON.parse(localStorage.getItem('baskoolderakhtiproducts') || '[]');
                    return Array.isArray(products) ? products : [];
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
                    (product.feature_value_id ?
                        `${product.id}:${product.feature_value_id}` :
                        `product:${product.id}`)
                );
            }

            function findInCart(cartKey, products = getCartProducts()) {
                if (!cartKey) return null;

                return products.find(product => getCartItemKey(product) === String(cartKey)) || null;
            }

            // همه‌ی کنترل‌ها (دسکتاپ + نوار پایین موبایل) را با سبد همگام می‌کند
            function syncAllControls() {
                if (typeof renderProductQuantityControl !== 'function') return;

                const products = getCartProducts();

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    const cartKey = String(control.dataset.cartKey || '');
                    if (!cartKey) return;

                    const saved = findInCart(cartKey, products);

                    if (saved) {
                        renderProductQuantityControl(control, saved);
                    }
                });
            }


            // ---------- محصول ساده (بدون ویژگی) ----------
            function applySimpleProductStock() {
                if (tree.length) return; // محصول متغیر کارش با updateCartControls است

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    const stock = Number(control.dataset.count || 0);
                    const originalPrice = Number(control.dataset.originalPrice || 0);
                    const specialPrice = Number(control.dataset.specialPrice || 0);
                    const hasThird = control.dataset.thirdPrice !== undefined && control.dataset.thirdPrice !== '';
                    const thirdPrice = Number(control.dataset.thirdPrice || 0);
                    const freeByThird = hasThird && thirdPrice === 0;
                    const finalPrice = hasThird ? thirdPrice : (specialPrice > 0 ? specialPrice : originalPrice);

                    // کنترل + / تعداد / − (محصول داخل سبد) نباید پاک شود
                    if (control.querySelector('input[type="number"]')) return;

                    // قیمت معتبر = قیمت سوم (حتی صفر) یا قیمت نهایی بزرگ‌تر از صفر
                    if (stock >= 1 && (hasThird || finalPrice > 0)) return;

                    // بدون قیمت ← استعلام قیمت ، قیمت دارد ولی موجودی ندارد ← ناموجود
                    control.innerHTML = (!hasThird && finalPrice <= 0) ? inquiryHtml() : outOfStockHtml();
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
                const hasThird = value?.third_price !== null && value?.third_price !== undefined && value?.third_price !== '';
                const third = Number(value?.third_price || 0);
                const freeByThird = hasThird && third === 0;
                const finalPrice = hasThird ? third : (special > 0 ? special : primary);
                const needsInquiry = !hasThird && finalPrice <= 0;
                // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) از آن کمتر باشد خط می‌خورد
                const showOldPrice = !needsInquiry && primary > 0 && finalPrice < primary;
                const hasDiscount = showOldPrice;

                const oldWrap = document.getElementById('featureOldPriceWrap');
                const oldPrice = document.getElementById('featureOldPrice');
                const discount = document.getElementById('featureDiscount');
                const main = document.getElementById('featureMainPrice');
                const mobileOld = document.getElementById('mobileOldPrice');
                const mobileMain = document.getElementById('mobileMainPrice');

                // وقتی قیمت ندارد، متن «استعلام قیمت» فقط روی دکمه می‌آید؛ بخش قیمت کامل مخفی می‌شود
                const priceBoxEl = document.getElementById('priceBox');
                const footerPriceEl = document.getElementById('footer-price');
                const mobileControl = document.getElementById('mobileCartControl');
                if (priceBoxEl) priceBoxEl.classList.toggle('hidden', needsInquiry);
                if (footerPriceEl) {
                    footerPriceEl.classList.toggle('hidden', needsInquiry);
                    footerPriceEl.classList.toggle('flex', !needsInquiry);
                }
                if (mobileControl) {
                    mobileControl.classList.toggle('w-full', needsInquiry);
                    mobileControl.classList.toggle('w-1/2', !needsInquiry);
                }

                if (main) main.textContent = freeByThird ? 'رایگان' : (needsInquiry ? '' : money(finalPrice));
                if (mobileMain) mobileMain.textContent = freeByThird ? 'رایگان' : (needsInquiry ? '' : money(finalPrice));
                const unit = document.getElementById('featurePriceUnit');
                const mobileUnit = document.getElementById('mobilePriceUnit');
                if (unit) unit.textContent = (!freeByThird && !needsInquiry) ? 'تومان' : '';
                if (mobileUnit) mobileUnit.textContent = (!freeByThird && !needsInquiry) ? 'تومان' : '';

                if (oldWrap) {
                    oldWrap.classList.toggle('hidden', !showOldPrice);
                    oldWrap.classList.toggle('flex', showOldPrice);
                }

                if (oldPrice) oldPrice.textContent = showOldPrice ? money(primary) : '';

                if (mobileOld) {
                    mobileOld.textContent = showOldPrice ? money(primary) : '';
                    mobileOld.classList.toggle('hidden', !showOldPrice);
                }

                if (discount) {
                    discount.textContent = hasDiscount ?
                        Math.round((1 - finalPrice / primary) * 100).toLocaleString('fa-IR') + '٪' :
                        '';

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

                const hasThird = isLeaf && value.third_price !== null &&
                    value.third_price !== undefined && value.third_price !== '';
                const thirdPrice = hasThird ? Number(value.third_price) : null;
                const primaryPrice = isLeaf ? Number(value.original_price || 0) : 0;
                const leafPrice = isLeaf
                    ? (hasThird
                        ? thirdPrice
                        : (Number(value.special_price || 0) > 0
                            ? Number(value.special_price)
                            : primaryPrice))
                    : 0;
                const noPrice = isLeaf && leafPrice <= 0 && !hasThird;

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    // ابتدا مشخصات متغیر انتخاب‌شده را ثبت می‌کنیم تا توابع سبد خرید
                    // هیچ‌وقت با dataset متغیر قبلی اجرا نشوند.
                    control.dataset.productId = String(window.productId);
                    control.dataset.featureValueId = isLeaf ? String(valueId) : '';
                    control.dataset.cartKey = cartKey;
                    control.dataset.count = String(stock);
                    control.dataset.noPrice = noPrice ? '1' : '';
                    control.dataset.originalPrice = isLeaf && value.original_price != null
                        ? String(value.original_price)
                        : '';
                    control.dataset.specialPrice = isLeaf && value.special_price != null
                        ? String(value.special_price)
                        : '';
                    control.dataset.thirdPrice = isLeaf && value.third_price != null
                        ? String(value.third_price)
                        : '';
                    control.dataset.weight = isLeaf && value.weight != null
                        ? String(value.weight)
                        : '';
                    control.dataset.selectedFeatures = JSON.stringify(selectedFeatures);
                    control.dataset.valueIds = JSON.stringify(
                        isLeaf ? path.map(item => Number(item.id)) : []
                    );

                    // اگر همین ترکیب از قبل در سبد است، کنترل تعداد آن حفظ شود.
                    const inCart = isLeaf ? findInCart(cartKey) : null;
                    if (inCart && typeof renderProductQuantityControl === 'function') {
                        renderProductQuantityControl(control, inCart);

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
                        return;
                    }

                    // وضعیت هر انتخاب از نو ساخته می‌شود؛ بنابراین اگر قبلاً استعلام
                    // یا ناموجود بوده، انتخاب بعدی می‌تواند دکمه خرید شود.
                    if (noPrice) {
                        control.innerHTML = inquiryHtml();
                        return;
                    }

                    if (isLeaf && stock < 1) {
                        control.innerHTML = outOfStockHtml();
                        return;
                    }

                    if (!isLeaf) {
                        control.innerHTML = `
                            <button type="button" disabled
                                    aria-label="ابتدا زیرمجموعه را انتخاب کنید"
                                    title="ابتدا زیرمجموعه را انتخاب کنید"
                                    class="${ADD_BTN_CLASS} opacity-50 cursor-not-allowed">
                                <span class="text-xs font-bold">ابتدا زیرمجموعه را انتخاب کنید</span>
                            </button>`;
                        return;
                    }

                    control.innerHTML = `
                        <button type="button"
                                onclick="addToCart(this)"
                                aria-label="افزودن به سبد خرید"
                                title="افزودن به سبد خرید"
                                class="${ADD_BTN_CLASS} cursor-pointer">
                            ${CART_ICON}
                        </button>`;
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
                            `rounded-full border border-gray-800 size-7 bg-[${value.name}] text-xs transition ring-1 ring-offset-2 ring-gray-400 featureButtons`;
                    } else {
                        option.className =
                            'rounded-lg border border-gray-800 bg-white in-fa px-3 py-2 text-xs transition hover:border-teal-600 ring-1 ring-offset-2 ring-gray-400 featureButtons';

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
                // if (!restored) {
                //     const firstRootValue = getValues(tree[0])[0];
                //
                //     const firstRootOption = firstRootValue ?
                //         [...levels.querySelectorAll('[data-feature-depth="0"]')]
                //         .find(element => element.dataset.valueId === String(firstRootValue.id)) :
                //         null;
                //
                //     if (firstRootOption) {
                //         firstRootOption.click();
                //     } else {
                //         updateCartControls(null);
                //     }
                // }


                // اگر چیزی بازیابی نشد، انتخاب پیش‌فرض
                if (!restored) {
                    const defaultRootValue = getValues(tree[0]).find(isDefaultValue);

                    const firstRootOption = defaultRootValue ?
                        [...levels.querySelectorAll('[data-feature-depth="0"]')]
                            .find(element => element.dataset.valueId === String(defaultRootValue.id)) :
                        null;

                    if (firstRootOption) {
                        firstRootOption.click();
                    } else {
                        updateCartControls(null);
                    }
                }


            } else if (selectorExists) {
                document.getElementById('productFeatureSelector')?.classList.add('hidden');

            } else {
                // محصول ساده: applySimpleProductStock حالت «استعلام قیمت» یا «ناموجود» را اعمال می‌کند
            }
            applySimpleProductStock();
            // ---------- همگام‌سازی نهایی با سبد خرید ----------
            // بعد از کامل شدن همه‌ی اسکریپت‌ها (رفرش، و برگشت از کش موبایل)
            // function runFinalSync() {
            //     requestAnimationFrame(syncAllControls);
            // }
            function runFinalSync() {
                requestAnimationFrame(() => {
                    syncAllControls();
                    applySimpleProductStock();
                });
            }

            if (document.readyState === 'complete') {
                runFinalSync();
            } else {
                window.addEventListener('load', runFinalSync, {
                    once: true
                });
            }

            window.addEventListener('pageshow', event => {
                if (event.persisted) runFinalSync();
            });
        })();
    </script>
    <script>
        // ---------- پسندیده‌ها ----------
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');

            if (!url || !icon) return;

            const previousIcon = icon.innerHTML;
            button.disabled = true;

            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" opacity=".25"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
            `;
            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {
                    if (response.success) {
                        const newState = !isFavorite;
                        const label = newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول';

                        // هر دو دکمه‌ی دسکتاپ و موبایل را هم‌زمان به‌روزرسانی کن
                        document.querySelectorAll('.favorite-btn').forEach(favoriteButton => {
                            favoriteButton.dataset.favorited = newState ? '1' : '0';
                            favoriteButton.setAttribute('aria-pressed', newState ? 'true' : 'false');
                            favoriteButton.setAttribute('aria-label', label);
                            favoriteButton.setAttribute('title', label);

                            const favoriteIcon = favoriteButton.querySelector('.favorite-icon');
                            if (!favoriteIcon) return;

                            favoriteIcon.innerHTML = `
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            `;

                            favoriteIcon.setAttribute('fill', newState ? 'currentColor' : 'none');
                            favoriteIcon.classList.toggle('text-rose-500', newState);
                            favoriteIcon.classList.toggle('text-slate-700', !newState);
                        });
                    } else {
                        icon.innerHTML = previousIcon;
                        alert(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tabs = document.querySelectorAll('.product-tab-btn');
            const contents = document.querySelectorAll('.product-tab-content');

            if (!tabs.length) return;

            // لینک‌های «مشاهده همه / مشاهده ویژگی ها» تب مشخصات را باز می‌کنند
            document.querySelectorAll('[data-open-tab]').forEach(link => {
                link.addEventListener('click', function () {
                    const tab = document.querySelector(`.product-tab-btn[data-tab="${this.dataset.openTab}"]`);

                    if (tab) tab.click();
                });
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {

                    const target = this.dataset.tab;

                    tabs.forEach(item => {
                        item.classList.remove('border-teal-600', 'bg-white', 'text-slate-900');
                        item.classList.add('border-transparent', 'text-slate-500');
                        item.setAttribute('aria-selected', 'false');
                    });

                    this.classList.add('border-teal-600', 'bg-white', 'text-slate-900');
                    this.classList.remove('border-transparent', 'text-slate-500');
                    this.setAttribute('aria-selected', 'true');

                    contents.forEach(content => {
                        content.classList.toggle('hidden', content.id !== target);
                    });

                });
            });

        });
    </script>
<script>
    (() => {
        const reviewForm = document.getElementById('ppReviewForm');
        reviewForm?.addEventListener('submit', e => {
            e.preventDefault();
            document.getElementById('ppReviewNotice').classList.remove('hidden');
        });

        const box = document.getElementById('ppLightbox');
        const boxImg = document.getElementById('ppLightboxImg');
        const main = document.querySelector('#mainImage');
        if (!main) return;
        const open = () => { boxImg.src = main.src; box.classList.remove('invisible', 'opacity-0'); };
        const close = () => box.classList.add('invisible', 'opacity-0');

        main.addEventListener('click', open);
        document.getElementById('ppZoomBtn').addEventListener('click', open);
        box.addEventListener('click', e => { if (e.target !== boxImg) close(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
    })();
</script>
@endsection
