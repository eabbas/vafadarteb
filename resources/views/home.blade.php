@extends('app.document')

@section('title', 'فروشگاه باسکول درختی')

@section('content')

    @if(count($main_stories) > 0)
        <div class="w-11/12 mx-auto mt-4 max-lg:mt-20 bg-[#023350] rounded-3xl">
            <div class="flex gap-5 max-lg:gap-3 items-center overflow-x-auto p-4 [&::-webkit-scrollbar]:h-1">
                @foreach($main_stories as $store)
                    <section class="project-stories shrink-0">
                        <div class="story-card flex flex-col items-center justify-center" onclick="openStory({{ $store->id }})">
                            <div class="story-ring">
                                <img src="{{ asset('/storage/main_story/' . $store->img) }}" alt="پروژه باسکول">
                            </div>
                            <span>{{ $store->title }}</span>
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        @php $store = $main_stories->first(); @endphp
        <!-- Story Viewer -->
            <div class="story-modal" id="storyModal">
                
                <div class="story-container">

                    <div class="story-progress" id="storyProgress"></div>

                <div class="story-header">
                    <div class="story-user">
                        <img src="{{ asset('/storage/store/' . $store->img) }}" alt="لوگو">
                        <div>
                            <strong id="storyTitle">پروژه باسکول درختی</strong>
                            <small id="storyTime">{{$store->summry}}</small>
                        </div>
                    </div>

                    <button class="story-close" onclick="closeStory()">×</button>
                </div>

                <div class="story-content">
                    <div class="story-background" id="storyBackground"></div>

                    <img id="storyImage" src="" alt="تصویر پروژه">
                        <video
                            id="storyVideo"
                            playsinline
                            preload="auto"
                            style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:1;">
                        </video>
                    <div class="story-caption">
                        <h3 id="storyCaption"></h3>
                        <p id="storyDescription"></p>
                    </div>
                    
                    <button class="story-prev" onclick="prevStory({{$store->id}})"></button>
                    <button class="story-next" onclick="nextStory({{$store->id}})"></button>
                </div>
                
            </div>
        </div>
    @endif

    <script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
    <link rel="stylesheet" href="{{ asset('css/storyStyles.css') }}">

    @session('clearStorage')
        <script>
            localStorage.clear();
        </script>
    @endsession

    <div id="messageBox"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">
        {{-- <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div> --}}

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800 text-center" id="messageTitle"></p>
        </div>

        <button type="button"
            onclick="this.closest('#messageBox').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="contactMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('contactMessage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                {{ session('contactMessage') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#contactMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="setOrderMessage"
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-sm transition-all duration-300
        @if (!session('clearStorage')) invisible opacity-0 -translate-y-4 @endif">
        <div class="relative w-11/12 sm:w-8/12 lg:w-1/3 p-6 rounded-2xl bg-white shadow-2xl text-center">
            <button type="button" aria-label="بستن"
                onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
                class="absolute top-4 left-4 p-2 rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 cursor-pointer">✕</button>
            <div class="mx-auto mt-4 mb-5 w-20 h-20 rounded-full bg-green-50 ring-8 ring-[#00ff66]/50 flex items-center justify-center text-4xl text-[#00ff66]">✓</div>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">سفارش با موفقیت ثبت شد</h3>
            <p class="text-sm sm:text-base leading-7 text-gray-500 mb-6">سفارش شما با موفقیت در سیستم ثبت گردید.</p>
            <button type="button"
                onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
                class="w-full py-3 rounded-xl bg-[#00ff66] hover:bg-green-700 text-white font-semibold transition cursor-pointer">متوجه شدم</button>
        </div>
    </div>

    <div id="passwordUpdate"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                عملیات موفقیت‌آمیز بود
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#passwordUpdate').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <style>
        .fp{--buttom:#037C77;--primary_color:#0a9a73;--discription:#6b7280;--title:#023350;color:#023350}
        .transition_normal{transition:all .3s ease}
    </style>

    <main class="fp w-full overflow-x-clip flex flex-col gap-15">

    {{-- HERO --}}
    <div class="w-full md:h-dvh relative flex justify-center items-end bg-gradient-to-bl from-[#E0F2FE] via-white to-[#FEEDDA]">
        @if(file_exists(public_path('assets/img/header/bg_defalt_hero.webp')))
                <img src="{{ asset('assets/img/header/bg_defalt_hero.webp') }}" alt="" class="absolute w-full h-full top-0 left-0 object-cover z-1">
            @endif
        <div class="relative z-2 w-11/12 h-85/100 flex max-sm:flex-col max-md:gap-8 md:justify-center justify-start items-center max-md:mt-23">
            <div class="md:w-7/12 w-full md:h-full flex items-center justify-center">
                <img class="max-w-full max-h-[75dvh] max-md:max-h-80 object-contain" src="{{ asset('img/scale.png') }}" alt="ترازوی درختی">
            </div>
            <div class="md:w-5/12 w-full h-full flex flex-col justify-center items-center text-center gap-3 sm:pt-30">
                <h1 class="xl:text-[46px] lg:text-4xl md:text-3xl text-2xl font-bold flex flex-col gap-2 text-(--title)">
                    <span>دقت در وزن کشی</span>
                    <span>سرمایه شماست</span>
                </h1>
                <p class="xl:text-lg max-lg:text-sm text-(--discription) font-bold leading-8">
                    فروش انواع ترازوهای دیجیتال و مکانیکی؛<br>
                    تامین و فروش ترازوهای فروشگاهی، پزشکی و آزمایشگاهی با بهترین کیفیت و قیمت مناسب
                </p>
                <a href="{{ route('product.index') }}" class="px-6 py-3 bg-[#0a9a73] mt-6 rounded-2xl text-white flex gap-3 items-center hover:shadow-md font-bold transition-all duration-300">
                    <span>مشاهده محصولات</span>
                    <svg class="w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"/></svg>
                </a>
                <div class="flex gap-2 items-center w-full justify-between mt-5">
                    <div class="flex max-lg:flex-col justify-center items-center xl:gap-2 gap-1">
                        <span class="font-bold xl:text-sm text-xs text-(--buttom) max-lg:order-2">پشتیبانی 24 ساعته</span>
                        <div class="max-lg:order-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" class=" xl:size-8 size-6 fill-(--primary_color)">

                                <g>
                                    <!-- <circle class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" cx="40" cy="40" r="39.5"></circle> -->
                                    <g>
                                        <path class="fill-none stroke-(--primary_color) stroke-5" style="stroke-linecap: round;" d="M20.3,39.3v-6.6c0-11.6,8.3-18.2,19.9-18.2s19.9,6.6,19.9,18.2v6.6"></path>
                                        <path class="fill-none stroke-(--primary_color) stroke-5" style="stroke-linecap: round;" d="M20.3,36h0c2.7,0,5,2.2,5,5v9.9c0,2.7-2.2,5-5,5h0c-2.7,0-5-2.2-5-5v-9.9c0-2.7,2.2-5,5-5Z"></path>
                                        <path class="fill-none stroke-(--primary_color) stroke-5" style="stroke-linecap: round;" d="M60,36h0c2.7,0,5,2.2,5,5v9.9c0,2.7-2.2,5-5,5h0c-2.7,0-5-2.2-5-5v-9.9c0-2.7,2.2-5,5-5Z"></path>
                                        <path class="fill-none stroke-(--primary_color) stroke-5" style="stroke-linecap: round;" d="M60,55.9c0,6.6-5,9.9-13.3,9.9"></path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                    </div>
                    <div class="flex max-lg:flex-col justify-center items-center xl:gap-2 gap-1">
                        <span class="font-bold xl:text-sm text-xs text-(--buttom) max-lg:order-2">تحویل سریع</span>
                        <div class="max-lg:order-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="xl:size-8 size-6 fill-(--primary_color)">
                                <path d="M352 48H128c-8.8 0-16 7.2-16 16V96H240c8.8 0 16 7.2 16 16s-7.2 16-16 16H16c-8.8 0-16-7.2-16-16s7.2-16 16-16H64V64C64 28.7 92.7 0 128 0H352c35.3 0 64 28.7 64 64V96h42.7c14.9 0 29.1 5.9 39.6 16.4l93.3 93.3c10.5 10.5 16.4 24.7 16.4 39.6V368h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H576c0 53-43 96-96 96s-96-43-96-96h-8H352 320 256c0 53-43 96-96 96s-96-43-96-96V368 288h48v44.8c14.1-8.2 30.5-12.8 48-12.8c35.5 0 66.6 19.3 83.2 48H320h32c8.8 0 16-7.2 16-16V64c0-8.8-7.2-16-16-16zM557.7 239.6l-93.3-93.3c-1.5-1.5-3.5-2.3-5.7-2.3H416v96H558l-.2-.2-.2-.2zM208 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm272 48a48 48 0 1 0 0-96 48 48 0 1 0 0 96zM48 160H272c8.8 0 16 7.2 16 16s-7.2 16-16 16H48c-8.8 0-16-7.2-16-16s7.2-16 16-16zM16 224H240c8.8 0 16 7.2 16 16s-7.2 16-16 16H16c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex max-lg:flex-col justify-center items-center xl:gap-2 gap-1">
                        <span class="font-bold xl:text-sm text-xs text-(--buttom) max-lg:order-2">ضمانت اصالت کالا</span>
                        <div class="max-lg:order-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="xl:size-8 size-6 fill-(--primary_color)">
                                <path d="M73 127L256 49.4 439 127c5.9 2.5 9.1 7.8 9 12.8c-.4 91.4-38.4 249.3-186.3 320.1c-3.6 1.7-7.8 1.7-11.3 0C102.4 389 64.5 231.2 64 139.7c0-5 3.1-10.2 9-12.8zM457.7 82.8L269.4 2.9C265.2 1 260.7 0 256 0s-9.2 1-13.4 2.9L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.8 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CATEGORY GRID --}}
    <section class="r-apps w-11/12 mx-auto xl:h-105 lg:h-85 sm:h-100 h-200 grid gap-3 sm:grid-cols-6 grid-cols-1 lg:grid-rows-2 sm:grid-rows-3 grid-rows-5">
        <div class="w-full h-full min-h-0 lg:col-span-2 sm:col-span-3 rounded-xl bg-[#D2ECFF] flex justify-between items-center p-2 relative">
            @if(file_exists(public_path('assets/img/baner/category_trent2.webp')))
                <img src="{{ asset('assets/img/baner/category_trent2.webp') }}" alt="" class="w-full h-full absolute top-0 right-0 z-1 opacity-50">
            @endif
            <div class="w-full h-full min-h-0 flex justify-between items-center relative z-2">
                <div class="w-1/2 h-full min-h-0 flex justify-center items-center">
                    <img src="{{ asset('img/2.png') }}" alt="سوپرمارکت ها" loading="lazy" class="w-full h-full min-h-0 object-cover rounded-lg">
                </div>
                <div class="w-1/2 h-full flex flex-col gap-2 justify-center items-center text-center">
                    <h3 class="xl:text-2xl text-xl font-bold text-(--title)">سوپرمارکت ها</h3>
                    <a href="{{ route('category.relatedProducts', 2) }}" class="xl:text-sm text-xs text-(--discription)">مشاهده بیشتر</a>
                </div>
            </div>
        </div>
<div class="w-full h-full min-h-0 lg:col-span-2 sm:col-span-3 rounded-xl bg-[#D2ECFF] flex justify-between items-center p-2 relative">
            @if(file_exists(public_path('assets/img/baner/category_trent2.webp')))
                <img src="{{ asset('assets/img/baner/category_trent2.webp') }}" alt="" class="w-full h-full absolute top-0 right-0 z-1 opacity-50">
            @endif
            <div class="w-full h-full min-h-0 flex justify-between items-center relative z-2">
                <div class="w-1/2 h-full min-h-0 flex justify-center items-center">
                    <img src="{{ asset('img/6.jpg') }}" alt="کارخانه های تولیدی" loading="lazy" class="w-full h-full min-h-0 object-cover rounded-lg">
                </div>
                <div class="w-1/2 h-full flex flex-col gap-2 justify-center items-center text-center">
                    <h3 class="xl:text-2xl text-xl font-bold text-(--title)">کارخانه های تولیدی</h3>
                    <a href="{{ route('category.relatedProducts', 3) }}" class="xl:text-sm text-xs text-(--discription)">مشاهده بیشتر</a>
                </div>
            </div>
        </div>
<div class="w-full h-full min-h-0 lg:col-span-2 sm:col-span-6 sm:row-span-1 flex justify-center items-center">
<div class="w-full h-full min-h-0 sm:w-4/6 lg:w-full rounded-xl bg-[#D2ECFF] flex justify-between items-center p-2 relative">
            @if(file_exists(public_path('assets/img/baner/category_trent2.webp')))
                <img src="{{ asset('assets/img/baner/category_trent2.webp') }}" alt="" class="w-full h-full absolute top-0 right-0 z-1 opacity-50">
            @endif
            <div class="w-full h-full min-h-0 flex justify-between items-center relative z-2">
                <div class="w-1/2 h-full min-h-0 flex justify-center items-center">
                    <img src="{{ asset('img/5.png') }}" alt="صنایع غذایی و رستوران ها" loading="lazy" class="w-full h-full min-h-0 object-cover rounded-lg">
                </div>
                <div class="w-1/2 h-full flex flex-col gap-2 justify-center items-center text-center">
                    <h3 class="xl:text-2xl text-xl font-bold text-(--title)">صنایع غذایی و رستوران ها</h3>
                    <a href="{{ route('category.relatedProducts', 4) }}" class="xl:text-sm text-xs text-(--discription)">مشاهده بیشتر</a>
                </div>
            </div>
        </div>
</div>
<div class="w-full h-full min-h-0 sm:col-span-3 sm:row-span-1 rounded-xl bg-[#FFE1E2] flex justify-between items-center p-2 relative">
            @if(file_exists(public_path('assets/img/baner/category_trend.webp')))
                <img src="{{ asset('assets/img/baner/category_trend.webp') }}" alt="" class="w-full h-full absolute top-0 right-0 z-1 opacity-10">
            @endif
            <div class="w-full h-full min-h-0 flex justify-between items-center relative z-2">
                <div class="w-1/2 h-full min-h-0 flex justify-center items-center">
                    <img src="{{ asset('img/1.png') }}" alt="انبارها و مراکز توزیع" loading="lazy" class="w-full h-full min-h-0 object-cover rounded-lg">
                </div>
                <div class="w-1/2 h-full flex flex-col gap-2 justify-center items-center text-center">
                    <h3 class="xl:text-2xl text-xl font-bold text-(--title)">انبارها و مراکز توزیع</h3>
                    <a href="{{ route('category.relatedProducts', 5) }}" class="xl:text-sm text-xs text-(--discription)">مشاهده بیشتر</a>
                </div>
            </div>
        </div>
<div class="w-full h-full min-h-0 sm:col-span-3 sm:row-span-1 rounded-xl bg-[#FFE1E2] flex justify-between items-center p-2 relative">
            @if(file_exists(public_path('assets/img/baner/category_trend.webp')))
                <img src="{{ asset('assets/img/baner/category_trend.webp') }}" alt="" class="w-full h-full absolute top-0 right-0 z-1 opacity-10">
            @endif
            <div class="w-full h-full min-h-0 flex justify-between items-center relative z-2">
                <div class="w-1/2 h-full min-h-0 flex justify-center items-center">
                    <img src="{{ asset('img/3.png') }}" alt="کشاورزی و دامداری" loading="lazy" class="w-full h-full min-h-0 object-cover rounded-lg">
                </div>
                <div class="w-1/2 h-full flex flex-col gap-2 justify-center items-center text-center">
                    <h3 class="xl:text-2xl text-xl font-bold text-(--title)">کشاورزی و دامداری</h3>
                    <a href="{{ route('category.relatedProducts', 6) }}" class="xl:text-sm text-xs text-(--discription)">مشاهده بیشتر</a>
                </div>
            </div>
        </div>
    </section>

    {{-- TRENDS --}}
    <section class="w-11/12 mx-auto flex flex-col gap-5 items-center">
        <h2 class="font-bold text-[6vw] sm:text-[5vw] md:text-[4vw] lg:text-[3vw]">محصولات ترند</h2>
        <div class="w-full lg:grid lg:grid-cols-3 gap-4 flex sm:flex-wrap max-sm:flex-col justify-center">
            <div class="lg:w-full xl:h-65 lg:h-55 sm:w-[46%] w-full h-48 bg-[#FFE1E2] flex justify-between items-center p-2 rounded-xl">
                <div class="w-1/2 h-full flex justify-center items-center">
                    <img src="{{ asset('img/8.jpg') }}" alt="لجستیک" loading="lazy" class="w-full h-full object-cover rounded-lg">
                </div>
                <div class="w-1/2 flex flex-col gap-2 justify-center items-center">
                    <p class="py-1 px-5 bg-green-400 rounded-2xl max-lg:text-sm">لجستیک</p>
                    <h3 class="text-center font-bold text-[1.2rem] sm:text-[1.9vw] lg:text-[1.8vw]">حمل و نقل<br>و لجستیک</h3>
                    <a href="{{ route('category.relatedProducts', 7) }}" class="px-3 py-1.5 bg-white rounded-xl"><span class="max-lg:text-sm font-bold text-slate-600">مشاهده</span></a>
                </div>
            </div>
            <div class="lg:w-full xl:h-65 lg:h-55 sm:w-[46%] w-full h-48 bg-[#D2ECFF] flex justify-between items-center p-2 rounded-xl">
                <div class="w-1/2 h-full flex justify-center items-center">
                    <img src="{{ asset('img/2.png') }}" alt="فروشگاه" loading="lazy" class="w-full h-full object-cover rounded-lg">
                </div>
                <div class="w-1/2 flex flex-col gap-2 justify-center items-center">
                    <p class="py-1 px-5 bg-green-400 rounded-2xl max-lg:text-sm">فروشگاه</p>
                    <h3 class="text-center font-bold text-[1.2rem] sm:text-[1.9vw] lg:text-[1.8vw]">همه<br>محصولات</h3>
                    <a href="{{ route('product.index') }}" class="px-3 py-1.5 bg-white rounded-xl"><span class="max-lg:text-sm font-bold text-slate-600">مشاهده</span></a>
                </div>
            </div>
            <div class="lg:w-full xl:h-65 lg:h-55 sm:w-[46%] w-full h-48 bg-[#FEEDDA] flex justify-between items-center p-2 rounded-xl">
                <div class="w-1/2 h-full flex justify-center items-center">
                    <img src="{{ asset('img/6.jpg') }}" alt="کاربردها" loading="lazy" class="w-full h-full object-cover rounded-lg">
                </div>
                <div class="w-1/2 flex flex-col gap-2 justify-center items-center">
                    <p class="py-1 px-5 bg-green-400 rounded-2xl max-lg:text-sm">کاربردها</p>
                    <h3 class="text-center font-bold text-[1.2rem] sm:text-[1.9vw] lg:text-[1.8vw]">مناسب برای<br>همه صنایع</h3>
                    <a href="{{ route('category.index') }}" class="px-3 py-1.5 bg-white rounded-xl"><span class="max-lg:text-sm font-bold text-slate-600">مشاهده</span></a>
                </div>
            </div>
        </div>
    </section>

    {{-- PRODUCTS --}}
    @if(count($newProducts) > 0)
    <section id="products" class="w-11/12 mx-auto flex flex-col gap-2 items-center">
        <h3 class="font-bold text-[6vw] sm:text-[5vw] md:text-[4vw] lg:text-[3vw]">محصولات پر فروش</h3>
        <a href="{{ route('product.index') }}" class="self-end flex gap-2 items-center text-(--buttom) hover:text-[#fd6a6a] transition_normal">
            <span>مشاهده همه محصولات</span>
            <svg class="w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"/></svg>
        </a>
        <div class="max-w-full w-full flex gap-3 lg:gap-4.5 overflow-x-auto mt-4 items-stretch p-4">
@foreach ($newProducts as $product)
    @php
        $defaultValueIds = $product->default_value_ids ?? [];

        $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

        // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
        $displayPrimaryPrice = $product->primary_price;
        $displaySpecialPrice = $product->secondary_price;
        $displayThirdPrice = $product->third_price;
        $displayCount = $product->count;

        // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
        $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
        $defaultLeaf = null;
        $defaultSelectedFeatures = [];

        // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
        // cart.js این آرایه را از data-selected-features می‌خواند.
        if (!empty($featureTree) && $defaultFeatureValueId) {
            $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                foreach ($features as $feature) {
                    foreach (($feature['values'] ?? []) as $value) {
                        $currentPath = $selectedPath;
                        $currentPath[] = [
                            'feature' => $feature['name'] ?? $feature['title'] ?? '',
                            'value' => $value['name'] ?? $value['title'] ?? '',
                            'id' => $value['id'] ?? null,
                        ];

                        $children = $value['children'] ?? [];

                        if (empty($children)) {
                            if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                return [
                                    'leaf' => $value,
                                    'path' => $currentPath,
                                ];
                            }
                        } else {
                            $found = $findLeafWithPath($children, $currentPath);
                            if ($found) return $found;
                        }
                    }
                }

                return null;
            };

            $defaultResult = $findLeafWithPath($featureTree);
            if ($defaultResult) {
                $defaultLeaf = $defaultResult['leaf'];
                $defaultSelectedFeatures = $defaultResult['path'];
            }
        }

        if ($defaultLeaf) {
            $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
            $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
            $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
            $displayCount = $defaultLeaf['count'] ?? 0;
        }

        // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
        $needsSelection = !empty($featureTree) && !$defaultLeaf;

        // قیمت نهایی قابل پرداخت
        $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
        $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
        $displayFinalPrice = $hasThirdPrice
            ? (float) $displayThirdPrice
            : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
        $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
        // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
        $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;

        // ویژه بودن محصول
        $isFeatured = !empty($product->featured) && (int) $product->featured === 1;

        // اولویت: قیمت ویژه > محصول ویژه
        $hasSpecialPrice = $hasThirdPrice && $hasDiscountedPrice;
        $ribbonText = $hasSpecialPrice
            ? 'قیمت ویژه'
            : ($isFeatured ? 'محصول ویژه' : null);

        // رنگ نوار بر اساس نوع
        $ribbonGradient = $hasSpecialPrice
            ? 'from-[#991B1B] via-[#7F1D1D] to-[#991B1B]'   // قرمز یاقوتی
            : 'from-[#6D28D9] via-[#5B21B6] to-[#6D28D9]';  // بنفش
        $ribbonRing = $hasSpecialPrice
            ? 'ring-[#FDE68A]/50'
            : 'ring-[#E9D5FF]/50';
    @endphp

    <div class="products group relative flex flex-col shrink-0 xl:w-63 lg:w-58 sm:w-52 w-48 min-h-83 sm:min-h-90 lg:min-h-100 xl:min-h-108 rounded-xl bg-white p-0.5 shadow-[0_0_10px_3px] shadow-gray-200"
        data-product-id="{{ $product->id }}">

        <div class="relative">
            <a href="{{ route('product.show', $product->id) }}" class="block overflow-hidden rounded-xl bg-[#E0F2FE]">
                <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}" loading="lazy"
                    class="w-full h-48 sm:h-52 lg:h-58 xl:h-63 object-cover select-none group-hover:scale-105 transition duration-500">
            </a>

            @php
                $isFavorite = in_array(
                    (int) $product->id,
                    array_map('intval', $favoriteProductIds ?? []),
                    true
                );
            @endphp

            <button type="button"
                class="favorite-btn absolute top-3 right-3 z-10 flex size-8 items-center justify-center rounded-full bg-white shadow-[0_0_12px_2px] shadow-zinc-200 cursor-pointer disabled:cursor-wait disabled:opacity-60"
                data-product-id="{{ $product->id }}"
                data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                data-favorited="{{ $isFavorite ? '1' : '0' }}"
                aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
                <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                    viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                </svg>
            </button>

            @if ($hasDiscountedPrice && !$isFreeByThirdPrice)
                <div class="pointer-events-none absolute top-3 left-3 flex gap-1 rounded-full bg-[#01AF6A] px-3 py-1 text-xs font-bold text-white">
                    <span>{{ number_format((($displayPrimaryPrice - $displayFinalPrice) / $displayPrimaryPrice) * 100) }}٪</span>
                    <span>تخفیف</span>
                </div>
            @endif

            @if ($ribbonText)
                <span class="pointer-events-none absolute bottom-2 right-2 rounded-full bg-gradient-to-l {{ $ribbonGradient }} px-3 py-1 text-[10px] font-black text-[#FDE68A]">{{ $ribbonText }}</span>
            @endif
        </div>

        <div class="flex flex-1 flex-col gap-2 p-3">
            <a href="{{ route('product.show', $product->id) }}" class="flex flex-col gap-1">
                <h4 class="xl:text-lg lg:text-base text-sm font-bold truncate">{{ $product->title }}</h4>
                <p class="xl:text-[13px] text-[11px] text-zinc-400 font-bold truncate">{{ $product->summary }}</p>
            </a>

            <div class="min-h-12 flex flex-col justify-end">
                @if ($isFreeByThirdPrice)
                    @if ($hasDiscountedPrice)
                        <del class="text-xs text-(--discription)">{{ number_format($displayPrimaryPrice) }} تومان</del>
                    @endif
                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                @elseif (!$needsPriceInquiry)
                    @if ($hasDiscountedPrice)
                        <del class="text-xs text-(--discription)">{{ number_format($displayPrimaryPrice) }} تومان</del>
                    @endif
                    <span class="font-bold xl:text-lg text-sm">{{ number_format($displayFinalPrice) }} تومان</span>
                @endif
            </div>

            {{-- Add To Cart --}}
        <div class="addToCartBtns relative z-10 mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
            data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
            data-feature-value-id="{{ $defaultFeatureValueId }}"
            data-selected-features='@json($defaultSelectedFeatures)'
            data-original-price="{{ $displayPrimaryPrice }}"
            data-special-price="{{ $displaySpecialPrice }}"
            data-third-price="{{ $displayThirdPrice }}">

            @if ($needsSelection)
                {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                <a href="{{ route('product.show', $product->id) }}"
                    class="flex w-full h-full items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-600">
                    انتخاب ویژگی
                </a>
            @elseif ($needsPriceInquiry)
                <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                    class="flex w-full h-full items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-600">
                    استعلام قیمت
                </a>
            @elseif ((int) $displayCount < 1)
                <button type="button" disabled
                    class="flex w-full h-full items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-400 cursor-not-allowed">
                    ناموجود
                </button>
            @else
                <button type="button" onclick="addToCart(this)"
                    class="w-full h-full flex items-center justify-center gap-2 bg-[#037C77] text-white text-xs rounded-full transition hover:brightness-110 cursor-pointer">

                    <span class="font-bold">افزودن به سبد خرید</span>

                </button>
            @endif

        </div>
        </div>
    </div>
@endforeach
        </div>
    </section>
    @endif

    {{-- SERVICES --}}
    <section class="w-11/12 mx-auto flex flex-col gap-5 justify-start items-center">
        <div class="w-full mx-auto bg-[#023350] py-7 px-3 xl:gap-4 gap-3 sm:gap-y-6 grid lg:grid-cols-4 sm:grid-cols-2 grid-cols-1 rounded-3xl">
            <div class="w-full flex max-xl:flex-col max-lg:flex-row max-sm:flex-col justify-center items-center xl:gap-4 gap-3">
                <div class="xl:min-w-21 min-w-17 xl:min-h-21 min-h-17 xl:max-w-21 max-w-17 xl:max-h-21 max-h-17 rounded-full h-full bg-[#EDE0D7] flex justify-center items-center p-1 overflow-hidden">
                    @if(!empty($setting['serviceImage1']))
                        <img src="{{ asset('storage/' . $setting['serviceImage1']) }}" alt="" class="min-w-8/12 min-h-8/12 max-w-10/12 max-h-10/12">
                    @else
                        <svg class="size-9 fill-[#037C77]" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#037C77">
                                
                                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                
                                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z" fill="#037C77"/> </g>
                                
                            </svg>
                    @endif
                </div>
                <div class="xl:w-8/12 lg:w-11/12 w-11/12 text-white flex flex-col gap-3 max-xl:items-center max-lg:items-start max-sm:items-center">
                    <h4 class="max-xl:text-sm max-sm:text-base font-bold">{{ !empty($setting['serviceTitle1']) ? $setting['serviceTitle1'] : 'پشتیبانی واقعی' }}</h4>
                    <p class="xl:text-sm sm:text-xs text-sm text-[#efefef]">{{ !empty($setting['serviceSubTitle1']) ? $setting['serviceSubTitle1'] : 'پاسخگویی سریع و مشاوره تخصصی' }}</p>
                </div>
            </div>
            <div class="w-full flex max-xl:flex-col max-lg:flex-row max-sm:flex-col justify-center items-center xl:gap-4 gap-3">
                <div class="xl:min-w-21 min-w-17 xl:min-h-21 min-h-17 xl:max-w-21 max-w-17 xl:max-h-21 max-h-17 rounded-full h-full bg-[#EDE0D7] flex justify-center items-center p-1 overflow-hidden">
                    @if(!empty($setting['serviceImage2']))
                        <img src="{{ asset('storage/' . $setting['serviceImage2']) }}" alt="" class="min-w-8/12 min-h-8/12 max-w-10/12 max-h-10/12">
                    @else
                        <svg class="size-9 fill-[#037C77]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M243.5 37.3c8-3.4 17-3.4 25 0l176.7 75c11.3 4.8 18.9 15.5 18.8 27.6c-.5 94-39.4 259.8-195.5 334.5c-7.9 3.8-17.2 3.8-25.1 0C87.3 399.6 48.5 233.8 48 139.8c-.1-12.1 7.5-22.8 18.8-27.6l176.7-75zM281 7.8c-16-6.8-34-6.8-50 0L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.7 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2L281 7.8zm82.3 195.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L224 297.4l-52.7-52.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l64 64c6.2 6.2 16.4 6.2 22.6 0l128-128z"/></svg>
                    @endif
                </div>
                <div class="xl:w-8/12 lg:w-11/12 w-11/12 text-white flex flex-col gap-3 max-xl:items-center max-lg:items-start max-sm:items-center">
                    <h4 class="max-xl:text-sm max-sm:text-base font-bold">{{ !empty($setting['serviceTitle2']) ? $setting['serviceTitle2'] : 'گارانتی معتبر' }}</h4>
                    <p class="xl:text-sm sm:text-xs text-sm text-[#efefef]">{{ !empty($setting['serviceSubTitle2']) ? $setting['serviceSubTitle2'] : 'همراه با ضمانت نامه اصالت و خدمات پس از فروش' }}</p>
                </div>
            </div>
            <div class="w-full flex max-xl:flex-col max-lg:flex-row max-sm:flex-col justify-center items-center xl:gap-4 gap-3">
                <div class="xl:min-w-21 min-w-17 xl:min-h-21 min-h-17 xl:max-w-21 max-w-17 xl:max-h-21 max-h-17 rounded-full h-full bg-[#EDE0D7] flex justify-center items-center p-1 overflow-hidden">
                    @if(!empty($setting['serviceImage3']))
                        <img src="{{ asset('storage/' . $setting['serviceImage3']) }}" alt="" class="min-w-8/12 min-h-8/12 max-w-10/12 max-h-10/12">
                    @else
                        <svg class="size-9 fill-[#037C77]" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <title>award</title>
                                    <path d="M28.641 26.578l-3.799-6.364c1.805-2.055 2.907-4.767 2.907-7.736 0-6.489-5.26-11.749-11.749-11.749s-11.749 5.26-11.749 11.749c0 2.943 1.082 5.633 2.87 7.695l-0.012-0.015-3.832 6.422c-0.111 0.183-0.176 0.404-0.176 0.64 0 0.691 0.56 1.251 1.251 1.251 0.071 0 0.14-0.006 0.207-0.017l-0.007 0.001 2.602-0.426 0.947 2.426c0.175 0.44 0.581 0.753 1.065 0.791l0.004 0c0.032 0.002 0.063 0.004 0.095 0.004 0.46-0 0.863-0.249 1.080-0.619l0.003-0.006 3.775-6.54c0.562 0.1 1.212 0.16 1.875 0.165l0.004 0c0.64-0.005 1.263-0.060 1.87-0.162l-0.069 0.010 3.769 6.526c0.22 0.376 0.622 0.625 1.082 0.625h0c0.031 0 0.063-0.002 0.094-0.004 0.488-0.037 0.896-0.35 1.067-0.783l0.003-0.008 0.947-2.426 2.602 0.426c0.060 0.010 0.129 0.016 0.2 0.016 0.691 0 1.251-0.56 1.251-1.251 0-0.236-0.065-0.457-0.179-0.645l0.003 0.006zM9.48 27.123l-0.369-0.945c-0.193-0.469-0.647-0.793-1.177-0.793-0.067 0-0.132 0.005-0.196 0.015l0.007-0.001-0.947 0.156 2.181-3.655c0.765 0.581 1.638 1.084 2.572 1.47l0.078 0.029zM6.75 12.5c0-5.109 4.141-9.25 9.25-9.25s9.25 4.141 9.25 9.25c0 5.109-4.141 9.25-9.25 9.25v0c-5.106-0.006-9.244-4.144-9.25-9.249v-0.001zM24.168 25.396c-0.060-0.010-0.129-0.016-0.199-0.016-0.527 0-0.978 0.326-1.163 0.787l-0.003 0.008-0.369 0.945-2.135-3.697c1.016-0.408 1.894-0.905 2.693-1.502l-0.031 0.022 2.155 3.609zM16 4.75c-4.28 0-7.75 3.47-7.75 7.75s3.47 7.75 7.75 7.75c4.28 0 7.75-3.47 7.75-7.75v0c-0.005-4.278-3.472-7.745-7.75-7.75h-0zM16 17.75c-2.899 0-5.25-2.351-5.25-5.25s2.351-5.25 5.25-5.25c2.899 0 5.25 2.351 5.25 5.25v0c-0.004 2.898-2.352 5.246-5.25 5.25h-0zM18.666 10.651h-1.129l-0.349-1.072c-0.208-0.459-0.662-0.772-1.188-0.772s-0.981 0.313-1.185 0.764l-0.003 0.008-0.349 1.072h-1.128c-0 0-0 0-0 0-0.69 0-1.25 0.559-1.25 1.25 0 0.414 0.201 0.781 0.512 1.009l0.004 0.002 0.912 0.664-0.349 1.071c-0.039 0.116-0.061 0.249-0.061 0.387 0 0.69 0.56 1.25 1.25 1.25 0.276 0 0.531-0.089 0.738-0.241l-0.004 0.002 0.913-0.663 0.913 0.663c0.203 0.149 0.458 0.238 0.734 0.238 0.69 0 1.25-0.56 1.25-1.25 0-0.138-0.022-0.271-0.064-0.396l0.003 0.009-0.348-1.071 0.912-0.663c0.314-0.23 0.516-0.597 0.516-1.012 0-0.69-0.56-1.25-1.25-1.25-0 0-0 0-0 0h0z"></path>
                                </svg>
                    @endif
                </div>
                <div class="xl:w-8/12 lg:w-11/12 w-11/12 text-white flex flex-col gap-3 max-xl:items-center max-lg:items-start max-sm:items-center">
                    <h4 class="max-xl:text-sm max-sm:text-base font-bold">{{ !empty($setting['serviceTitle3']) ? $setting['serviceTitle3'] : 'کیفیت و ساخت بالا' }}</h4>
                    <p class="xl:text-sm sm:text-xs text-sm text-[#efefef]">{{ !empty($setting['serviceSubTitle3']) ? $setting['serviceSubTitle3'] : 'استفاده از بهترین مواد اولیه و تکنولوژی روز دنیا' }}</p>
                </div>
            </div>
            <div class="w-full flex max-xl:flex-col max-lg:flex-row max-sm:flex-col justify-center items-center xl:gap-4 gap-3">
                <div class="xl:min-w-21 min-w-17 xl:min-h-21 min-h-17 xl:max-w-21 max-w-17 xl:max-h-21 max-h-17 rounded-full h-full bg-[#EDE0D7] flex justify-center items-center p-1 overflow-hidden">
                    @if(!empty($setting['serviceImage4']))
                        <img src="{{ asset('storage/' . $setting['serviceImage4']) }}" alt="" class="min-w-8/12 min-h-8/12 max-w-10/12 max-h-10/12">
                    @else
                        <svg class="size-9 fill-[#037C77]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M112 0C85.5 0 64 21.5 64 48V96H16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 272c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 48c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 240c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 208c8.8 0 16 7.2 16 16s-7.2 16-16 16H64V416c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H112zM544 237.3V256H416V160h50.7L544 237.3zM160 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96zm272 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0z"/></svg>
                    @endif
                </div>
                <div class="xl:w-8/12 lg:w-11/12 w-11/12 text-white flex flex-col gap-3 max-xl:items-center max-lg:items-start max-sm:items-center">
                    <h4 class="max-xl:text-sm max-sm:text-base font-bold">{{ !empty($setting['serviceTitle4']) ? $setting['serviceTitle4'] : 'ارسال سریع' }}</h4>
                    <p class="xl:text-sm sm:text-xs text-sm text-[#efefef]">{{ !empty($setting['serviceSubTitle4']) ? $setting['serviceSubTitle4'] : 'به سراسر کشور با بسته بندی دقیق' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- PACKS + CATEGORIES --}}
    @if(count($packs) > 0 || count($categories) > 0)
    <section id="category" class="w-11/12 mx-auto flex justify-between gap-5 mt-20">
        <div class="xl:w-6/24 max-xl:hidden max-h-135 overflow-hidden rounded-xl">
            <img src="{{ asset('img/5.png') }}" alt="ترازوی درختی" loading="lazy" class="w-full h-full object-cover">
        </div>
        <div class="xl:w-18/24 w-full min-w-0 flex flex-col gap-3">
            <div class="w-full flex justify-between items-center">
                <span class="text-[17px] md:text-[25px] font-bold text-(--title)">پک‌های محبوب</span>
                <a href="{{ route('category.index') }}" class="flex gap-2 items-center text-(--buttom) hover:text-[#fd6a6a] transition_normal">
                    <span>همه دسته‌بندی‌ها</span>
                    <svg class="w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"/></svg>
                </a>
            </div>
            <div class="flex gap-4 text-white font-bold max-lg:text-sm text-nowrap overflow-x-auto pb-1">
                @foreach($categories as $category)
                    @if($category->title != 'بدون دسته بندی')
                        <a href="{{ route('category.relatedProducts', $category->id) }}" class="px-9 py-3 rounded-4xl bg-(--buttom) hover:brightness-110">{{ $category->title }}</a>
                    @endif
                @endforeach
            </div>
            <div class="flex gap-3 lg:gap-4.5 overflow-x-auto mt-2 p-4">
                @foreach($packs as $pack)
                    @if($pack->show_in_home == 1)
                        <a href="{{ route('pack.single', $pack->id) }}" class="group flex flex-col shrink-0 xl:w-63 sm:w-52 w-48 rounded-xl bg-white p-0.5 shadow-[0_0_10px_3px] shadow-gray-200">
                            <div class="overflow-hidden rounded-xl bg-[#E0F2FE]">
                                <img src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}" loading="lazy" class="w-full aspect-square object-cover group-hover:scale-105 transition duration-500">
                            </div>
                            <div class="flex flex-col gap-3 p-3">
                                <h4 class="font-bold truncate">{{ $pack->title }}</h4>
                                <span class="rounded-full bg-[#037C77] py-2 text-center text-sm font-bold text-white">مشاهده پک</span>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- BANNER --}}
    <section class="w-11/12 mx-auto">
        <div class="relative w-full lg:h-85 sm:h-75 min-h-72 overflow-hidden rounded-2xl">
            <img src="{{ asset('img/file_00000000151c82439a17a7e2cf35e05d.png') }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-white/70 flex flex-col justify-center items-center gap-4 text-center px-4">
                <h6 class="lg:text-xl text-sm text-[#023350]">محصولات پرطرفدار</h6>
                <h2 class="text-[#023350] lg:text-5xl sm:text-4xl text-2xl font-bold">ترازوهای فروشگاهی و صنعتی</h2>
                <p class="lg:text-lg text-sm px-4 py-1 border-y">از ترازوهای فروشگاهی تا مدل های صنعتی، همه آنچه کسب و کار شما لازم دارد</p>
                <a href="{{ route('product.index') }}" class="px-4 py-2 bg-[#03a297] text-white rounded-4xl max-lg:text-sm">مشاهده محصولات</a>
            </div>
        </div>
    </section>


    {{-- BRANDS --}}
    <section class="r-brands w-11/12 mx-auto flex flex-col gap-5 items-center">
        <div class="w-full flex justify-between items-center">
            <span class="text-[17px] md:text-[25px] font-bold text-[#023350]">برند ها</span>
            <a href="{{ route('brand.index') }}" class="flex gap-2 items-center text-[#54ab9a] hover:text-[#fd6a6a] transition_normal">
                <span>همه برند ها</span>
                <svg class="w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"/></svg>
            </a>
        </div>
        <div class="w-full py-2 flex lg:gap-2 gap-2.5 items-center overflow-x-auto">
            @foreach($brands as $brand)
                <div class="shrink-0 lg:w-[12%] sm:w-[15%] w-[22%] lg:h-15 sm:h-13 h-10 flex justify-center items-center group bg-zinc-300 rounded-md">
                    <img src="{{ asset('/storage/' . $brand->logo_path) }}" alt="{{ $brand->name ?? 'برند' }}" class="w-full h-full object-contain p-1 lg:opacity-40 lg:group-hover:opacity-100 transition_normal">
                </div>
            @endforeach
        </div>
    </section>

    {{-- PRODUCT LABEL (طرح جدید) --}}
    @php
        $labelColumns = $newProducts->take(9)->values();
    @endphp
    <section class="w-11/12 mx-auto flex flex-col gap-5 justify-start items-center">
        <div class="w-full mx-auto">
            <img src="{{ asset('img/file_00000000e7948243afb2f2c8987fa0cb.png') }}" alt="" loading="lazy" class="w-full h-60 lg:h-80 object-cover rounded-2xl">
            <div class="relative -top-20 w-full flex justify-center">
                <div class="w-98/100 grid lg:grid-cols-3 sm:grid-cols-2 grid-cols-1 items-center gap-2">
                    @for ($column = 0; $column < 3; $column++)
                        <div class="w-full min-w-0 flex flex-col items-center gap-5 bg-[#fff] rounded-2xl py-5 shadow-[0_20px_25px_-5px] shadow-zinc-300">
                            <div class="w-11/12 mx-auto">
                                <div class="w-full">
                                    <span class="text-[30px] items-end">محصولات منتخب</span>
                                </div>
                                <div class="w-full min-h-[1px] max-h-[1px] bg-white rounded-full"></div>
                            </div>
                            <div class="w-11/12 flex flex-col gap-5 items-center">
                                @for ($row = 0; $row < 3; $row++)
                                    @php $product = $labelColumns->get($column * 3 + $row); @endphp

                                    @if ($product)
    @php
        $defaultValueIds = $product->default_value_ids ?? [];

        $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

        // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
        $displayPrimaryPrice = $product->primary_price;
        $displaySpecialPrice = $product->secondary_price;
        $displayThirdPrice = $product->third_price;
        $displayCount = $product->count;

        // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
        $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
        $defaultLeaf = null;
        $defaultSelectedFeatures = [];

        // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
        // cart.js این آرایه را از data-selected-features می‌خواند.
        if (!empty($featureTree) && $defaultFeatureValueId) {
            $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                foreach ($features as $feature) {
                    foreach (($feature['values'] ?? []) as $value) {
                        $currentPath = $selectedPath;
                        $currentPath[] = [
                            'feature' => $feature['name'] ?? $feature['title'] ?? '',
                            'value' => $value['name'] ?? $value['title'] ?? '',
                            'id' => $value['id'] ?? null,
                        ];

                        $children = $value['children'] ?? [];

                        if (empty($children)) {
                            if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                return [
                                    'leaf' => $value,
                                    'path' => $currentPath,
                                ];
                            }
                        } else {
                            $found = $findLeafWithPath($children, $currentPath);
                            if ($found) return $found;
                        }
                    }
                }

                return null;
            };

            $defaultResult = $findLeafWithPath($featureTree);
            if ($defaultResult) {
                $defaultLeaf = $defaultResult['leaf'];
                $defaultSelectedFeatures = $defaultResult['path'];
            }
        }

        if ($defaultLeaf) {
            $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
            $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
            $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
            $displayCount = $defaultLeaf['count'] ?? 0;
        }

        // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
        $needsSelection = !empty($featureTree) && !$defaultLeaf;

        // قیمت نهایی قابل پرداخت
        $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
        $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
        $displayFinalPrice = $hasThirdPrice
            ? (float) $displayThirdPrice
            : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
        $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
        // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
        $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;

        // ویژه بودن محصول
        $isFeatured = !empty($product->featured) && (int) $product->featured === 1;

        // اولویت: قیمت ویژه > محصول ویژه
        $hasSpecialPrice = $hasThirdPrice && $hasDiscountedPrice;
        $ribbonText = $hasSpecialPrice
            ? 'قیمت ویژه'
            : ($isFeatured ? 'محصول ویژه' : null);

        // رنگ نوار بر اساس نوع
        $ribbonGradient = $hasSpecialPrice
            ? 'from-[#991B1B] via-[#7F1D1D] to-[#991B1B]'   // قرمز یاقوتی
            : 'from-[#6D28D9] via-[#5B21B6] to-[#6D28D9]';  // بنفش
        $ribbonRing = $hasSpecialPrice
            ? 'ring-[#FDE68A]/50'
            : 'ring-[#E9D5FF]/50';
    @endphp

                                        <a href="{{ route('product.show', $product->id) }}" class="w-full mx-auto flex gap-1 justify-between bg-[#7FFEFF] rounded-lg xl:h-35 lg:h-32 sm:h-27 h-23">
                                            <div class="w-5/12 h-full flex justify-center items-center p-2">
                                                <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}" loading="lazy" class="min-w-8/12 min-h-8/12 max-w-full max-h-full object-contain">
                                            </div>
                                            <div class="w-7/10 min-w-0 flex items-center justify-start relative">
                                                <div class="w-full rounded-b-xl flex flex-col gap-1 justify-center p-3">
                                                    <div class="flex flex-col">
                                                        <h4 class="xl:text-xl lg:text-lg max-sm:text-sm font-bold max-w-full truncate">{{ $product->title }}</h4>
                                                        <p class="lg:text-sm sm:text-xs text-[10px] text-gray-500 max-w-full truncate">{{ $product->summary }}</p>
                                                    </div>
                                                    <div class="flex flex-col gap-0.5">
                                                        @if ($hasDiscountedPrice)
                                                            <div class="flex gap-2 justify-start items-center">
                                                                <del class="flex gap-1 items-center text-gray-500 lg:text-sm sm:text-xs text-[10px]">
                                                                    <span>{{ number_format($displayPrimaryPrice) }}</span>
                                                                    <span>تومان</span>
                                                                </del>
                                                                <span class="px-2 py-1 font-bold lg:text-[10px] sm:text-[8px] text-[6px] text-white rounded-xl bg-(--buttom)">{{ number_format((($displayPrimaryPrice - $displayFinalPrice) / $displayPrimaryPrice) * 100) }}%</span>
                                                            </div>
                                                        @endif
                                                        <div class="flex gap-1 justify-start items-center font-bold max-lg:text-sm max-sm:text-xs">
                                                            @if ($needsSelection)
                                                                <span>انتخاب ویژگی</span>
                                                            @elseif ($isFreeByThirdPrice)
                                                                <span>رایگان</span>
                                                            @elseif ($needsPriceInquiry)
                                                                <span>استعلام قیمت</span>
                                                            @else
                                                                <span>{{ number_format($displayFinalPrice) }}</span>
                                                                <span>تومان</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @else
                                        {{-- جای خالی: کارت استاتیک --}}
                                        <div class="w-full mx-auto flex gap-1 justify-between bg-[#7FFEFF] rounded-lg xl:h-35 lg:h-32 sm:h-27 h-23">
                                            <div class="w-5/12 h-full flex justify-center items-center p-2">
                                                <img src="{{ asset('img/scale.png') }}" alt="" loading="lazy" class="min-w-8/12 min-h-8/12 max-w-full max-h-full object-contain">
                                            </div>
                                            <div class="w-7/10 flex flex-col gap-1 justify-center p-3">
                                                <h4 class="xl:text-xl lg:text-lg max-sm:text-sm font-bold">ترازوی درختی</h4>
                                                <p class="lg:text-sm sm:text-xs text-[10px] text-gray-500">توضیحات محصول</p>
                                            </div>
                                        </div>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    {{-- CUSTOMER REVIEWS --}}
    @if(count($staticUsers) > 0)
    <section id="reviews" class="w-full bg-[#023350] xl:p-10 lg:p-8 p-6 flex flex-col gap-10 items-center">
        <h2 class="text-center text-4xl font-bold text-white">نظرات <span class="text-emerald-500">مشتریان</span></h2>
        <div class="w-full grid xl:grid-cols-4 sm:grid-cols-2 grid-cols-1 gap-4">
            @foreach ($staticUsers as $staticUser)
                <div class="w-full max-h-80 bg-[#FFF8F1] p-3 rounded-xl flex flex-col gap-5">
                    <div class="w-full bg-[#172230] rounded-full flex items-center gap-2 p-0.5">
                        <img src="{{ asset('img/user.png') }}" alt="{{ $staticUser->name }}" class="size-14 shrink-0 rounded-full object-cover">
                        <div>
                            <h3 class="text-white font-bold max-lg:text-sm">{{ $staticUser->name }}</h3>
                            <p class="text-emerald-500 lg:text-sm text-xs">کاربر</p>
                        </div>
                    </div>
                    <div class="max-h-40 overflow-y-auto">
                        <p class="text-gray-600 leading-8 max-lg:text-sm">{{ $staticUser->message }}</p>
                    </div>
                    <div class="flex gap-1 text-emerald-500 text-2xl" aria-hidden="true">★★★★★</div>
                </div>
            @endforeach
        </div>
    </section>
    @endif
    </main>

    {{-- FOOTER --}}
    <div class="fp">
<footer class="w-full bg-[#172230] mt-7 flex justify-center items-start relative">
    @if(file_exists(public_path('assets/img/baner/gallery/06.webp')))
        <img src="{{ asset('assets/img/baner/gallery/06.webp') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
    @endif
    <div class="w-full h-full absolute top-0 right-0 bg-[#172230]/90"></div>
    <div class="w-11/12 h-full z-1 flex max-md:flex-col max-md:gap-8 justify-between items-start py-7">
        <div class="md:w-3/12 w-full flex">
            <div class="w-full h-full flex flex-col lg:gap-6 gap-4 justify-start max-lg:items-center items-start">
                <div class="lw-full flex flex-col lg:gap-6 gap-4 justify-start items-center ">
                    <div class="w-7/12 max-h-20 flex justify-center items-center">
                        @if(file_exists(public_path('assets/img/header/logo.png')))
                            <img src="{{ asset('assets/img/header/logo.png') }}" alt="ترازوی درختی" class="min-w-8/12 min-h-8/12 max-w-10/12 max-h-10/12">
                        @else
                            <span class="text-2xl font-bold text-white">ترازوی درختی</span>
                        @endif
                    </div>
                    <p class="w-full xl:text-sm lg:text-xs text-[11px] font-bold text-[#f4f1ff] max-lg:text-center ">تامین و فروش انواع ترازوهای فروشگاهی، پزشکی و آزمایشگاهی با بهترین کیفیت و قیمت مناسب</p>
                    <div class="w-full flex items-center justify-center xl:gap-8 gap-6">
                        <a href="#" class="p-1.5 bg-white rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="xl:size-5 size-4 fill-[#D99A16]">
                                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z">
                                </path>
                            </svg>
                        </a>
                        <a href="#" class="p-1.5 bg-white rounded-full">
                            <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg" class="xl:size-5 size-4 fill-[#D99A16]">
                                <path d="M1764 11q33 24 27 64l-256 1536q-5 29-32 45-14 8-31 8-11 0-24-5l-527-215-298 327q-18 21-47 21-14 0-23-4-19-7-30-23.5t-11-36.5v-452l-472-193q-37-14-40-55-3-39 32-59l1664-960q35-21 68 2zm-342 1499l221-1323-1434 827 336 137 863-639-478 797z">
                                </path>
                            </svg>
                        </a>
                        <a href="#" class="p-1.5 bg-white rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="xl:size-5 size-4 fill-[#D99A16]">
                                <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <div class="md:w-8/12 w-full h-full flex flex-col gap-4 justify-start items-start">
            <div class="w-full flex justify-start items-start">
                <div class="w-1/3 flex flex-col gap-2 justify-start md:items-start items-center">
                    <h4 class="lg:text-lg max-md:text-sm text-white font-bold">دسترسی سریع</h4>
                    <ul class="max-lg:text-sm max-md:text-xs flex flex-col gap-1 justify-start md:items-start items-center text-[#cbd5e1] font-bold">
                        <li><a href="{{ route('product.index') }}">محصولات</a></li>
                        <li><a href="{{ route('category.index') }}">دسته‌بندی‌ها</a></li>
                        <li><a href="{{ route('brand.index') }}">برند ها</a></li>
                        <li><a href="#reviews">نظرات مشتریان</a></li>
                    </ul>
                </div>
                <div class="w-1/3 flex flex-col gap-2 justify-start md:items-start items-center">
                    <h4 class="lg:text-lg text-white font-bold">خدمات ما</h4>
                    <ul class="max-lg:text-sm flex flex-col gap-1 justify-start md:items-start items-center text-[#cbd5e1] font-bold">
                        <li>ترازوی فروشگاهی</li>
                        <li>ترازوی پزشکی</li>
                        <li>ترازوی آزمایشگاهی</li>
                        <li>باسکول</li>
                    </ul>
                </div>
                <div class="w-1/3 flex flex-col gap-2 justify-start md:items-start items-center">
                    <h4 class="lg:text-lg text-white font-bold">کمک</h4>
                    <ul class="max-lg:text-sm flex flex-col gap-1 justify-start md:items-start items-center text-[#cbd5e1] font-bold">
                        <li>پشتیبانی تخصصی</li>
                        <li>گارانتی</li>
                        <li>ارسال سریع</li>
                        <li>مشاوره</li>
                    </ul>
                </div>

            </div>
            <span class="w-full h-0.5 bg-white/50 rounded-full"></span>
            <div class="w-full flex max-sm:flex-col max-md:gap-2 justify-between items-center max-lg:text-sm max-md:text-xs">
                <p class="text-[#cbd5e1]">طراحی و توسعه شرکت اندیشه گران طراحان دیجیتال <span class="text-white font-bold">(فائوس)</span></p>
                <span class=" text-white font-bold">{{ $setting['footerPhone'] ?? '' }}</span>
            </div>
        </div>
    </div>
</footer>
    </div>
    <script>
        const contactMessage = document.getElementById('contactMessage')
        let timeout

        if (contactMessage && !contactMessage.classList.contains('invisible')) {
            setTimeout(() => {
                contactMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        
        const setOrderMessage = document.getElementById('setOrderMessage')

        function showMessage(content){
            document.getElementById('messageBox').classList.remove('invisible', 'opacity-0', '-translate-y-4')
            document.getElementById('messageTitle').innerText = content
            clearTimeout(timeout)
            timeout = setTimeout(()=>{
                document.getElementById('messageBox').classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

        if (setOrderMessage && !setOrderMessage.classList.contains('invisible')) {
            setTimeout(() => {
                setOrderMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        // Favorite products: add / remove with AJAX
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');
            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // نمایش لودر روی قلب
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

                        button.dataset.favorited = newState ? '1' : '0';
                        button.setAttribute('aria-pressed', newState ? 'true' : 'false');
                        button.setAttribute(
                            'aria-label',
                            newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول'
                        );

                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        `;

                        icon.setAttribute('fill', newState ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', newState);
                        icon.classList.toggle('text-gray-500', !newState);
                    } else {
                        icon.innerHTML = previousIcon;
                        // alert(response.message || 'عملیات انجام نشد.');
                        showMessage(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    // alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                    showMessage(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });

        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }







    //////////////////////////////////////////        story section \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
        let datas 
        let id_main_story
        let currentStory = 0;
        let animationFrame;
        let startTime = 0;
        let elapsed = 0;
        let paused = false;
        const duration = 5000;
        const modal = document.getElementById("storyModal");
        const image = document.getElementById("storyImage");
        const video = document.getElementById("storyVideo");
        const background = document.getElementById("storyBackground");
        const progress = document.getElementById("storyProgress");

        function openStory(id) {
            $.ajax({
                url: "{{route('main_story.add_store')}}",
                type: "POST",
                dataType: "json",
                data: {'_token' : "{{csrf_token()}}" , 'id' : id},
                success: function(data){
                    datas = data
                    id_main_story = id
                    currentStory = 0;
                    modal.classList.add("active");
                    document.body.style.overflow = "hidden";
                    console.log(datas)
                    console.log(id_main_story)
                    showStory(data);
                }
            })
        }
        function closeStory() {
            cancelAnimationFrame(animationFrame);

            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;

            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
        function showStory(data) {
            cancelAnimationFrame(animationFrame);
            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;
            paused = false;
            elapsed = 0;
            const story = data[currentStory];
            document.getElementById("storyTitle").textContent = story.title;
            document.getElementById("storyCaption").textContent = story.title;
            document.getElementById("storyDescription").textContent = story.summry;
            background.style.backgroundImage = `bg-[url("asset('storage/story/')")]` + story.path;
            console.log(background)
            progress.innerHTML = "";
            data.forEach((item, index) => {
                const bar = document.createElement("div");
                bar.className = "progress-item";

                const fill = document.createElement("div");
                fill.className = "progress-fill";

                if (index < currentStory) {
                    fill.style.width = "100%";
                }

                bar.appendChild(fill);
                progress.appendChild(bar);
            });
            if (story.format === "mp4") {
                image.style.display = "none";
                video.style.display = "block";
                video.controls = false;
                video.muted = false;
                video.src = `{{asset('storage/story')}}`+ '/' + story.path;
                video.load();
                // console.log(video.src)
                video.onloadedmetadata = () => {
                    if (!modal.classList.contains("active")) return;

                    video.play().then(() => {
                        startProgress(data);
                    }).catch(() => {
                        // اگر مرورگر پخش خودکار با صدا را مسدود کرد
                        video.controls = true;
                    });
                };

                video.onended = () => {
                    nextStory(data);
                };

            } else {
                console.log("img")
                video.style.display = "none";
                video.removeAttribute("src");
                video.load();

                image.style.display = "block";
                image.src = `{{asset('/storage/story')}}`+ '/' + story.path;
                console.log(image.src)
                startProgress(data);
            }
        }
        function startProgress(data) {
            paused = false;
            startTime = performance.now() - elapsed;

            function update(now) {
                if (paused || !modal.classList.contains("active")) return;

                let percentage;

                if (data[currentStory].format === "mp4") {
                    if (!video.duration || !isFinite(video.duration)) {
                        animationFrame = requestAnimationFrame(update);
                        return;
                    }

                    percentage = (video.currentTime / video.duration) * 100;

                } else {
                    elapsed = now - startTime;
                    percentage = (elapsed / duration) * 100;
                }

                const fill = progress.children[currentStory]
                    .querySelector(".progress-fill");

                fill.style.width = Math.min(percentage, 100) + "%";

                if (
                    data[currentStory].format !== "mp4" &&
                    elapsed >= duration
                ) {
                    nextStory();
                    return;
                }

                animationFrame = requestAnimationFrame(update);
            }

            animationFrame = requestAnimationFrame(update);
        }
        function nextStory() {

            if (currentStory < datas.length - 1) {
                currentStory++;
                showStory(datas);
            } else {
                closeStory();
            }

        }
        function prevStory() {

            if (currentStory > 0) {
                currentStory--;
                showStory(datas);
            }

        }
        function pauseStory() {

            if (paused) return;

            paused = true;
            cancelAnimationFrame(animationFrame);

            if (datas[currentStory].format === "mp4") {
                video.pause();
            } else {
                elapsed = performance.now() - startTime;
            }

        }
        function resumeStory() {

            if (!paused) return;

            if (datas[currentStory].format === "mp4") {

                video.play().then(() => {
                    startProgress(datas);
                }).catch(() => {});

            } else {

                paused = false;
                startProgress(datas);

            }

        }
        if(modal !== null){
            modal.addEventListener("mouseenter", () => {
                pauseStory()
            });
            modal.addEventListener("mouseleave", () => {
                resumeStory();
            });
        }

        document.addEventListener("keydown", (e) => {
            if (modal !== null && !modal.classList.contains("active")) return;

            if (e.key === "ArrowRight") prevStory(id_main_story);
            if (e.key === "ArrowLeft") nextStory(id_main_story);
            if (e.key === "Escape") closeStory();
        });

        // اتصال توابع به دکمه‌های HTML
        window.openStory = openStory;
        window.closeStory = closeStory;
        window.nextStory = nextStory;
        window.prevStory = prevStory;

        let currentSlide = 0;
        const slides = document.querySelector('.slides');
        const totalSlides = document.querySelectorAll('.slide').length;
        function showSlide(index) {
            if (index >= totalSlides) currentSlide = 0;
            else if (index < 0) currentSlide = totalSlides - 1;
            else currentSlide = index;
            
            // تغییر  حرکت به راست (مثبت) برای RTL
            slides.style.transform = `translateX(${currentSlide * 100}%)`;
        }
        // معکوس کردن عملکرد دکمه‌ها برای RTL
        document.querySelector('.next').addEventListener('click', () => showSlide(currentSlide - 1));
        document.querySelector('.prev').addEventListener('click', () => showSlide(currentSlide + 1));
        // تغییر  حرکت اتوماتیک
        setInterval(() => showSlide(currentSlide - 1), 5000);

        // مقداردهی اولیه
        showSlide(0);

        
    </script>
@endsection
