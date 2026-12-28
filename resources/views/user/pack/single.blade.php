@extends('app.document')

@section('title')
    باسکول درختی | {{ $pack->title }}
@endsection

@section('content')
@php
    $packPrimary = (float) ($pack->primary_price ?? 0);
    $packSecondary = (float) ($pack->secondary_price ?? 0);
    $packHasThird = $pack->third_price !== null && $pack->third_price !== '';
    $packThird = $packHasThird ? (float) $pack->third_price : 0;
    // اولویت قیمت: قیمت سوم ← قیمت دوم ← قیمت اصلی؛ قیمت نهایی صفر یعنی استعلام قیمت
    $packFinal = $packHasThird ? $packThird : ($packSecondary > 0 ? $packSecondary : $packPrimary);
    $packFree = $packHasThird && $packThird == 0.0;
    $packNeedsInquiry = $packFinal <= 0;
    $packShowOld = !$packNeedsInquiry && $packPrimary > 0 && $packFinal < $packPrimary;
    $packPercent = $packShowOld ? (int) round((1 - $packFinal / $packPrimary) * 100) : 0;
    $packStock = (int) ($stock ?? 0);
    $packSaving = $packNeedsInquiry ? 0 : max(0, (float) ($itemsTotal ?? 0) - $packFinal);
@endphp
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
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

        <nav aria-label="breadcrumb" class="mb-6 flex w-fit max-w-full items-center gap-2 rounded-xl bg-sky-50 px-4 py-2 text-xs text-slate-500 shadow-sm shadow-sky-100">
            <a href="{{ route('home') }}" class="shrink-0 hover:text-teal-600">صفحه اصلی</a>
            <span>/</span>
            <span class="truncate text-slate-700">{{ $pack->title }}</span>
        </nav>

        <section id="singleProduct" class="grid items-start gap-8 lg:grid-cols-2 lg:gap-14">

            {{-- گالری --}}
            <div class="mx-auto w-full min-w-0 max-w-lg lg:order-2 lg:max-w-none">
                <div class="group relative aspect-square overflow-hidden rounded-[2rem] bg-sky-100 shadow-lg shadow-sky-100">
                    <div id="gallery_pack_single_primary_img" class="size-full"><img class="size-full cursor-zoom-in object-cover transition duration-500 group-hover:scale-105" src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"></div>
                    <button type="button" id="ppZoomBtn" aria-label="بزرگنمایی" class="absolute left-4 top-4 z-10 flex size-11 cursor-pointer items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                    <div class="absolute bottom-4 right-4 z-10 flex gap-2">
                        <button type="button" data-step="-1" aria-label="تصویر قبلی" class="size-9 cursor-pointer rounded-full bg-white text-2xl shadow-md transition hover:scale-110">‹</button>
                        <button type="button" data-step="1" aria-label="تصویر بعدی" class="size-9 cursor-pointer rounded-full bg-white text-2xl shadow-md transition hover:scale-110">›</button>
                    </div>
                </div>

                <div class="mt-4 flex gap-3 overflow-x-auto p-1 touch-pan-x" style="scrollbar-width:none;">
                    <div class="gallery_pack_single ds-thumb w-20 sm:w-24 aspect-square shrink-0 cursor-pointer overflow-hidden rounded-2xl border-2 border-blue-500 ring-2 ring-blue-500"><img class="size-full object-cover" src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"></div>
                    @foreach ($pack->gallery as $gallery)
                        <div class="gallery_pack_single ds-thumb w-20 sm:w-24 aspect-square shrink-0 cursor-pointer overflow-hidden rounded-2xl border-2 border-transparent"><img class="size-full object-cover" loading="lazy" src="{{ asset('storage/' . ($gallery->image ?? 'default.png')) }}" alt="{{ $pack->title }}"></div>
                    @endforeach
                </div>
            </div>

            {{-- اطلاعات پک --}}
            <div class="flex min-w-0 flex-col gap-6 lg:order-1">
                <div>
                    @unless ($packNeedsInquiry)
                        @if ($packStock > 0)
                            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-1.5 text-xs font-medium text-emerald-700"><span class="size-2 rounded-full bg-emerald-500"></span> موجود در انبار</span>
                        @else
                            <span class="mb-4 inline-flex items-center gap-2 rounded-full bg-rose-50 px-4 py-1.5 text-xs font-medium text-rose-700"><span class="size-2 rounded-full bg-rose-500"></span> ناموجود</span>
                        @endif
                    @endunless

                    <h1 class="text-2xl font-extrabold leading-relaxed text-slate-900 sm:text-4xl sm:leading-snug">{{ $pack->title }}</h1>
                    @if ($pack->summary)
                        <p class="mt-4 text-sm leading-8 text-slate-500">{{ $pack->summary }}</p>
                    @endif
                </div>

                <div class="border-t border-slate-200 pt-5">
                    @unless ($packNeedsInquiry)
                        <div class="flex flex-wrap items-baseline gap-x-6 gap-y-2">
                            @if ($packShowOld)
                                <div class="flex items-center gap-2">
                                    <del class="in-fa text-xl text-slate-400">{{ number_format($packPrimary) }}</del>
                                    <span class="in-fa rounded-full bg-rose-50 px-2 py-1 text-xs font-medium text-rose-600">{{ $packPercent }}٪</span>
                                </div>
                            @endif
                            <div class="flex items-baseline gap-2 text-slate-900">
                                @if ($packFree)
                                    <span class="text-3xl font-extrabold">رایگان</span>
                                @else
                                    <span class="in-fa text-3xl font-extrabold sm:text-4xl">{{ number_format($packFinal) }}</span>
                                    <span class="text-base font-semibold">تومان</span>
                                @endif
                            </div>
                        </div>
                    @endunless

                    @if ($packSaving > 0)
                        <p class="mt-4 rounded-2xl bg-amber-50 p-3 text-center text-sm font-bold">با خرید این پک <span class="in-fa">{{ number_format($packSaving) }}</span> تومان نسبت به خرید جداگانه صرفه‌جویی می‌کنید</p>
                    @endif

                    <div class="mt-5 flex gap-3">
                        {{-- یک کنترل سبد خرید: در موبایل به نوار پایین صفحه می‌چسبد --}}
                        <div class="flex min-w-0 flex-1 items-center gap-3 max-lg:fixed max-lg:bottom-0 max-lg:right-0 max-lg:z-40 max-lg:w-full max-lg:border-t max-lg:border-slate-100 max-lg:bg-white max-lg:p-3 max-lg:shadow-2xl">
                            <div class="pp-cart h-12 min-w-0 flex-1 sm:h-16">
                                <div class="addPackToCartBtn" data-pack-id="{{ $pack->id }}" data-count="{{ $packStock }}" data-price="{{ (int) $packFinal }}"
        data-original-price="{{ $pack->primary_price ?? 0 }}"
        data-special-price="{{ $pack->secondary_price ?? '' }}"
        data-third-price="{{ $pack->third_price ?? '' }}">
        @if ($packNeedsInquiry)
        <a href="tel:{{ $setting['footerPhone'] ?? '' }}">
            استعلام قیمت
        </a>
        @elseif ($packStock < 1)
        <button type="button" disabled>
            ناموجود
        </button>
        @else
        <button onclick="addPackToCart(this)" data-pack-id="{{ $pack->id }}">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                    class="size-5 fill-current">
                    <path
                        d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 1 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm80 0a56 56 0 1 0 -112 0 56 56 0 1 0 112 0z">
                    </path>
                </svg>
            </div>
            <span>افزودن به سبد خرید</span>
        </button>
        @endif
    </div>
                            </div>
                            @unless ($packNeedsInquiry)
                                <span class="shrink-0 text-sm font-bold lg:hidden">
                                    @if ($packFree) رایگان @else <span class="in-fa">{{ number_format($packFinal) }}</span> تومان @endif
                                </span>
                            @endunless
                        </div>

                        <button type="button" id="ppWishBtn" data-id="{{ $pack->id }}" aria-label="افزودن به علاقه‌مندی‌ها" aria-pressed="false" class="flex size-14 shrink-0 cursor-pointer items-center justify-center rounded-2xl border border-slate-100 bg-white shadow-sm transition hover:text-rose-500 active:scale-90 disabled:opacity-60 sm:size-16 text-slate-700 max-lg:mr-auto">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </button>
                    </div>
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

        {{-- اقلام پک --}}
        <section class="mt-12 rounded-3xl border border-slate-100 bg-white p-4 shadow-xl shadow-sky-100/70 sm:p-8">
        {{-- اقلام داخل پک --}}
        <div class="w-full flex flex-col gap-4 justify-start items-start">
            <div class="w-full flex gap-2 justify-start items-center">
                <h6 class="font-bold">اقلام همراه</h6>
                <span class="text-xs text-slate-500">(<span class="in-fa">{{ count($items) }}</span> قلم)</span>
            </div>

            <div class="w-full flex flex-col gap-3">
                @foreach ($items as $item)
                <div class="w-full flex items-center gap-3 bg-white rounded-2xl border border-slate-100 p-2 lg:p-3"
                    style="box-shadow: 0 0 3px 2px rgba(3, 21, 34, 0.04);">

                    {{-- تصویر + تعداد --}}
                    <div class="relative w-16 h-16 lg:w-20 lg:h-20 shrink-0 flex justify-center items-center bg-sky-50 rounded-xl">
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}"
                            class="max-w-full max-h-full rounded-lg">
                        <span class="absolute -top-2 -right-2 min-w-6 h-6 px-1.5 flex justify-center items-center rounded-full bg-teal-600 text-white text-xs font-bold in-fa">
                            {{ $item['quantity'] }}×
                        </span>
                    </div>

                    {{-- عنوان و ویژگی‌ها --}}
                    <div class="flex-1 min-w-0 flex flex-col gap-1 text-sm max-lg:text-xs">
                        <span class="font-bold truncate">{{ $item['title'] }}</span>

                        @foreach ($item['attributes'] as $attribute)
                        <span class="flex items-center gap-1.5 text-slate-500 text-xs">
                            <span>{{ $attribute['feature'] }}:</span>
                            @if ($attribute['feature'] === 'رنگ' && preg_match('/^#[0-9a-fA-F]{3,8}$/', $attribute['value']))
                            <span class="inline-block w-4 h-4 rounded-full border border-slate-300"
                                style="background-color: {{ $attribute['value'] }}"></span>
                            @else
                            <span class="font-medium">{{ $attribute['value'] }}</span>
                            @endif
                        </span>
                        @endforeach

                        <span class="text-xs text-slate-500">
                            تعداد در پک: <b class="in-fa">{{ $item['quantity'] }}</b> عدد
                            @if ($item['unit_weight'] > 0)
                            · وزن هر عدد: <b class="in-fa">{{ rtrim(rtrim(number_format($item['unit_weight'], 3, '.', ''), '0'), '.') }}</b> کیلوگرم
                            @endif
                        </span>
                    </div>

                    {{-- قیمت --}}
                    <div class="shrink-0 flex flex-col gap-1 items-end text-xs">
                        @if ($item['unit_price'] > 0)
                        <span class="text-slate-500">
                         <span class="in-fa">{{ number_format($item['unit_price']) }}</span> تومان
                        </span>
                        <span class="font-bold text-slate-900 text-sm">
                            <span class="in-fa">{{ number_format($item['line_total']) }}</span> تومان
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        </section>

        {{-- تب‌ها --}}
        <section id="productTabs" class="mt-12 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-xl shadow-sky-100/70">
            <div role="tablist" class="flex overflow-x-auto border-b border-slate-100 bg-sky-50/60">
                <button type="button" role="tab" data-tab="description" aria-selected="true" class="product-tab-btn flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm border-teal-600 bg-white text-slate-900">توضیحات پک</button>
                <button type="button" role="tab" data-tab="specifications" aria-selected="false" class="product-tab-btn flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm border-transparent text-slate-500">مشخصات پک</button>
                <button type="button" role="tab" data-tab="reviews" aria-selected="false" class="product-tab-btn flex-1 cursor-pointer whitespace-nowrap border-b-[3px] px-3 py-4 text-xs font-semibold transition sm:flex-none sm:px-10 sm:text-sm border-transparent text-slate-500">نظرات کاربران</button>
            </div>

            <div class="product-tab-content pp-desc break-words p-6 text-sm leading-9 text-slate-600 sm:p-10" id="description">
                @if ($pack->description)
                    @if (strip_tags($pack->description) !== $pack->description)
                        {!! $pack->description !!}
                    @else
                        {!! nl2br(e($pack->description)) !!}
                    @endif
                @else
                    <p class="text-slate-400">توضیحاتی برای این پک ثبت نشده است.</p>
                @endif
            </div>

            <div class="product-tab-content hidden p-6 sm:p-10" id="specifications">
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">تعداد اقلام</dt>
                        <dd class="in-fa font-medium">{{ $totalQuantity }} عدد</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">وزن پک</dt>
                        <dd class="in-fa font-medium">{{ $weightLabel }} کیلوگرم</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">ارزش اقلام جداگانه</dt>
                        <dd class="in-fa font-medium">{{ number_format($itemsTotal) }} تومان</dd>
                    </div>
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

        {{-- مشابه‌ها: اگر $relatedPacks از کنترلر برسد نمایش داده می‌شود، وگرنه کارت‌های ثابت --}}
        <section class="mt-14">
            <div class="mb-6 flex items-center gap-4">
                <span class="h-px flex-1 bg-sky-200"></span>
                <h2 class="text-xl font-extrabold text-slate-900">محصولات مشابه</h2>
                <span class="h-px flex-1 bg-sky-200"></span>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                @forelse ($relatedPacks ?? [] as $related)
                    <a href="{{ route('pack.single', $related->id) }}" class="group overflow-hidden rounded-2xl bg-white shadow-lg shadow-sky-100/80 transition hover:-translate-y-1">
                        <img src="{{ asset('storage/' . ($related->image ?? 'default.png')) }}" alt="{{ $related->title }}" loading="lazy" class="aspect-[10/7] w-full bg-sky-50 object-cover">
                        <h3 class="p-4 text-center font-medium">{{ $related->title }}</h3>
                    </a>
                @empty
                    @foreach (['2.png' => 'ترازوهای فروشگاهی', '6.jpg' => 'ترازوهای صنعتی', '1.png' => 'باسکول‌ها'] as $image => $label)
                        <a href="{{ route('product.index') }}" class="group overflow-hidden rounded-2xl bg-white shadow-lg shadow-sky-100/80 transition hover:-translate-y-1">
                            <img src="{{ asset('img/' . $image) }}" alt="{{ $label }}" loading="lazy" class="aspect-[10/7] w-full bg-sky-50 object-cover">
                            <h3 class="p-4 text-center font-medium">{{ $label }}</h3>
                        </a>
                    @endforeach
                @endforelse
            </div>
        </section>
    </div>
</div>

<div id="ppLightbox" class="invisible fixed inset-0 z-[22223] flex items-center justify-center bg-slate-900/80 p-4 opacity-0 transition-all duration-300">
    <button type="button" id="ppLightboxClose" aria-label="بستن" class="absolute right-4 top-4 flex size-11 cursor-pointer items-center justify-center rounded-full bg-white text-2xl">×</button>
    <img id="ppLightboxImg" alt="{{ $pack->title }}" class="max-h-[85vh] max-w-full rounded-3xl">
</div>

<script>
    let gallery_pack_single_primary_img = document.getElementById('gallery_pack_single_primary_img')
    let gallery_pack_single = document.querySelectorAll('.gallery_pack_single')
    gallery_pack_single.forEach((item) => {
        item.addEventListener('click', function() {
            let src = item.children[0].getAttribute('src')
            gallery_pack_single_primary_img.children[0].setAttribute('src', src)
        })
    })
    let packId = "{{ $pack->id }}"
</script>
<script src="{{ asset('js/singlePack.js') }}"></script>
<script>
document.querySelectorAll('[data-step]').forEach(b=>b.addEventListener('click',()=>{
 const t=[...document.querySelectorAll('.ds-thumb')];if(!t.length)return;
 const i=Math.max(0,t.findIndex(x=>x.classList.contains('ring-2')));
 t[(i+Number(b.dataset.step)+t.length)%t.length].click();}));
document.querySelectorAll('.ds-thumb').forEach(x=>x.addEventListener('click',()=>{
 document.querySelectorAll('.ds-thumb').forEach(y=>{y.classList.remove('ring-2','ring-blue-500','border-blue-500');y.classList.add('border-transparent');});x.classList.remove('border-transparent');x.classList.add('ring-2','ring-blue-500','border-blue-500');}));
</script>
<script>
    (() => {
        // تب‌ها
        const tabs = document.querySelectorAll('.product-tab-btn');
        tabs.forEach(tab => tab.addEventListener('click', () => {
            tabs.forEach(t => {
                const on = t === tab;
                ['border-teal-600', 'bg-white', 'text-slate-900'].forEach(c => t.classList.toggle(c, on));
                ['border-transparent', 'text-slate-500'].forEach(c => t.classList.toggle(c, !on));
                t.setAttribute('aria-selected', on);
            });
            document.querySelectorAll('.product-tab-content').forEach(panel =>
                panel.classList.toggle('hidden', panel.id !== tab.dataset.tab));
        }));

        // علاقه‌مندی پک (فقط در مرورگر کاربر ذخیره می‌شود)
        const wishBtn = document.getElementById('ppWishBtn');
        const KEY = 'baskoolderakhtiPackWishlist';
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
            localStorage.setItem(KEY, JSON.stringify(list.includes(id) ? list.filter(i => i !== id) : [...list, id]));
            paint();
        });
        paint();
    })();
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
        const main = document.querySelector('#gallery_pack_single_primary_img img');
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
