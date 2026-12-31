@extends('app.document')
@section('title', 'درباره ما')
@section('content')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        vazir: ['Ketabyar', 'Tahoma', 'Arial', 'sans-serif']
                    },
                    colors: {
                        brand: '#0b8f4d',
                        brandDark: '#08733e',
                        cream: '#f7f2e9',
                        softGreen: '#edf6ed'
                    },
                    boxShadow: {
                        soft: '0 12px 40px rgba(20, 60, 35, .08)'
                    }
                }
            }
        }
    </script>
    <style>
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Regular.ttf") format("truetype"); font-weight: bold; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Medium.ttf") format("truetype"); font-weight: bold; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Bold.ttf") format("truetype"); font-weight: bold; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-ExtraBold.ttf") format("truetype"); font-weight: bold; font-display: swap; }
    </style>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: Vazirmatn, Tahoma, Arial, sans-serif; }
        .container-x { width: min(1180px, calc(100% - 32px)); margin-inline: auto; }
        .glass { background: rgba(255,255,255,.76); backdrop-filter: blur(12px); }
        .line-title::after {
            content: ""; display: block; width: 46px; height: 3px;
            background: #0b8f4d; border-radius: 99px; margin: 10px auto 0;
        }
        .hero-image { min-height: 420px; }
        @media (max-width: 768px) {
            .hero-image { min-height: 280px; }
        }
    </style>


    <style>
        .vt-page {
            --vt-title: var(--title, #1e293b);
            --vt-primary: var(--primary_color, #6ee7b7);
            --vt-product: var(--product, #9BF2C7);
            --vt-footer: var(--greey_section, #1f2937);
            --vt-gold: var(--gold-primary, #047857);
            --vt-secondary: var(--secondary-text, #cbd5e1);
        }
        .vt-page .vt-icon-bg { background-color: color-mix(in srgb, var(--vt-primary) 40%, transparent); }
        .vt-page .vt-footer-overlay { background-color: color-mix(in srgb, var(--vt-footer) 90%, transparent); }
        .vt-page .vt-t { transition: all .3s ease; }
        .vt-page .vt-ts { transition: max-height .6s ease; }
        .vt-page .hover-lift { transition: transform .3s ease, box-shadow .3s ease; }
        .vt-page .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0,0,0,.05); }
        .vt-page .mask-shadow { filter: drop-shadow(0 20px 25px rgba(0,0,0,.12)); }
        .vt-page .custom-input { background: transparent; border: 0; }
        .vt-page .vt-faq { max-height: 3rem; }
        .vt-page .vt-faq.is-open { max-height: 31rem; }
        .vt-page .vt-faq.is-open .vt-faq-arrow { transform: rotate(180deg); }
    </style>

    <div dir="rtl" class="vt-page w-full flex flex-col gap-8 items-center mt-14">

    <!-- بخش هیرو (Hero Section) -->
    <section class="bg-[#F2FAFD] relative w-full">
        <div class="w-11/12 mx-auto px-4 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-12">

                <!-- تصویر سمت چپ -->
                <div class="w-full h-full lg:w-1/2 flex justify-center relative">
                    <!-- تصویر ماسک (جایگزین با عکس خودتان) -->
                    <img src="{{asset('assets/img/about_my_hero.webp')}}" alt="ماسک KN95" class="min-w-[66.666667%] min-h-[66.666667%] max-w-full sm:max-h-[22.5rem] max-h-[15rem] relative z-10 mask-shadow">
                </div>

                <!-- متن سمت راست -->
                <div class="w-full lg:w-1/2 text-center lg:text-center z-10">
                    <h1 class="text-4xl lg:text-6xl font-extrabold text-[#0f172a] mb-4">درباره ما</h1>
                    <h2 class="text-xl lg:text-2xl font-semibold text-[#64748b] mb-6">{{ $aboutUs?->title ?? 'سلامتی شما، انگیزه‌ی ماست' }}</h2>
                    <div class="w-24 h-1 bg-[#10b981] rounded-full mb-6 mx-auto"></div>
                    <p class="text-[#64748b] leading-relaxed sm:text-lg lg:text-xl mx-auto">
                        ما در فروشگاه وفادارطب با هدف تأمین محصولات بهداشتی باکیفیت و قیمت مناسب، در کنار شما هستیم.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- بخش داستان ما (Story Section) -->
    <section class="w-11/12">

        <div class="w-full h-full bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-50 flex flex-col md:flex-row items-stretch hover-lift p-7 gap-3">



            <!-- متن سمت چپ -->
            <div class="w-full md:w-1/2 flex flex-col gap-4 justify-center max-md:items-center">
                <h2 class="text-3xl font-bold text-[var(--vt-title)]">داستان ما</h2>
                <div class="w-16 h-1 bg-[var(--vt-product)] rounded-full mb-6"></div>
                <p class="text-zinc-500 font-bold leading-loose text-justify lg:text-right text-base lg:text-lg max-md:text-center whitespace-pre-line">@if($aboutUs?->description){{ $aboutUs->description }}@else فروشگاه ویکودین از دل دغدغه‌ای ساده اما مهم متولد شد: دغدغه‌ی دسترسی آسان به محصولات بهداشتی با کیفیت و مطمئن. <br>ما باور داریم که سلامت، بزرگترین سرمایه هر فرد و جامعه است و به همین دلیل، تمام تلاش خود را می‌کنیم تا بهترین محصولات را با مناسب‌ترین قیمت در اختیار شما قرار دهیم @endif</p>
                <!-- <p class="text-zinc-500 font-bold leading-loose text-justify lg:text-right text-base lg:text-lg">ما باور داریم که سلامت، بزرگترین سرمایه هر فرد و جامعه است و به همین دلیل، تمام تلاش خود را می‌کنیم تا بهترین محصولات را با مناسب‌ترین قیمت در اختیار شما قرار دهی</p> -->
            </div>

            <!-- تصویر سمت راست -->
            <div class="w-full md:w-1/2 relative flex items-center justify-center">
                <!-- تصویر ماسک و ضدعفونی (جایگزین با عکس خودتان) -->
                <img src="{{ $aboutUs?->image ? asset('storage/' . $aboutUs->image) : asset('assets/img/abotmy_my_history.webp') }}" alt="{{ $aboutUs?->image_title ?? 'داستان ما' }}" class="min-w-[66.666667%] lg:min-h-[15rem] max-w-full w-full sm:max-h-[22.5rem] max-h-[17.5rem] object-cover rounded-xl">
                @if($aboutUs?->image_title || $aboutUs?->image_subtitle)
                    <div class="absolute bottom-0 inset-x-0 p-5 rounded-b-xl bg-gradient-to-t from-black/70 to-transparent text-white">
                        <h3 class="text-xl font-bold">{{ $aboutUs->image_title }}</h3>
                        <p class="mt-1 text-sm text-white/90">{{ $aboutUs->image_subtitle }}</p>
                    </div>
                @endif
                <!-- دایره‌های تزئینی -->
                <!-- <div class="absolute top-10 right-10 w-40 h-40 bg-[#10b981] rounded-full opacity-10"></div> -->
            </div>
        </div>

    </section>

    <!-- بخش ارزش‌های ما (Values Section) -->
    <section class="w-11/12 bg-white flex flex-col justify-center gap-4 p-5 rounded-xl">


        <div class="text-center">
            <h2 class="xl:text-4xl lg:text-3xl sm:text-2xl text-xl font-bold text-[#0f172a] mb-4">ارزش‌های ما</h2>
            <p class="text-zinc-400 font-bold max-lg:text-sm max-sm:text-xs">آنچه ما را متفاوت می‌کند</p>
            <div class="w-16 h-1 bg-[#10b981] rounded-full mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- کارت ۱: قیمت مناسب -->
            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">قیمت مناسب</h3>
                <p class="xl:text-sm text-xs text-[#64748b]">سلامتی با هزینه معقول</p>
            </div>

            <!-- کارت ۲: تضمین اصالت کالا -->

            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">تضمین اصالت کالا</h3>
                <p class="xl:text-sm text-xs text-[#64748b]">خریدی مطمئن و آرام</p>
            </div>

            <!-- کارت ۳: پشتیبانی حرفه‌ای -->


            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">پشتیبانی حرفه‌ای</h3>
                <p class="xl:text-sm text-xs text-[#64748b]">همیشه همراه شما هستیم</p>
            </div>

            <!-- کارت ۴: کیفیت تضمینی -->

            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full truncate">کیفیت تضمینی</h3>
                <p class="xl:text-sm text-xs text-[#64748b]">محصولات اورجینال و باکیفیت</p>
            </div>

        </div>

    </section>

    <!-- بخش آمار (Stats Bar) -->
    <section class="w-11/12">
        <div class="bg-[#EAF8F9] rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-8 py-5 lg:px-[4.25rem] px-5"><!-- آمار ۱ -->
            <div class="flex max-md:flex-col max-sm:flex-row items-center gap-4 w-full md:w-auto justify-center md:justify-start">
                <div class="">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="sm:size-10 size-9 fill-green-600">
                        <path d="M248.8 309.7c-27.6-30.3-65.5-101-71.8-261.7H399.1c-6.4 160.7-44.3 231.4-71.8 261.7c-13.7 15.1-25.9 21.4-33.1 24.1c-2.6 1-4.7 1.5-6.1 1.9c-1.4-.3-3.5-.9-6.1-1.9c-7.2-2.7-19.4-9-33.1-24.1zM400 0H176c-26.5 0-48.1 21.8-47.1 48.2c.2 5.3 .4 10.6 .7 15.8H24C10.7 64 0 74.7 0 88C0 196.5 45.9 265.7 101.5 308.6c53.9 41.7 115.7 57.6 149.5 63.7c4.7 2.5 9.1 4.5 13.1 6.1V464H184c-13.3 0-24 10.7-24 24s10.7 24 24 24H288 392c13.3 0 24-10.7 24-24s-10.7-24-24-24H312V378.4c4-1.6 8.4-3.6 13.1-6.1c33.8-6 95.5-22 149.5-63.7C530.1 265.7 576 196.5 576 88c0-13.3-10.7-24-24-24H446.4c.3-5.2 .5-10.4 .7-15.8C448.1 21.8 426.5 0 400 0zm42.7 112h84.4c-6 78.4-41.3 127.3-81.9 158.6c-17.5 13.6-36.3 24-54.4 32c22.7-40.3 42.8-100.5 51.9-190.6zM185.2 302.6c-18.1-8-36.8-18.4-54.4-32C90.2 239.3 54.9 190.4 48.9 112h84.4c9.1 90.1 29.2 150.3 51.9 190.6z" />
                    </svg>
                </div>
                <div class="text-[#0f172a] flex flex-col max-md:items-center max-sm:items-start">
                    <span class="block lg:text-3xl sm:text-2xl text-2xl font-bold">۳ سال</span>
                    <span class="text-zinc-500 max-lg:text-sm font-bold">سابقه فعالیت</span>
                </div>
            </div>

            <div class="hidden sm:block w-0.5 h-12 bg-zinc-200"></div>

            <!-- آمار ۲ -->


            <div class="flex max-md:flex-col max-sm:flex-row items-center gap-4 w-full md:w-auto justify-center md:justify-start">
                <div class="">
                    <svg class="sm:size-10 size-9 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="text-[#0f172a] flex flex-col max-md:items-center max-sm:items-start">
                    <span class="block lg:text-3xl sm:text-2xl text-2xl font-bold">+100</span>
                    <span class="text-zinc-500 max-lg:text-sm font-bold">محصول متنوع</span>
                </div>
            </div>

            <div class="hidden sm:block w-0.5 h-12 bg-zinc-200"></div>

            <!-- آمار ۳ -->

            <div class="flex max-md:flex-col max-sm:flex-row items-center gap-4 w-full md:w-auto justify-center md:justify-start">
                <div class="">
                    <svg class="sm:size-10 size-9 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="text-[#0f172a] flex flex-col max-md:items-center max-sm:items-start">
                    <span class="block lg:text-3xl sm:text-2xl text-2xl font-bold">+500</span>
                    <span class="text-zinc-500 max-lg:text-sm font-bold">مشتری راضی</span>
                </div>
            </div>

        </div>
    </section>

    <!-- بخش فوتر/Banner (CTA Section) -->
    <section class="w-11/12 hidden">
        <div class="bg-gradient-to-l from-[#e0f2fe] to-[#ccfbf1] rounded-3xl p-6 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8">

            <!-- متن و دکمه -->
            <div class="w-full md:w-1/2 text-center md:text-right z-10">
                <h2 class="lg:text-3xl xl:text-4xl sm:text-2xl text-xl font-bold text-[var(--vt-title)] mb-4">با ویکودین در کنار سلامت باشید</h2>
                <p class="text-zinc-500 font-bold leading-relaxed mb-8 text-base xl:text-lg max-lg:text-sm">
                    ما متعهد هستیم تا با ارائه محصولات باکیفیت و خدمات بهتر، سلامتی و آرامش را برای شما و خانواده‌تان فراهم کنیم.
                </p>
                <button class="bg-[var(--vt-primary)] hover:bg-emerald-600 text-white font-bold py-3 px-8 rounded-full transition-all duration-300 shadow-lg shadow-[#10b981]/30 flex items-center gap-2 mx-auto md:mx-0">
                    <span>همین حالا خرید کنید</span>
                    <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>

            <!-- تصاویر -->
            <div class="w-full md:w-1/2 flex justify-center items-center relative">
                <!-- <div class="absolute inset-0 bg-white/40 rounded-full blur-2xl transform scale-75"></div> -->
                <!-- تصاویر محصولات (جایگزین با عکس خودتان) -->
                <img src="{{asset('assets/img/aboutmy_product.webp') }}" alt="محصولات ویکودین" class="min-w-[66.666667%] sm:min-h-[15rem] min-h-40 max-w-full sm:max-h-[22.5rem] max-h-[12.5rem] drop-shadow-2xl">
            </div>
        </div>
    </section>

    <section class="w-11/12 bg-[#EAF8F9] rounded-xl p-5">

        <!-- بخش بالایی (هدر و تصویر) -->
        <div class="flex flex-col-reverse lg:flex-row items-center justify-between gap-12 mb-16 relative">

            <!-- برگ‌های تزئینی (بالا) -->
            <!-- <img src="https://api.iconify.design/flat-color-icons:leaf.svg?color=%2310b981" alt="leaf" class="absolute top-0 left-1/4 w-8 h-8 opacity-60 rotate-45 hidden lg:block leaf-anim"> -->
            <!-- <img src="https://api.iconify.design/flat-color-icons:leaf.svg?color=%2310b981" alt="leaf" class="absolute bottom-10 right-10 w-10 h-10 opacity-50 -rotate-12 hidden lg:block leaf-anim" style="animation-delay: 1s;"> -->

            <!-- متن سمت راست -->
            <div class="w-full lg:w-5/12 text-center lg:text-right z-10 max-lg:order-2">
                <div class="w-full flex items-center gap-4 justify-center lg:justify-start mb-4">
                    <h1 class="lg:text-3xl xl:text-4xl sm:text-2xl text-xl font-extrabold text-[#0f172a]">خدمات ما</h1>
                    <!-- <div class="w-16 h-1.5 bg-[#10b981] rounded-full mt-2"></div> -->
                </div>
                <p class="lg:text-lg max-sm:text-sm text-[#64748b] leading-relaxed max-w-lg mx-auto lg:mx-0">
                    عرضه‌ی بهترین محصولات پزشکی با کیفیت تضمینی عرضه‌ی بهترین محصولات پزشکی و بهداشتی با کیفیت تضمینی
                </p>
            </div>

            <!-- تصویر سمت چپ -->
            <!-- <div class="w-full lg:w-1/2 flex justify-center relative"> -->
                <!-- دایره پس‌زمینه -->
                <!-- <div class="absolute inset-0 bg-[#ecfdf5] rounded-full w-64 h-64 lg:w-80 lg:h-80 mx-auto top-1/2 -translate-y-1/2 opacity-60"></div> -->

                <!-- تصویر تجهیزات (جایگزین با عکس خودتان) -->
                <!-- <img src="{{asset('assets/img/about_my_hero.webp')}}" alt="تجهیزات پزشکی" class="min-w-[66.666667%] sm:min-h-40 min-h-20 max-w-full sm:max-h-[17.5rem] max-h-30 drop-shadow-2xl"> -->
                <!-- گرید کارت‌های خدمات -->
                
        
            <!-- </div> -->
            <div class="lg:w-7/12 w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 max-lg:order-1">
    
                <!-- کارت ۱: قیمت مناسب -->
                <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                    <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                        
    
                        <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14v3h-3v3h-3v-3H8v-3H5v-3h3V8h3V5h3v3h3v3h3v3z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 20h18"></path>
                        </svg>
    
                    </div>
                    <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">تجهیزات پزشکی</h3>
                    <p class="xl:text-sm text-xs text-[#64748b]">انواع تجهیزات و دستگاه‌های پزشکی پیشرفته</p>
                </div>
    
                <!-- کارت ۲: تضمین اصالت کالا -->
    
                <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                    <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                      
                        <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
    
                    </div>
                    <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">وسایل بهداشتی</h3>
                    <p class="xl:text-sm text-xs text-[#64748b]">ماسک، دستکش و لوازم بهداشتی استاندارد</p>
                </div>
    
                <!-- کارت ۳: پشتیبانی حرفه‌ای -->
    
    
                <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                    <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                        <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v2m-3-2v2m6-2v2"></path>
                        </svg>
    
                    </div>
                    <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">دستگاه‌های پزشکی</h3>
                    <p class="xl:text-sm text-xs text-[#64748b]">تجهیزات تشخیصی و مراقبتی با کیفیت بالا</p>
                </div>
    
                <!-- کارت ۴: کیفیت تضمینی -->
    
                <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                    <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                        
    
                        <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path>
                        </svg>
    
                    </div>
                    <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full truncate">لوازم کمک‌های اولیه</h3>
                    <p class="xl:text-sm text-xs text-[#64748b]">تجهیزات ضروری برای مراقبت‌های اولیه</p>
                </div>
    
            </div>
        </div>


        <!-- بخش پایینی (دکمه مشاهده همه خدمات) -->
        <div class="w-full bg-[#9BF2C7] flex max-sm:flex-col items-center justify-between gap-4 relative overflow-hidden mt-5 p-3 rounded-full">

            <!-- المان تزئینی برگ سمت چپ -->
            <!-- <img src="https://api.iconify.design/flat-color-icons:leaf.svg?color=%2310b981" alt="leaf" class="absolute -bottom-2 -left-2 w-16 h-16 opacity-30 -rotate-45"> -->

            <!-- آیکون و متن سلامت -->
            
            <!-- دکمه مشاهده همه -->
            <a href="#" class="flex items-center sm:gap-2 hover:gap-3 gap-1 vt-t font-bold text-[#0f172a] hover:text-[#10b981] transition-colors duration-300 lg:text-lg max-sm:text-sm z-10 group text-zinc-600 font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
                <span>مشاهده همه خدمات</span>
            </a>
            <div class="flex items-center sm:gap-3 gap-1 z-10 text-[#10b981] max-sm:hidden">
                <span class="font-bold text-zinc-600 lg:text-lg max-sm:text-sm">سلامتی، حق شماست</span>
                <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                </svg>
            </div>
        </div>

    </section>



    </div>

    <!-- Why -->
    {{-- <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="text-center mb-10">
                <h2 class="line-title text-2xl sm:text-3xl font-bold text-brand">چرا کتاب‌یار؟</h2>
                <p class="mt-5 text-sm sm:text-base text-slate-500">ما فقط کتاب نمی‌فروشیم؛ یک تجربه بهتر برای انتخاب و خرید می‌سازیم.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">📚</div>
                    <h3 class="font-bold mt-5">تنوع بالا</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">از پرفروش‌ترین‌ها تا کتاب‌های تخصصی و جذاب.</p>
                </article>
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">🚚</div>
                    <h3 class="font-bold mt-5">ارسال سریع</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">سفارش شما در کوتاه‌ترین زمان به دستتان می‌رسد.</p>
                </article>
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">🛡️</div>
                    <h3 class="font-bold mt-5">اصالت کالا</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">تلاش می‌کنیم خریدی مطمئن و باکیفیت داشته باشید.</p>
                </article>
                <article class="rounded-2xl bg-[#f5faf4] p-7 text-center hover:-translate-y-1 transition shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#e0f1df] grid place-items-center text-2xl">💬</div>
                    <h3 class="font-bold mt-5">پشتیبانی واقعی</h3>
                    <p class="text-sm text-slate-500 leading-7 mt-3">برای انتخاب و خرید، همیشه کنار شما هستیم.</p>
                </article>
            </div>
        </div>
    </section> --}}

    <!-- Story -->
    {{-- <section id="story" class="pb-16 sm:pb-20">
        <div class="container-x">
            <div class="rounded-[28px] overflow-hidden bg-softGreen grid lg:grid-cols-2 shadow-soft">
                <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-center">
                    <span class="text-brand font-bold">داستان ما</span>
                    <h2 class="text-2xl sm:text-3xl font-bold mt-3">از یک علاقه کوچک تا یک دنیای بزرگ</h2>
                    <p class="mt-5 leading-8 text-sm sm:text-base text-slate-600">
                        کتاب‌یار با یک هدف ساده شروع شد؛ اینکه پیدا کردن کتاب مورد علاقه،
                        به اندازه خواندن آن لذت‌بخش باشد. امروز با همین نگاه، سعی می‌کنیم
                        انتخاب‌های متنوع، اطلاعات کاربردی و خریدی آسان را کنار هم قرار دهیم.
                    </p>
                    <a href="#contact" class="mt-7 self-start rounded-xl bg-brand text-white px-6 py-3 font-bold hover:bg-brandDark transition">
                        با ما آشنا شوید ←
                    </a>
                </div>
                <div class="min-h-[300px] lg:min-h-[440px]">
                    <img
                            src="{{asset('img/about-page-reference.webp')}}"
                            alt="کتاب باز"
                            class="w-full h-full object-cover"
                    />
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Values -->
    {{-- <section id="values" class="py-16 sm:py-20 bg-white">
        <div class="container-x">
            <div class="text-center mb-12">
                <h2 class="line-title text-2xl sm:text-3xl font-bold text-brand">ارزش‌های ما</h2>
                <p class="mt-5 text-slate-500">چیزهایی که در مسیرمان به آن‌ها پایبندیم.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">🌱</div>
                    <h3 class="font-bold mt-4">رشد</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">به سوی آینده‌ای بهتر با کتاب.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">🤝</div>
                    <h3 class="font-bold mt-4">همراهی</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">در تمام مراحل کنار شما هستیم.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">💡</div>
                    <h3 class="font-bold mt-4">یادگیری</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">همیشه در حال یادگیری و بهتر شدنیم.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-softGreen grid place-items-center text-2xl">♡</div>
                    <h3 class="font-bold mt-4">اعتماد</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-7">اعتماد شما بزرگ‌ترین سرمایه ماست.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="pb-16 sm:pb-20">
        <div class="container-x">
            <div class="rounded-3xl bg-[#f8f3e9] p-7 sm:p-10 grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div><strong class="block text-2xl sm:text-3xl text-brand">+۵۰,۰۰۰</strong><span class="text-sm text-slate-500 mt-2 block">عنوان کتاب</span></div>
                <div><strong class="block text-2xl sm:text-3xl text-brand">+۱۰,۰۰۰</strong><span class="text-sm text-slate-500 mt-2 block">مشتری راضی</span></div>
                <div><strong class="block text-2xl sm:text-3xl text-brand">۹۸٪</strong><span class="text-sm text-slate-500 mt-2 block">ارسال موفق</span></div>
                <div><strong class="block text-2xl sm:text-3xl text-brand">۴.۸</strong><span class="text-sm text-slate-500 mt-2 block">رضایت مشتریان</span></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section id="contact" class="pb-16 sm:pb-20">
        <div class="container-x">
            <div class="rounded-[28px] bg-gradient-to-l from-[#eaf5e9] to-[#f8f2e7] p-8 sm:p-12 text-center">
                <div class="text-4xl">📖</div>
                <h2 class="mt-4 text-2xl sm:text-3xl font-bold">کتاب بعدی‌تان را پیدا کنید</h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600">یک کتاب خوب شاید شروع یک مسیر تازه باشد.</p>
                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <a href="#" class="px-7 py-3 rounded-xl bg-brand text-white font-bold hover:bg-brandDark transition">مشاهده کتاب‌ها</a>
                    <a href="mailto:info@ketabyar.ir" class="px-7 py-3 rounded-xl bg-white border border-slate-200 font-bold hover:border-brand transition">ارتباط با ما</a>
                </div>
            </div>
        </div>
    </section> --}}

<script>
    (function () {
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        }
    })();
</script>

@endsection
