<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/index.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        let orderBasket = document.getElementById('orderBasket')
        let localProducts = JSON.parse(localStorage.getItem('vafadarLocalStorageProducts'))
        let localPacks = JSON.parse(localStorage.getItem('vafadarLocalStoragePacks'))
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>
</head>

<style>
    
    :root {
        
        --background: #F6FAFC;
        --background-2: #EAF3F6;
        --card: #FFFFFF;
        --card-2: #F1F7F8;

        --green: #168A8A;
        --green-dark: #0F7070;

        --purple: #2F80A8;
        --magenta: #20A39E;

        --text: #183B4E;
        --text-secondary: #64748B;
        --text-muted: #94A3B8;
        --border: #D9E6EA;
    }

    .transition_root {
        transition: all 300ms ease-in;
    }
</style>

<body class='body relative'>

    <div class="w-full flex justify-center fixed top-0 z-100">
        <div class="flex w-full bg-[#f3f4f6] justify-center py-5 rounded-md">
            <div class="w-11/12 flex justify-between max-lg:items-center">
                <div class="max-lg:w-1/3 lg:hidden">
                    <div onclick="hambarger_menue('open')">
                        <svg class="w-6 h-8" xmlns="http://www.w3.org/2000/svg" width="10"
                            height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round">
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <line x1="3" y1="12" x2="21" y2="12" />
                            <line x1="3" y1="18" x2="21" y2="18" />
                        </svg>
                    </div>

                    <!-- hambuarger_menu_item -->
                    <div class="w-full h-dvh fixed top-0 right-0 bg-black/50 z-2 invisible opacity-0 transition_normal" onclick="hambarger_menue('close')" id="hambarger_menue_item_close"></div>
                    <div class="sm:w-5/12 w-10/12 h-dvh bg-white fixed top-0 right-0 flex flex-col gap-5 justify-start items-start pt-10 p-4 z-3 translate-x-full transition_normal" id="hambarger_menue_item">
                        <div class="absolute top-4 right-4" onclick="hambarger_menue('close')">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 fill-(--gold-primary)">
                                <path d="M378.4 71.4c8.5-10.1 7.2-25.3-2.9-33.8s-25.3-7.2-33.8 2.9L192 218.7 42.4 40.6C33.9 30.4 18.7 29.1 8.6 37.6S-2.9 61.3 5.6 71.4L160.7 256 5.6 440.6c-8.5 10.2-7.2 25.3 2.9 33.8s25.3 7.2 33.8-2.9L192 293.3 341.6 471.4c8.5 10.1 23.7 11.5 33.8 2.9s11.5-23.7 2.9-33.8L223.3 256l155-184.6z">
                                </path>
                            </svg>
                        </div>
                        <div class="w-full flex gap-2 justify-center items-center">
                            @if($logo)
                                <img src="{{asset('storage/'.$logo->logo_path)}}" alt="" class="max-w-20 max-h-20 min-h-10 min-w-10">
                            @endif
                            <h3 class="sm:text-xl text-lg font-bold">وفادار طب</h3>
                        </div>
                        <div class="w-full flex flex-col items-center gap-3">
                            <a  href="{{url('/')}}" class="w-full py-3 bg-(--product) rounded-full flex gap-2 justify-start items-center px-5 group">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-5 fill-[#01906A]">
                                        <path d="M272.5 5.7c9-7.6 22.1-7.6 31.1 0l264 224c10.1 8.6 11.4 23.7 2.8 33.8s-23.7 11.3-33.8 2.8L512 245.5V432c0 44.2-35.8 80-80 80H144c-44.2 0-80-35.8-80-80V245.5L39.5 266.3c-10.1 8.6-25.3 7.3-33.8-2.8s-7.3-25.3 2.8-33.8l264-224zM288 55.5L112 204.8V432c0 17.7 14.3 32 32 32h48V312c0-22.1 17.9-40 40-40H344c22.1 0 40 17.9 40 40V464h48c17.7 0 32-14.3 32-32V204.8L288 55.5zM240 464h96V320H240V464z">
                                        </path>
                                    </svg>
                                </div>
                                <span class="text-[#01906A]  font-bold group-active:pr-2 transition_normal max-sm:text-sm">خانه</span>
                            </a>
                            <a href="{{route('product.searchProduct')}}" class="w-full py-3 active:bg-(--product) rounded-full flex gap-2 justify-start items-center px-5 group">
                                <div>

                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 fill-none stroke-[#01906A]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                        <polyline points="2 17 12 22 22 17"></polyline>
                                        <polyline points="2 12 12 17 22 12"></polyline>
                                    </svg>
                                </div>
                                <span class=" font-bold group-active:pr-2 group-active:text-[#01906A] transition_normal max-sm:text-sm">دسته بندی</span>
                            </a>
                            <a  href="{{url('/')}}" class="w-full py-3 active:bg-(--product) rounded-full flex gap-2 justify-start items-center px-5 group">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 fill-none stroke-[#01906A]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                </div>
                                <span class=" font-bold group-active:pr-2 group-active:text-[#01906A] transition_normal max-sm:text-sm">مقالات</span>
                            </a>
                            <a href="{{url('/')}}" class="w-full py-3 active:bg-(--product) rounded-full flex gap-2 justify-start items-center px-5 group">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 fill-none stroke-[#01906A]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <circle cx="12" cy="11" r="2.5"></circle>
                                        <path d="M17 17v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3v1"></path>
                                    </svg>
                                </div>
                                <span class=" font-bold group-active:pr-2 group-active:text-[#01906A] transition_normal max-sm:text-sm">درباره ما</span>
                            </a>
                            <a href="{{url('/')}}" class="w-full py-3 active:bg-(--product) rounded-full flex gap-2 justify-start items-center px-5 group">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-[#01906A]">
                                        <path d="M375.8 275.2c-16.4-7-35.4-2.4-46.7 11.4l-33.2 40.6c-46-26.7-84.4-65.1-111.1-111.1L225.3 183c13.8-11.3 18.5-30.3 11.4-46.7l-48-112C181.2 6.7 162.3-3.1 143.6 .9l-112 24C13.2 28.8 0 45.1 0 64v0C0 295.2 175.2 485.6 400.1 509.5c9.8 1 19.6 1.8 29.6 2.2c0 0 0 0 0 0c0 0 .1 0 .1 0c6.1 .2 12.1 .4 18.2 .4l0 0c18.9 0 35.2-13.2 39.1-31.6l24-112c4-18.7-5.8-37.6-23.4-45.1l-112-48zM441.5 464C225.8 460.5 51.5 286.2 48.1 70.5l99.2-21.3 43 100.4L154.4 179c-18.2 14.9-22.9 40.8-11.1 61.2c30.9 53.3 75.3 97.7 128.6 128.6c20.4 11.8 46.3 7.1 61.2-11.1l29.4-35.9 100.4 43L441.5 464zM48 64v0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0s0 0 0 0">
                                        </path>
                                    </svg>
                                </div>
                                <span class=" font-bold group-active:pr-2 group-active:text-[#01906A] transition_normal max-sm:text-sm">تماس با ما</span>
                            </a>
                        </div>
                    </div>
                    <!-- hambuarger_menu_item -->
                </div>
                <div class="max-lg:w-1/3 flex items-center max-lg:justify-center lg:gap-10 ">
                    <a href="">
                        @if($logo)
                            <img src="{{asset('storage/'.$logo->logo_path)}}" alt="" class="max-w-20 sm:max-w-30 md:max-w-50 md:min-w-20 max-h-15">
                        @endif
                    </a>
                    <ul class="flex gap-7 xl:gap-9 max-lg:hidden h-full items-center max-xl:text-sm">
                        <li class="lable-1 group">
                            <a href="">
                                <span class="text-[#03a297] font-bold">خانه</span>
                            </a>
                            <!-- <div class="lable-1-1 w-56 h-40 bg-white absolute mt-4">
                                <div class="w-full h-2 bg-green-400"></div>
                                <ul class="w-full h-38 flex flex-col items-center justify-center">
                                    <li>خانه</li>
                                    <li>خانه</li>
                                    <li>خانه</li>
                                </ul>
                            </div> -->
                        </li>

                        <div class="w-full h-full bg-black/30 fixed top-22 right-0 -z-1 invisible opacity-0 transition_normal open_category_pup_up_hover_close"></div>
                        <li class="lable-1 group relative open_category_pup_up_hover">
                            <div>
                                <span class="text-[#023350] font-bold group-hover:text-[#03a297] transition_normal group-active:text-[#03a297]">دسته بندی</span>
                            </div>
                            <!-- hover_keeper -->
                            <div class="absolute top-0 right-0 w-full h-15 "></div>
                            <!-- hover_keeper -->
                            <div
                                class="2xl:w-290 xl:w-230 w-180 h-dvh absolute top-14 right-0 flex justify-center items-start invisible opacity-0 transition_normal open_category_pup_up_item">
                                <div
                                    class="w-full h-9/12 bg-white flex justify-start items-start rounded-xl mt-2">
                                    <div class="w-6/24 h-full bg-[#F6FAF9] border-l border-[#F1F3F5] flex flex-col gap-2 justify-start py-4 items-center overflow-auto [&::-webkit-scrollbar]:w-2  [&::-webkit-scrollbar-thumb]:bg-[var(--green)]  [&::-webkit-scrollbar-thumb]:rounded-full pl-2 rounded-r-xl">
                                        @foreach($parentCategories as $parentCat)
                                            <div id='{{$parentCat->id}}' class="parentCats min-w-11/12 w-11/12 group py-3 hover:bg-(--primary_color)/60 bg-white  flex justify-between items-center xl:px-4 px-2 rounded-xl rounded-l-xl transition_root">
                                                <div class="flex justify-start items-center xl:gap-3 gap-2 px-2">
                                                    <span class="max-xl:text-sm font-bold text-[var(--text)] group-hover:text-[var(--green)] transition_root">
                                                        {{$parentCat->title}}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach



                                    </div>
                                    <div class="w-18/24 h-full flex flex-col p-4">

                                        <div class="w-full mx-auto flex items-center gap-3 pb-3">
                                            <span class="text-[var(--text)] text-[1.2rem] max-xl:text-[1rem] font-bold text-nowrap">
                                                تمام محصولات مصرفی خانگی
                                            </span>
                                            <span class="w-full h-0.5 bg-(--primary_color) rounded-full"></span>
                                        </div>

                                        <div id="subCats" class="w-12/12 mx-auto h-full flex flex-wrap gap-x-10 gap-y-10 pt-5 px-2 overflow-auto [&::-webkit-scrollbar]:w-1.5  [&::-webkit-scrollbar-thumb]:bg-[var(--green)]  [&::-webkit-scrollbar-thumb]:rounded-full">

                                            <?php echo $subCats; ?>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="lable-1 group">
                            <a href="">
                                <span class="text-[#023350] font-bold group-hover:text-[#03a297] transition_normal group-active:text-[#03a297]">برند ها</span>
                            </a>
                            <!-- <div class="lable-1-1 w-56 h-40 bg-white absolute mt-4">
                                <div class="w-full h-2 bg-green-400"></div>
                                <ul class="w-full h-38 flex flex-col items-center justify-center">
                                    <li>خانه</li>
                                    <li>خانه</li>
                                    <li>خانه</li>
                                </ul>
                            </div> -->
                        </li>
                        <li class="lable-1 group">
                            <a href="">
                                <span class="text-[#023350] font-bold group-hover:text-[#03a297] transition_normal group-active:text-[#03a297]">اخبار و مقالات</span>
                            </a>
                            <!-- <div class="lable-1-1 w-56 h-40 bg-white absolute mt-4">
                                <div class="w-full h-2 bg-green-400"></div>
                                <ul class="w-full h-38 flex flex-col items-center justify-center">
                                    <li>خانه</li>
                                    <li>خانه</li>
                                    <li>خانه</li>
                                </ul>
                            </div> -->
                        </li>
                        <li class="lable-1 group">
                            <a href="http://localhost/vafadarteb/public/aboutMy">
                                <span class="text-[#023350] font-bold group-hover:text-[#03a297] transition_normal group-active:text-[#03a297]">درباره ما</span>
                            </a>
                            <!-- <div class="lable-1-1 w-56 h-40 bg-white absolute mt-4">
                                <div class="w-full h-2 bg-green-400"></div>
                                <ul class="w-full h-38 flex flex-col items-center justify-center">
                                    <li>درباره ما</li>
                                    <li>درباره ما</li>
                                    <li>درباره ما</li>
                                </ul>
                            </div> -->
                        </li>
                        <li class="group">
                            <a href="">
                                <span class="text-[#023350] font-bold group-hover:text-[#03a297] transition_normal group-active:text-[#03a297]">تماس با ما</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="max-lg:w-1/3 flex xl:gap-11 lg:gap-7 gap-4 justify-end">
                    <div class="flex gap-3 sm:gap-5 h-full items-center">
                        <div class="flex h-full items-center relative">
                            <div onclick="serchseting()">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="sm:size-5 size-4">
                                    <path d="M368 208A160 160 0 1 0 48 208a160 160 0 1 0 320 0zM337.1 371.1C301.7 399.2 256.8 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 48.8-16.8 93.7-44.9 129.1L505 471c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L337.1 371.1z" />
                                </svg>
                            </div>
                            <!-- search_box_item -->
                            <div class="w-full h-dvh fixed bottom-0 right-0 invisible opacity-0 bg-black/30 z-5  transition_normal" onclick="serchseting()" id="search_close"></div>
                            <div class="lg:w-150 sm:w-100 w-70 h-0 absolute sm:left-0 -left-15 top-15 flex flex-col gap-3 rounded-xl overflow-y-hidden transition_fast z-6 bg-white"
                                id="search">
                                <form action="{{route('product.searchProduct')}}" method="POST" class="flex gap-2 w-95/100 mx-auto mt-3 bg-[#f0f0f1] rounded-xl px-3 py-1">
                                    @csrf
                                    <input type="text" name="title" class="w-9/10 md:w-full outline-none text-(--title) max-sm:text-sm" placeholder="کالای خود را جستوجو کن">
                                    <button class="cursor-pointer w-1/10 md:w-10 h-10  flex justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="sm:size-6 size-4 fill-gray-500">
                                            <path d="M368 208A160 160 0 1 0 48 208a160 160 0 1 0 320 0zM337.1 371.1C301.7 399.2 256.8 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 48.8-16.8 93.7-44.9 129.1L505 471c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L337.1 371.1z" />
                                        </svg>

                                    </button>
                                </form>
                                <?php
                                $counter=0;
                                ?>
                                <div class="w-95/100 mx-auto gap-2 flex flex-col overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-(--primary_color) [&::-webkit-scrollbar-thumb]:rounded-full">

                                    @php
                                        $searchProducts = $newProducts
                                            ->concat($products)
                                            ->unique('id')
                                            ->filter(function ($product) {
                                                return $product->price !== null && (float) $product->price > 0;
                                            })
                                            ->take(7);
                                    @endphp

                                    @forelse($searchProducts as $product)

                                        @php
                                            $finalPrice = ($product->discunt !== null && $product->discunt > 0)
                                                ? $product->discunt
                                                : $product->price;

                                            $image = $product->is_main_image
                                                ? asset('storage/' . $product->is_main_image)
                                                : asset('assets/img/defaultPicture.jpg');
                                        @endphp

                                        <a href="{{ route('product.single', ['product' => $product->id]) }}"
                                        class="py-2 px-3 text-(--title) flex justify-between gap-4 items-center rounded-xl hover:bg-gray-50 transition_normal border-2 border-(--product)">

                                            <div class="flex justify-start gap-4 items-center min-w-0">

                                                {{-- تصویر محصول --}}
                                                <div class="sm:size-20 size-17 shrink-0 bg-(--product) rounded-xl flex justify-center items-center overflow-hidden">

                                                    <img
                                                        src="{{ $image }}"
                                                        onerror="this.onerror=null;this.src='{{ asset('assets/img/defaultPicture.jpg') }}'"
                                                        alt="{{ $product->title }}"
                                                        class="max-w-full max-h-full min-w-1/2 min-h-1/2 object-contain"
                                                    >

                                                </div>

                                                {{-- اطلاعات محصول --}}
                                                <div class="flex flex-col gap-2 min-w-0">

                                                    <span class="font-bold max-sm:text-sm line-clamp-2">
                                                        {{ $product->title }}
                                                    </span>

                                                    <div class="flex gap-2 items-center text-(--discription)">

                                                        <span class="sm:text-sm text-xs font-bold">
                                                            {{ number_format($finalPrice) }}
                                                        </span>

                                                        <span class="sm:text-xs text-[10px]">
                                                            تومان
                                                        </span>

                                                    </div>

                                                </div>

                                            </div>

                                            {{-- آیکون جستجو --}}
                                            <div class="shrink-0">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    width="22"
                                                    height="22"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">

                                                    <circle cx="11" cy="11" r="8"></circle>
                                                    <path d="m21 21-4.35-4.35"></path>

                                                </svg>

                                            </div>

                                        </a>

                                    @empty

                                        <div class="flex flex-col items-center justify-center py-8 gap-3 text-(--discription)">

                                            <span class="text-sm">
                                                محصولی برای نمایش وجود ندارد
                                            </span>

                                        </div>

                                    @endforelse

                                </div>
                            </div>
                            <!-- search_box_item -->
                        </div>
                        <!-- href="{{route('user.innerDashboard')}}" -->
                        @if(Auth::check())
                        <!-- <div class="w-full h-dvh bg-black/50 fixed top-17 right-0 z-2 invisible opacity-0 group-hover:visible group-hover:opacity-100"></div> -->
                        <div  class="relative group">
                            <div onclick="profile_drap_down('open')">
                                <div class='px-4 py-3 bg-[#EBECEE] hover:shadow-[0_0_2px_2px_#cccccc] rounded-xl transition_normal max-xl:text-sm max-sm:text-xs max-lg:hidden'>{{Auth::user()->name}} خوش آمدید</div>
                                <div class="lg:hidden">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="sm:size-5 size-4">
                                        <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="w-full h-dvh fixed top-0 right-0 hidden z-2" id="profile_drap_down_item_close" onclick="profile_drap_down('close')"></div>
                            <div class="sm:w-60 w-42 max-h-0 bg-white absolute top-12 left-0 overflow-y-hidden group-hover:max-h-50 group-hover:border border-zinc-200 shadow-xl shadow-zinc-200 transition_normal z-3 flex flex-col gap-2 items-center group-hover:p-2 rounded-xl" id="profile_drap_down_item">
                                
                                <a href="{{route('user.innerDashboard')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 hover:bg-(--product) active:bg-(--product) flex gap-2 items-center rounded-xl transition_normal">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-4 max-sm:size-3"><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg>
                                    </div>
                                    <span class="text-nowrap text-zinc-700 max-sm:text-xs">حساب کاربری</span>
                                </a>
                                <a href="{{route('user.logOut')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 flex gap-2 items-center rounded-xl hover:bg-red-100/30 active:bg-red-100/30 transition_normal">
                                    <svg class="size-4 max-sm:size-3 fill-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"></path>
                                    </svg>
                                    <span class="text-nowrap text-red-500 max-sm:text-xs">خروج از حساب کاربری</span>
                                </a>
                                
                            </div>
                            
                        </div>

                        @else
                        <a href="{{route('user.loginPage')}}">
                            <svg class='sm:size-5 size-4 sm:hidden' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z" />
                            </svg>
                            <span class="font-bold text-sm max-sm:hidden">ورود/ثبت نام</span>
                        </a>
                        @endif









                        <div class="relative">
                            <button class="block relative cursor-pointer" id="orderBasket">
                                <svg class="w-[29px] h-[29px] text-gray-800" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312" />
                                </svg>
                                
                                <span
                                    class="absolute text-xs size-4 -top-2 in-fa right-0 flex items-center justify-center rounded-full bg-[#7CCEC9] text-white"></span>
                               
                            </button>
                            <div
                                class="absolute w-80 -left-3 top-full invisible opacity-0 transition-all duration-300 z-555">
                                <div
                                    class="rounded-xl pr-3 pl-0.5 pt-3 pb-1.5 border bg-white border-gray-300 translate-y-2.5">
                                    <div class="w-full flex flex-col gap-2 parentHeaderCarts max-h-[300px] overflow-y-auto pl-3"
                                        style="scrollbar-width: thin;">
                                        
                                    </div>
                                    <div class="w-full text-end mt-1.5 hidden" id="cartLink">
                                        <a href="{{ route('cart.list') }}"
                                            class="text-blue-500 text-sm font-bold pl-2.5">مشاهده سبد خرید</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                            <!-- <div class='relative'>
                                <div class="flex h-full items-center cursor-pointer" onclick="showCart()">
                                    <svg class="w-5 h-7 max-lg:h-7" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"> <circle cx="9" cy="21" r="1" /> <circle cx="20" cy="21" r="1" /> <path d="M1 1h4l2.68 13.39A2 2 0 0 0 9.64 16H19a2 2 0 0 0 2-1.72L23 6H6" /> </svg>
                                </div>
                                <div id='cart' class='absolute hidden border-3 rounded-xl w-120 h-110 -right-100 bg-white'>
                                        <div class='absolute -top-2 -right-2 bg-red-600 px-2 py-1 rounded-full cursor-pointer' onclick="hiddenCart(this)">x</div>
                                        <?php
                                            $count=0;
                                            $total_price=0;
                                        ?>
                                            <div class='w-full h-full'>
                                                <div id='cart_list' class='w-full h-95 overflow-y-auto flex flex-col gap-2 p-5'>
                                                    @if(Auth::check() && count($user->carts))
                                                        @foreach($user->carts as $cart)
                                                            <?php
                                                                $count++;
                                                                $total_price+=$cart->product->price * $cart->quantity;
                                                            ?>
                                                            <div class='parent_cart w-full flex justify-between border-2 gap-4'>
                                                                <div class='w-1/5 p-2'>
                                                                    @if(count($cart->product->medias)>0)
                                                                        <img class='w-full h-20 rounded-xl' src="{{asset('storage/product_medias/'.$cart->product->path)}}" alt="">
                                                                    @else
                                                                        <div> 🖼 </div>
                                                                    @endif
                                                                </div>
                                                                <div class='w-4/5 flex flex-col justify-evenly '>
                                                                    <div class='text-xl text-center items-center'>
                                                                        <span> {{$cart->product->title}} </span>
                                                                    </div>
                                                                    <div class='flex justify-between px-4'>
                                                                        <div class='grid grid-cols-3 w-20 border-1 overflow-hidden rounded-full items-center text-center'>
                                                                            <div onclick="updateCart(this,{{$cart->id}},'plus')" class='p-2 text-center items-center flex justify-center cursor-pointer bg-gray-300 h-full'><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/></svg></div>
                                                                            <div class='p-2 text-center items-center flex justify-center '><input type="number" class='w-10 font-bold outline-none text-center items-center text-black' readonly value="{{$cart->quantity}}"></div>
                                                                            @if($cart->quantity==1)
                                                                                <div onclick="trash(this,{{$cart->id}} , {{$cart->product->id}})" class='p-2 text-center items-center flex justify-center cursor-pointer bg-gray-300 h-full'><svg class='fill-rose-600' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z"/></svg></div>
                                                                            @else
                                                                                <div onclick="updateCart(this,{{$cart->id}},'minus')" class='p-2 text-center items-center flex justify-center cursor-pointer bg-gray-300 h-full'><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M432 256c0 17.7-14.3 32-32 32L48 288c-17.7 0-32-14.3-32-32s14.3-32 32-32l352 0c17.7 0 32 14.3 32 32z"/></svg></div>
                                                                            @endif
                                                                        </div>
                                                                        
                                                                        <div class='text-black text-xl'> {{$cart->product->price}} </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                <div id="cart_buttons" class=' grid grid-cols-2 items-center text-center p-1 gap-2 '>
                                                    <a href="{{route('cart.list')}}" class='bg-green-200 p-2 rounded-sm cursor-pointer'> تکمیل سفارش </a>
                                                    <div class='bg-red-200 p-2 rounded-sm '> <span> قیمت کل: </span><input type="number" value={{$total_price}} disabled class='w-24 text-black font-bold text-sm' id="total_price"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="cart_counter" class='absolute -top-3 -left-3 bg-green-800 px-2 py-1 text-xs rounded-full cursor-pointer text-white'>{{$count}}</div>
                            </div> -->

                    </div>
                </div>
            </div>
        </div>
    </div>
    @yield('content')


<script>
    let serch = document.getElementById('search')
    let search_close = document.getElementById('search_close')

    function serchseting() {
        serch.classList.toggle('h-80')
        serch.classList.toggle('h-0')
        search_close.classList.toggle('invisible')
        search_close.classList.toggle('opacity-0')


    }
</script>

<script src="{{asset('assets/js/custom.js')}}"></script>
<script src="{{asset('assets/js/main.js')}}"></script>
<script src="{{asset('assets/js/home.js')}}"></script>
<script src="{{asset('assets/js/cart.js')}}"></script>