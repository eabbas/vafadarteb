@extends('header')

@section('content')

    <style>
        :root {
            --medical-navy: #123B5D;
            --medical-blue: #1F6B91;
            --medical-teal: #0F8B8D;
            --medical-mint: #DDF2EE;
            --medical-soft-blue: #EAF5F8;
            --medical-line: #D7E7EC;
            --medical-coral: #F28C72;
        }

        .medical-page {
            color: var(--medical-navy);
        }

        .medical-banner {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: linear-gradient(115deg, #123B5D 0%, #176B83 58%, #0F8B8D 100%);
            box-shadow: 0 18px 45px rgba(18, 59, 93, .13);
        }

        .medical-banner::before,
        .medical-banner::after {
            content: "";
            position: absolute;
            z-index: -1;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 9999px;
        }

        .medical-banner::before {
            width: 370px;
            height: 370px;
            left: -105px;
            top: -190px;
        }

        .medical-banner::after {
            width: 270px;
            height: 270px;
            left: 35px;
            bottom: -190px;
        }

        .medical-banner-art {
            position: relative;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .medical-banner-art::before {
            content: "";
            position: absolute;
            width: 205px;
            height: 205px;
            border-radius: 50%;
            background: rgba(255,255,255,.10);
        }

        .medical-glass-card {
            background: rgba(255,255,255,.11);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(8px);
        }

        .medical-feature-card {
            border: 1px solid var(--medical-line);
            background: #fff;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .medical-feature-card:hover {
            transform: translateY(-5px);
            border-color: #9BCFD2;
            box-shadow: 0 16px 30px rgba(18,59,93,.08);
        }

        .medical-icon-box {
            background: var(--medical-soft-blue);
            color: var(--medical-teal);
        }

        .medical-mini-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #EAF5F8 0%, #DDF2EE 100%);
        }

        .medical-mini-banner::after {
            content: "+";
            position: absolute;
            left: 18px;
            bottom: -48px;
            color: rgba(15,139,141,.10);
            font-size: 190px;
            line-height: 1;
            font-weight: 800;
            pointer-events: none;
        }

        .medical-product-wrap {
            --pastel-purple: #0F8B8D;
            --cream-color: #EAF5F8;
            border: 1px solid var(--medical-line);
            border-radius: 18px;
            background: #fff;
            padding: 18px;
            box-shadow: 0 12px 35px rgba(18,59,93,.045);
        }

        @media (max-width: 767px) {
            .medical-banner-art { min-height: 145px; }
            .medical-banner-art::before { width: 145px; height: 145px; }
        }
    </style>

    <!-- breadcrumb -->
    <section class="w-11/12 mx-auto lg:mb-5 py-5 flex flex-row justify-between items-center text-[#6D8A9A] text-xs lg:text-sm mt-5">
        <nav class="flex flex-row items-center text-xs lg:text-base">
            <div>
                <a href="{{ url('/') }}" class="leading-[2.17]">
                    <span class="border-b border-[#6D8A9A] lg:border-none text-(--pastel-purple)">فروشگاه وفادار طب</span>
                    <span class="mx-3 text-(--primary-text-color)">/</span>
                </a>
            </div>



            <div>
                <a href="{{ route('product.single', $product->id) }}" class="leading-[2.17]">
                    <span class="border-b border-[#6D8A9A] lg:border-none text-(--pastel-purple)">
                        {{ $product->title }}
                    </span>
                </a>
            </div>
        </nav>
    </section>
    <!-- /breadcrumb -->


    <!-- medical static hero banner -->
    <section class="medical-page w-11/12 mx-auto mb-8 lg:mb-12">
        <div class="medical-banner rounded-2xl lg:rounded-[28px] text-white px-6 py-7 lg:px-12 lg:py-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-center">
                <div class="relative z-10 text-right">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/20 px-3 py-1.5 text-[11px] lg:text-xs text-white/90 mb-4">
                        <span class="size-2 rounded-full bg-[#8BE0CF]"></span>
                        فروشگاه تجهیزات پزشکی وفادار طب
                    </span>
                    <h2 class="text-2xl lg:text-4xl xl:text-[42px] font-black leading-[1.7]">
                        مراقبت بهتر، با انتخابی آگاهانه
                    </h2>
                    <p class="text-sm lg:text-base leading-8 text-white/80 mt-3 max-w-xl">
                        ابزارهای کاربردی برای مراقبت، پایش سلامت و استفاده روزمره؛
                        همه‌چیز را با آرامش بررسی کنید و متناسب با نیازتان انتخاب کنید.
                    </p>
                </div>

            </div>
        </div>
    </section>
    <!-- /medical static hero banner -->

    <!-- single product -->
    <section id="singleProduct" class="medical-product-wrap w-11/12 text-(--primary-text-color) mx-auto">
        <div class="flex flex-col lg:flex-row">

            <!-- gallery -->
            <div class="lg:ml-4 shrink-0 lg:w-[36%] overflow-hidden">
                <div class="flex flex-col items-center lg:items-start lg:max-w-[368px] xl:max-w-[580px]">
                    <div class="w-full h-[250px] lg:h-[432px] flex justify-center items-center cursor-pointer">
                        <img class="gallery_pack_single_primary_img w-full h-full object-cover rounded-lg"
                             id="mainImage" src="{{ $mainImage }}" alt="{{ $product->title }}">
                    </div>

                    @if ($galleryMedia->isNotEmpty())
                        <div class="w-full overflow-x-auto touch-pan-x" style="scrollbar-width:none;">
                            <div class="flex flex-row items-center mt-5 mb-3">
                                @foreach ($galleryMedia as $media)
                                    <div class="cursor-pointer rounded borderborder-gray-800 p-1 ml-2 gallery">
                                        <div class="w-[72px] h-[72px] gallery_pack_single">
                                            <img class="size-full object-cover" loading="lazy"
                                                 src="{{ asset('storage/' . $media->media_path) }}"
                                                 alt="{{ $product->title }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <!-- /gallery -->

            <div class="grow min-w-0 flex flex-row gap-3">

                <!-- product info -->
                <div class="w-full lg:w-1/2 xl:w-7/12">
                    <h1 class="text-base xl:text-3xl text-(--primary-text-color) font-bold mt-3 mb-2 pointer-events-none px-2 lg:px-0">
                        {{ $product->title }}
                    </h1>

                    @if ($product->brand)
                        <div class="lg:pb-5 mb-5 lg:border-bborder-gray-800 px-2 lg:px-0">
                            <span class="text-xs text-[#6D8A9A]">{{ $product->brand->title }}</span>
                        </div>
                    @endif

                    @if (!empty($product->product_features))
                        <div class="mt-5 space-y-4" id="productFeatureSelector">
                            <div>
                                <h3 class="font-bold text-sm">انتخاب ویژگی‌های محصول</h3>
                                <p class="text-xs text-[#9B91A9] mt-1">
                                    برای مشاهده گزینه‌های بعدی، ابتدا یک مورد را انتخاب کنید.
                                </p>
                            </div>

                            <div id="productFeatureLevels" class="space-y-4"></div>

                            <p id="featureSelectionHint" class="text-xs text-[#9B91A9]">
                                لطفاً ویژگی‌های محصول را انتخاب کنید.
                            </p>
                        </div>
                    @endif

                    @if (count($product->attributes) > 0)
                        <div class="w-full pb-3 lg:pb-0 border-bborder-gray-800 lg:border-none px-2 lg:px-0">
                            <h3 class="text-lg font-bold py-3 hidden lg:block">ویژگی ها</h3>

                            <h3 class="text-base font-bold py-3 lg:hidden flex flex-row justify-between items-center">
                                <span>ویژگی ها</span>
                                <a href="#phoneDetails" class="text-xs flex flex-row items-center">
                                    <span>مشاهده همه</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 320 512">
                                        <path fill="var(--color-fill)"
                                              d="M52.7 267.3c-6.2-6.2-6.2-16.4 0-22.6l160-160c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6L86.6 256 235.3 404.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 0-22.6 0l-160-160z" />
                                    </svg>
                                </a>
                            </h3>

                            <ul class="w-full flex flex-row items-center lg:grid lg:grid-cols-3 gap-1 overflow-x-auto"
                                style="scrollbar-width:none;">
                                @foreach ($product->attributes as $attr)
                                    @if ($product->attributes[0] !== $attr)
                                        <li class="w-fit lg:w-full bg-(--cream-color) p-2 rounded-md h-full">
                                            <div class="flex flex-row items-center">
                                                <p class="text-sm text-[var(--primary-text-color-secondary)]">
                                                    {{ $attr['key'] }}
                                                </p>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-3 mr-2 lg:hidden"
                                                     viewBox="0 0 320 512">
                                                    <path fill="var(--color-fill)"
                                                          d="M52.7 267.3c-6.2-6.2-6.2-16.4 0-22.6l160-160c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6L86.6 256 235.3 404.7c6.2 6.2 16.4 0 22.6 0s6.2-16.4 0-22.6l-160-160z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-(--primary-text-color) font-bold">
                                                {{ $attr['value'] }}
                                            </p>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>

                        <div class="hidden lg:flex flex-row gap-4 justify-center items-center mt-4">
                            <hr class="border-tborder-gray-800 w-1/6 xl:w-full">

                            <a href="#attrDesktop"
                               class="px-4 py-2 rounded-md flex flex-row gap-2 items-center justify-center borderborder-gray-800 cursor-pointer w-4/6 xl:w-full">
                                <span class="text-(--primary-text-color) text-sm font-bold w-[120px]">مشاهده ویژگی ها</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 320 512">
                                    <path fill="var(--color-fill)"
                                          d="M52.7 267.3c-6.2-6.2-6.2-16.4 0-22.6l160-160c6.2-6.2 16.4 0 22.6 0s6.2-16.4 0-22.6L86.6 256 235.3 404.7c6.2 6.2 16.4 0 22.6 0s6.2-16.4 0-22.6l-160-160z" />
                                </svg>
                            </a>

                            <hr class="border-tborder-gray-800 w-1/6 xl:w-full">
                        </div>
                    @endif

                    @if ($product->summary)
                        <div class="my-3 hidden lg:flex flex-row gap-2">
                            <span class="size-[18px] shrink-0 flex justify-center items-center bg-(--pastel-purple) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-[18px] fill-white"
                                     viewBox="0 0 192 512">
                                    <path
                                            d="M64 64a32 32 0 1 1 128 0A32 32 0 1 1 64 64zM16 176c-8.8 0-16 7.2-16 16V448h64V192H32c-8.8 0-16-7.2-16-16z" />
                                </svg>
                            </span>
                            <p class="text-sm leading-[2.15] text-[#6D8A9A] text-justify">
                                {{ $product->summary }}
                            </p>
                        </div>
                    @endif
                </div>
                <!-- /product info -->

                <!-- buy box (desktop) -->
                <div class="hidden lg:block lg:w-1/2 xl:w-5/12">
                    <div class="sticky top-10">
                        <div class="bg-[#F5FAFB] rounded-md p-5 text-(--primary-text-color) shadow-md shadow-gray-300" >
                            <h3 class="pb-2 font-medium">فروشنده</h3>

                            <div class="flex flex-row items-start gap-4 py-4 border-b border-(--border-color)">
                                <div class="size-6 rounded-full bg-g mt-[5px]"></div>
                                <h3 class="leading-[2.15] mb-1">فروشگاه وفادار طب</h3>
                            </div>

                            <div class="py-4 products" data-product-id="{{ $product->id }}">
                                <div class="flex flex-row justify-end mb-3" id="priceBox">
                                    <div class="text-left">
                                        <div class="hidden flex-row items-end gap-3 secondary-price"
                                             id="featureOldPriceWrap">
                                            <span class="text-xs text-[#6D8A9A] line-through in-fa abolished"
                                                  id="featureOldPrice"></span>
                                            <span class="hidden px-2 leading-[1.9] bg-[var(--color-discount-bg)] text-(--discount-color-text) text-xs font-medium rounded-full percent in-fa"
                                                  id="featureDiscount"></span>
                                        </div>

                                        <div class="flex flex-row gap-1 mt-1 items-end">
                                            <span class="text-lg font-bold in-fa mainPrice"
                                                  id="featureMainPrice">{{ number_format($product->secondary_price ?: $product->primary_price) }}</span>
                                            <span class="text-xs pb-1.5">تومان</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-full h-12 addToCartBtns"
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
                                            class="grid px-3 py-1.5 w-full text-xs shrink-0 place-items-center rounded-[7px] bg-[#0F8B8D] text-white font-bold transition-all duration-200 hover:brightness-110 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5">

                                            افزودن به سبد خرید
                                    </button>
                                </div>

                                <p class="text-xs text-rose-500 mt-2 hidden" data-feature-stock-message></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /buy box (desktop) -->

            </div>
        </div>
    </section>
    <!-- /single product -->

    <!-- medical static trust strip -->
    <section class="medical-page w-11/12 mx-auto mt-8 lg:mt-12">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4">
            <div class="medical-feature-card rounded-2xl p-4 lg:p-5 flex items-center gap-3">
                <div class="medical-icon-box size-11 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs lg:text-sm font-extrabold">انتخاب مطمئن</h3>
                    <p class="text-[10px] lg:text-xs text-slate-500 mt-1">بررسی مشخصات پیش از خرید</p>
                </div>
            </div>

            <div class="medical-feature-card rounded-2xl p-4 lg:p-5 flex items-center gap-3">
                <div class="medical-icon-box size-11 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 7h11v10H3zM14 10h4l3 3v4h-7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <circle cx="7.5" cy="18" r="1.8" stroke="currentColor" stroke-width="1.8"/>
                        <circle cx="17.5" cy="18" r="1.8" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs lg:text-sm font-extrabold">تجربه خرید ساده</h3>
                    <p class="text-[10px] lg:text-xs text-slate-500 mt-1">فرآیند روشن و قابل پیگیری</p>
                </div>
            </div>

            <div class="medical-feature-card rounded-2xl p-4 lg:p-5 flex items-center gap-3">
                <div class="medical-icon-box size-11 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3v18M3 12h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs lg:text-sm font-extrabold">تنوع تجهیزات</h3>
                    <p class="text-[10px] lg:text-xs text-slate-500 mt-1">برای نیازهای مختلف مراقبتی</p>
                </div>
            </div>

            <div class="medical-feature-card rounded-2xl p-4 lg:p-5 flex items-center gap-3">
                <div class="medical-icon-box size-11 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 5h16v11H8l-4 4V5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M8 9h8M8 12h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs lg:text-sm font-extrabold">راهنمایی خرید</h3>
                    <p class="text-[10px] lg:text-xs text-slate-500 mt-1">اطلاعات لازم برای انتخاب بهتر</p>
                </div>
            </div>
        </div>
    </section>
    <!-- /medical static trust strip -->

    <!-- medical static category banners -->
    <section class="medical-page w-11/12 mx-auto mt-10 lg:mt-16">
        <div class="flex items-end justify-between gap-3 mb-5 lg:mb-7">
            <div>
                <span class="text-xs font-bold text-[#0F8B8D]">دنیای مراقبت و سلامت</span>
                <h2 class="text-xl lg:text-2xl font-black mt-2">برای هر نیاز، یک انتخاب مناسب</h2>
                <p class="text-xs lg:text-sm text-slate-500 mt-2">نگاهی به گروه‌های پرکاربرد تجهیزات پزشکی</p>
            </div>
            <span class="hidden sm:block text-xs text-slate-400">MEDICAL EQUIPMENT</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <article class="medical-mini-banner rounded-2xl p-5 lg:p-6 min-h-[190px] flex flex-col justify-between">
                <div class="relative z-10">
                    <span class="text-[11px] font-bold text-[#0F8B8D]">01 / مراقبت در خانه</span>
                    <h3 class="text-lg font-black text-[#123B5D] mt-3">سلامت در خانه</h3>
                    <p class="text-xs leading-6 text-slate-600 mt-2 max-w-[230px]">ابزارهای کاربردی برای مراقبت و بررسی وضعیت سلامت در محیط خانه.</p>
                </div>
                <div class="relative z-10 flex items-center gap-2 text-xs font-bold text-[#0F6F78] mt-4">
                    مراقبت هوشمندانه
                    <span>←</span>
                </div>
                <svg class="absolute left-5 top-5 size-16 text-[#0F8B8D]/25" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 11.5 12 4l9 7.5V21h-6v-6H9v6H3v-9.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M12 8v6m-3-3h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </article>

            <article class="rounded-2xl p-5 lg:p-6 min-h-[190px] flex flex-col justify-between text-white relative overflow-hidden"
                     style="background:linear-gradient(135deg,#1F6B91 0%,#123B5D 100%)">
                <div class="absolute -left-10 -bottom-16 size-48 rounded-full border border-white/10"></div>
                <div class="relative z-10">
                    <span class="text-[11px] font-bold text-[#A9E6DC]">02 / پایش سلامت</span>
                    <h3 class="text-lg font-black mt-3">اندازه‌گیری و پایش</h3>
                    <p class="text-xs leading-6 text-white/75 mt-2 max-w-[230px]">آشنایی با ابزارهای سنجش و پایش شاخص‌های مهم سلامت.</p>
                </div>
                <div class="relative z-10 flex items-center gap-2 text-xs font-bold text-[#A9E6DC] mt-4">
                    آگاهی بیشتر، انتخاب بهتر
                    <span>←</span>
                </div>
                <svg class="absolute left-5 top-5 size-16 text-white/25" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 12h4l2.2-5 4.1 10 2.1-5H21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="2" y="3" width="20" height="18" rx="3" stroke="currentColor" stroke-width="1.2"/>
                </svg>
            </article>

            <article class="medical-mini-banner rounded-2xl p-5 lg:p-6 min-h-[190px] flex flex-col justify-between">
                <div class="relative z-10">
                    <span class="text-[11px] font-bold text-[#0F8B8D]">03 / تجهیزات کاربردی</span>
                    <h3 class="text-lg font-black text-[#123B5D] mt-3">ابزارهای تخصصی</h3>
                    <p class="text-xs leading-6 text-slate-600 mt-2 max-w-[230px]">مروری بر تجهیزات مورد استفاده در محیط‌های درمانی و مراقبتی.</p>
                </div>
                <div class="relative z-10 flex items-center gap-2 text-xs font-bold text-[#0F6F78] mt-4">
                    شناخت تجهیزات
                    <span>←</span>
                </div>
                <svg class="absolute left-5 top-5 size-16 text-[#0F8B8D]/25" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 3v5a4 4 0 0 0 8 0V3M6 3h4m4 0h4M12 12v2a5 5 0 0 0 10 0v-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="22" cy="11" r="1" fill="currentColor"/>
                </svg>
            </article>
        </div>
    </section>
    <!-- /medical static category banners -->


    <!-- specifications table (mobile) -->
    @if (count($product->attributes) > 0)
        <section class="w-11/12 mx-auto lg:hidden text-(--primary-text-color)" id="phoneDetails">
            <div class="py-5 px-2">
                <h3 class="text-lg font-bold leading-[180%] mb-4">جدول مشخصات</h3>

                @foreach ($product->attributes as $attribute)
                    @if ($attribute['key'] !== 'رنگ')
                        <div class="flex flex-row border-b border-(--border-color)">
                            <div class="w-1/4 p-1 text-[10px] bg-[var(--color-secondary-bg)] leading-[180%]">
                                {{ $attribute['key'] }}
                            </div>
                            <div class="w-3/4 p-1 text-[10px] leading-[180%]">
                                {{ $attribute['value'] }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif
    <!-- /specifications table (mobile) -->

    <!-- description -->
    @if ($product->description)
        <section class="w-11/12 mx-auto text-(--primary-text-color) mt-4 lg:pb-10">
            <div class="hidden lg:block sticky top-0 bg-white">
                <div class="flex flex-row border-b border-(--border-color)">
                    <span class="text-sm font-medium leading-[180%] py-2 px-4 text-g border-b-4 border-g rounded-b-sm">
                        توضیحات
                    </span>
                </div>
            </div>

            <div class="py-3">
                {!! $product->description !!}
            </div>
        </section>
    @endif
    <!-- /description -->


    <!-- medical static information banner -->
    <section class="medical-page w-11/12 mx-auto mt-8 lg:mt-12 mb-8">
        <div class="rounded-2xl lg:rounded-[26px] border border-[#D7E7EC] bg-[#F5FAFB] p-5 lg:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <div class="size-12 lg:size-14 rounded-2xl bg-[#DDF2EE] text-[#0F8B8D] flex items-center justify-center shrink-0">
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3 4 6v5c0 5 3.5 8 8 10 4.5-2 8-5 8-10V6l-8-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M12 7v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-bold text-[#0F8B8D]">راهنمای انتخاب</span>
                    <h2 class="text-lg lg:text-xl font-black text-[#123B5D] mt-1">قبل از خرید، مشخصات محصول را بررسی کنید</h2>
                    <p class="text-xs lg:text-sm leading-7 text-slate-500 mt-2 max-w-3xl">
                        نوع کاربرد، ویژگی‌های فنی، شرایط استفاده و نیاز خود را در نظر بگیرید تا انتخابی متناسب داشته باشید.
                        اطلاعات همین صفحه می‌تواند نقطه شروع خوبی برای مقایسه باشد.
                    </p>
                </div>
            </div>
            <a href="#singleProduct" class="shrink-0 inline-flex items-center gap-2 rounded-xl bg-[#123B5D] text-white px-5 py-3 text-xs font-bold hover:bg-[#0F8B8D] transition">
                بازگشت به محصول
                <span>↑</span>
            </a>
        </div>
    </section>
    <!-- /medical static information banner -->

    <!-- specifications table (desktop) -->
    @if (count($product->attributes) > 0)
        <section class="w-11/12 mx-auto text-(--primary-text-color) mt-4 pb-28 lg:pb-10 hidden lg:block">
            <div class="sticky top-0 bg-panel z-[555]">
                <div class="flex flex-row border-b border-(--border-color)">
                    <span class="text-sm font-medium leading-[180%] py-2 px-4 text-g border-b-4 border-g rounded-b-sm">
                        مشخصات
                    </span>
                </div>
            </div>

            <div class="2xl:w-9/12 w-full mt-4">
                <div class="py-3">
                    <h2 class="font-bold leading-[2.17]">مشخصات</h2>
                    <div class="w-[70px] h-0.5 bg-g mt-2"></div>
                </div>

                <div class="mt-4 pt-4 flex flex-row items-start" id="attrDesktop">
                    <div class="w-1/4">
                        <h2 class="font-bold leading-[2.17]">مشخصات کلی</h2>
                    </div>

                    <div class="w-3/4">
                        @foreach ($product->attributes as $attribute)
                            @if ($attribute['key'] !== 'رنگ')
                                <div class="flex flex-row items-start">
                                    <div class="w-1/4 text-[#6D8A9A] text-sm py-3 leading-[2.17]">
                                        {{ $attribute['key'] }}
                                    </div>

                                    <div class="w-3/4 text-sm py-3 leading-[2.17] {{ $loop->last ? '' : 'border-bborder-gray-800' }}">
                                        {{ $attribute['value'] }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- /specifications table (desktop) -->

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
    <div class="w-full px-2 py-3 bg-[#F5FAFB] fixed bottom-0 right-0 lg:hidden border-tborder-gray-800 text-(--primary-text-color) z-40">
        <div class="flex flex-row justify-between items-center py-2 gap-3">
            <div class="w-1/2 h-12 addToCartBtns pr-5"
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
                                            class="grid px-3 py-1.5 w-full text-xs shrink-0 place-items-center rounded-[7px] bg-[#0F8B8D] text-white font-bold transition-all duration-200 hover:brightness-110 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5">

                                            افزودن به سبد خرید
                                    </button>
            </div>

            <div class="flex flex-row items-center gap-2 text-sm" id="footer-price">
                <span class="hidden font-bold text-xs text-gray-400 in-fa line-through abolished"
                      id="mobileOldPrice"></span>
                <span class="font-bold in-fa mainPrice"
                      id="mobileMainPrice">{{ number_format($product->secondary_price ?: $product->primary_price) }}</span>
                <span class="font-medium text-xs">تومان</span>
            </div>
        </div>
    </div>
    <!-- /buy bar (mobile) -->
<script>
    localStorage.getItem('vafadarLocalStorageProducts')
    Object.keys(localStorage)
    console.log(localStorage)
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
            'grid w-full px-3 py-1.5 text-white font-bold text-xs shrink-0 place-items-center rounded-[7px] bg-[#0F8B8D] transition-all duration-200 hover:brightness-110 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5';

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

                if (stock < 1) {
                    button.disabled = true;
                    button.removeAttribute('onclick');

                    button.classList.add('opacity-50', 'cursor-not-allowed');
                    button.classList.remove('cursor-pointer', 'hover:bg-(--green-btn)', 'group');

                    button.innerHTML = `<span class="text-xs flex items-center justify-center"><svg class="size-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                        </svg></span>`;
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
@endsection