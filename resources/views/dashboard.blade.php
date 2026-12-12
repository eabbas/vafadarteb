<!DOCTYPE html>
<html lang="fa" dir='rtl'>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/index.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/jadit.css')}}">
    <script src="{{asset('assets/js/jadit.js')}}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/MultiSelect.css') }}" type="text/css">
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        let orderBasket = document.getElementById('orderBasket')
        let localProducts = JSON.parse(localStorage.getItem('products'))
        let localPacks = JSON.parse(localStorage.getItem('packs'))
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>
    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ===== پالت رنگی مترونیک ===== */
        :root {
            --metronic-sidebar: #0D0E12;
            --metronic-bg-content: #FCFCFC;
            --metronic-bg-form: #FFFFFF;
            --metronic-shadow-form: #F5F5F5;
            --metronic-border: #DBDFE9;
            --metronic-text: #9A9CAE;
            --metronic-primary: #FFFFFF;
            --metronic-primary-dark: #0a6fd6;
            --metronic-primary-light: #4a9fff;

            --shadow-sm: 0 2px 8px rgba(27, 132, 255, 0.06);
            --shadow-md: 0 4px 20px rgba(27, 132, 255, 0.10);
            --shadow-lg: 0 8px 40px rgba(27, 132, 255, 0.14);
            --shadow-xl: 0 12px 60px rgba(27, 132, 255, 0.18);
        }

        body {
            background: var(--metronic-bg-content);
            min-height: 100vh;
        }

        .transition-all {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== کارت‌ها ===== */
        .stat-card {
            transition: all 0.3s ease;
            border-right: 4px solid transparent;
            background: var(--metronic-bg-form);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card.blue {
            border-right-color: var(--metronic-primary);
            background: linear-gradient(135deg, var(--metronic-bg-form), var(--metronic-shadow-form));
        }

        .stat-card.green {
            border-right-color: #059669;
            background: linear-gradient(135deg, var(--metronic-bg-form), var(--metronic-shadow-form));
        }

        .stat-card.sky {
            border-right-color: var(--metronic-primary-light);
            background: linear-gradient(135deg, var(--metronic-bg-form), var(--metronic-shadow-form));
        }

        .stat-card.aqua {
            border-right-color: #7dd3fc;
            background: linear-gradient(135deg, var(--metronic-bg-form), var(--metronic-shadow-form));
        }

        /* ===== سایدبار ===== */
        .sidebar-link {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .sidebar-link::before {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(to bottom, var(--metronic-primary), var(--metronic-primary-dark));
            transform: scaleY(0);
            transition: transform 0.3s ease;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-link:hover::before,
        .sidebar-link.active::before {
            transform: translateX(100%);
        }

        .sidebar-link.active {
            background: rgba(27, 132, 255, 0.08);
            color: var(--metronic-primary);
        }

        .sidebar-link:hover:not(.active) {
            background: rgba(27, 132, 255, 0.04);
        }

        /* ===== منو آیتم‌ها ===== */
        .menu-item {
            background: var(--metronic-bg-form);
            border-radius: 14px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .menu-item:hover {
            box-shadow: var(--shadow-md);
            transform: translateX(-4px);
        }

        .menu-item.active {
            background: rgba(27, 132, 255, 0.05);
            box-shadow: var(--shadow-md);
        }

        /* ===== زیرمنو ===== */
        /* .sub-menu-item {
            transition: all 0.25s ease;
            padding: 6px 12px;
        } */

        /* ===== اصلاح هاور متن ===== */
        /* .sub-menu-item a {
            transition: color 0.3s ease;
        } */

        /* .sub-menu-item a:hover {
            color: var(--metronic-primary) ;
            background: transparent !important;
        } */

        /* .element a {
            transition: color 0.3s ease;
        } */

        /* .element a:hover {
            color: var(--metronic-primary);
            background: transparent !important;
        } */

        /* .sub-menu-item:hover {
            background: transparent !important;
            transform: none !important;
            box-shadow: none !important;
        } */

        /* .mt-6 a:hover {
            background: transparent !important;
            color: #dc2626 !important;
        } */

        /* ===== هدر ===== */
        .header-gradient {
            background: linear-gradient(135deg, var(--metronic-bg-form), var(--metronic-bg-content));
            box-shadow: 0 4px 30px rgba(27, 132, 255, 0.06);
        }

        /* ===== دکمه‌ها ===== */
        .btn-soft {
            background: var(--metronic-bg-form);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .btn-soft:hover {
            background: var(--metronic-primary);
            color: var(--metronic-bg-form);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .btn-soft-green {
            background: var(--metronic-bg-form);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .btn-soft-green:hover {
            background: #059669;
            color: var(--metronic-bg-form);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        /* ===== جستجو ===== */
        .search-box {
            background: var(--metronic-bg-form);
            border-radius: 14px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            box-shadow: var(--shadow-md);
            transform: scale(1.01);
        }

        .search-box input {
            background: transparent;
        }

        /* ===== بخش‌ها ===== */
        .section-divider {
            background: linear-gradient(to right, transparent, var(--metronic-border), transparent);
            height: 2px;
            border: none;
            margin: 20px 0;
            opacity: 0.3;
        }

        .section-title {
            color: var(--metronic-text);
            font-weight: 700;
            position: relative;
            padding-right: 16px;
        }

        .section-title::before {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: linear-gradient(to bottom, var(--metronic-primary), var(--metronic-primary-dark));
            border-radius: 4px;
        }

        /* ===== اوورلی ===== */
        .overlay-bg {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
        }

        /* ===== اسکرول ===== */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--metronic-bg-content);
        }

        ::-webkit-scrollbar-thumb {
            /* background: linear-gradient(to bottom, var(--metronic-primary), var(--metronic-primary-dark)); */
            background-color: var(--metronic-primary-dark);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--metronic-primary);
        }

        .section-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* ===== ریسپانسیو ===== */
        @media (max-width: 1024px) {
            /* .sidebar {
                transform: translateX(100%);
                position: fixed;
                top: 0;
                right: 0;
                height: 100vh;
                z-index: 1000;
                width: 280px;
                transition: transform 0.3s ease;
                background: white !important;
                box-shadow: var(--shadow-xl);
            } */

            /* .sidebar.open {
                transform: translateX(0);
            } */

            .overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(4px);
                z-index: 998;
            }

            .overlay.active {
                display: block;
            }
        }

        @media (min-width: 1024px) {
            /* .sidebar {
                transform: translateX(0) !important;
                position: sticky !important;
                top: 0;
                height: 100vh;
                background: #101627 !important;
                box-shadow: var(--shadow-md);
            } */

            .mobile-menu-btn {
                display: none !important;
            }
        }

        /* ===== لوگو ===== */
        .logo-gradient {
            background: linear-gradient(135deg, var(--metronic-primary), var(--metronic-primary-dark), var(--metronic-primary-light));
            box-shadow: 0 4px 20px rgba(27, 132, 255, 0.25);
        }

        /* ===== فوتر ===== */
        .footer-divider {
            background: linear-gradient(to right, transparent, var(--metronic-border), transparent);
            height: 2px;
            border: none;
            opacity: 0.2;
        }

        /* ===== هدر پروفایل ===== */
        .avatar-gradient {
            background: linear-gradient(135deg, var(--metronic-primary), var(--metronic-primary-dark));
            box-shadow: 0 4px 20px rgba(27, 132, 255, 0.20);
        }

        .badge-dot {
            background: linear-gradient(135deg, #dc2626, #f87171);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
        }

        /* ===== منو باز شده ===== */
        .menu-open {
            background: rgba(27, 132, 255, 0.04);
            border-radius: 14px;
        }

        /* ===== آیتم‌های منو ===== */
        .nav-item {
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            background: var(--metronic-bg-form);
            box-shadow: var(--shadow-sm);
        }

        .nav-item.active {
            background: var(--metronic-bg-form);
            box-shadow: var(--shadow-md);
        }

        /* ===== منوهای سایدبار ===== */
        .sidebar-menu-item {
            background: var(--metronic-bg-form);
            border-radius: 14px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .sidebar-menu-item:hover {
            box-shadow: var(--shadow-md);
            transform: translateX(-4px);
        }

        .sidebar-menu-item.active {
            background: rgba(27, 132, 255, 0.04);
            box-shadow: var(--shadow-md);
        }

        .menu-icon-blue {
            color: var(--metronic-primary);
        }

        .menu-icon-green {
            color: #059669;
        }

        .menu-icon-sky {
            color: var(--metronic-primary-light);
        }

        .menu-icon-aqua {
            color: #7dd3fc;
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="w-12/12 flex min-h-screen transition-all">

        <!-- ===== اوورلی ===== -->
        <!-- <div id="overlay" class="overlay" onclick="closeSidebar()"></div> -->

        <!-- ============================================================ -->
        <!-- ===== سایدبار ===== -->
        <!-- ============================================================ -->
        <div class="w-full h-dvh bg-[#142033]/40 backdrop-blur-sm fixed top-0 right-0 z-6 invisible opacity-0 transition_normal" id="sidebar_close" onclick="menuSidebar('close')"></div>

        <aside id="sidebar" class="xl:w-21/100 lg:w-25/100 md:w-40/100 sm:w-1/2 w-80/100 sidebar lg:sticky fixed top-0 right-0 h-dvh bg-[#101727] max-lg:bg-white shadow-xl z-999 overflow-y-auto max-lg:translate-x-full transition_normal">

            <!-- لوگو -->
            <div class="flex flex-col items-center gap-2 px-6 pt-6 pb-4 sticky top-0 z-2 bg-[#101727] max-lg:bg-white">
                <div class="w-full flex items-center gap-3 mb-2">
                    <div class="w-11 h-11 rounded-2xl bg-(--primary_color)/70 flex items-center justify-center text-white text-xl shadow-lg shadow-[#1B84FF]/25">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white max-lg:text-[#142033]">وفادار طب</h1>
                        <p class="text-xs text-[#9A9CAE] max-lg:text-[#142033]">تجهیزات پزشکی و طبی</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 max-lg:fill-gray-600 fill-gray-300 absolute top-6 left-6" onclick="menuSidebar('close')">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
                </svg>
                <!-- <span class="w-11/12 mx-auto h-[1px] bg-[#28303D]"></span> -->
            </div>

            <!-- منو -->
            <nav class="px-4 py-6 flex flex-col gap-2">
                <a href="{{url('/')}}" class="w-full text-sm font-medium text-[#cad5e2] max-lg:text-[#142033] uppercase tracking-wider px-4 py-3 flex gap-2 text-center items-center hover:bg-white/5 hover:text-white transition_normal rounded-xl">
                    <!-- <svg class='w-7 text-white' viewBox="-1.6 -1.6 19.20 19.20" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#fff" stroke-width="0.00016" transform="matrix(1, 0, 0, 1, 0, 0)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.032"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8 0L0 6V8H1V15H4V10H7V15H15V8H16V6L14 4.5V1H11V2.25L8 0ZM9 10H12V13H9V10Z" fill="#18c390"></path> </g></svg> -->
                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5L12 3L21 10.5"></path>
                        <path d="M5 9.5V20C5 20.55 5.45 21 6 21H18C18.55 21 19 20.55 19 20V9.5"></path>
                        <path d="M9 21V14H15V21"></path>
                    </svg>
                    <span>رفتن به خانه</span>
                </a>
                <span class="text-[10px] text-slate-400 max-lg:text-slate-500 font-medium px-4">منوی اصلی</span>
                <a href="{{route('user.profile')}}" class="text-sm font-medium text-[#cad5e2] max-lg:text-[#142033] uppercase tracking-wider px-4 py-3 flex gap-2 text-center items-center hover:bg-white/5 hover:text-white transition_normal rounded-xl">
                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                    </svg>
                    <span>رفتن به پروفایل</span>
                </a>
                <a href="{{route('user.innerDashboard')}}" class="text-sm font-medium text-[#cad5e2] max-lg:text-[#142033] uppercase tracking-wider px-4 py-3 flex gap-2 text-center items-center hover:bg-white/5 hover:text-white transition_normal rounded-xl">
                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="8" height="8" rx="2"></rect>
                        <rect x="13" y="3" width="8" height="5" rx="2"></rect>
                        <rect x="13" y="10" width="8" height="11" rx="2"></rect>
                        <rect x="3" y="13" width="8" height="8" rx="2"></rect>
                    </svg>
                    <span>رفتن به داشبورد</span>
                </a>

                <span class="text-[10px] text-slate-400 max-lg:text-slate-500 font-medium px-4">مدریت محتوا</span>


                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <path d="M336 192c0-79.5-64.5-144-144-144S48 112.5 48 192c0 12.4 4.5 31.6 15.3 57.2c10.5 24.8 25.4 52.2 42.5 79.9c28.5 46.2 61.5 90.8 86.2 122.6c24.8-31.8 57.8-76.4 86.2-122.6c17.1-27.7 32-55.1 42.5-79.9C331.5 223.6 336 204.4 336 192zm48 0c0 87.4-117 243-168.3 307.2c-12.3 15.3-35.1 15.3-47.4 0C117 435 0 279.4 0 192C0 86 86 0 192 0S384 86 384 192zm-160 0a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm-112 0a80 80 0 1 1 160 0 80 80 0 1 1 -160 0z" />
                            </svg>
                            <span>آدرس</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>

                        <a href="{{route('address.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد آدرس جدید</a>
                        <a href="{{route('address.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست آدرس ها</a>

                    </div>
                </div>

                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <path d="M24 0C10.7 0 0 10.7 0 24S10.7 48 24 48H69.5c3.8 0 7.1 2.7 7.9 6.5l51.6 271c6.5 34 36.2 58.5 70.7 58.5H488c13.3 0 24-10.7 24-24s-10.7-24-24-24H199.7c-11.5 0-21.4-8.2-23.6-19.5L170.7 288H459.2c32.6 0 61.1-21.8 69.5-53.3l41-152.3C576.6 57 557.4 32 531.1 32h-411C111 12.8 91.6 0 69.5 0H24zM131.1 80H520.7L482.4 222.2c-2.8 10.5-12.3 17.8-23.2 17.8H161.6L131.1 80zM176 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm336-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z" />
                            </svg>
                            <span>سفارش</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        <a href="{{route('order.userOrders')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal"> لیست سفارشات </a>
                        <a href="{{route('order.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal"> لیست سفارش ها</a>
                    </div>
                </div>


                <!-- =====  محصولات ===== -->
                @can('access',['products'])
                <!-- <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                        <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                            <div class='flex items-center gap-2 text-white text-base font-medium'>
                                <svg class='section-icon fill-red-400' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M256 0c-4.7 0-9.4 1-13.7 3L28.6 82.4C11.4 89.2 0 105.9 0 124.6V387.4c0 18.7 11.4 35.4 28.6 42.2l213.7 79.4c4.3 2 9 3 13.7 3s9.4-1 13.7-3l213.7-79.4C500.6 422.8 512 406.1 512 387.4V124.6c0-18.7-11.4-35.4-28.6-42.2L269.7 3C265.4 1 260.7 0 256 0zM48 152.6l184-68.4v144.4L48 297V152.6zm232-68.4l184 68.4V297l-184-68.4V84.2zM232 472.2L48 403.8V312l184 68.4v91.8zm48 0v-91.8L464 312v91.8l-184 68.4z" />
                                </svg>
                                <span class="text-[#9A9CAE]">محصولات</span>
                            </div>
                            <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                            </svg>
                        </div>
                        <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                            @can('access',['product_create'])
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                                </svg>
                                <a href="{{route('product.create')}}" class="hover:text-white transition-colors font-medium">ایجاد محصول جدید</a>
                            </div>
                            @endcan
                            @can('access',['product_list'])
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                </svg>
                                <a href="{{route('product.list')}}" class="hover:text-white transition-colors font-medium">لیست محصولات</a>
                            </div>
                            @endcan

                        </div>
                    </div> -->








                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                            <svg viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="size-5 stroke-[#cad5e2] max-lg:stroke-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <title />
                                <g fill="none" id="é¡µé¢-1" stroke-width="1">
                                    <g id="å¯¼èˆªå›¾æ ‡" transform="translate(-325.000000, -80.000000)">
                                        <g id="ç¼–ç»„" transform="translate(325.000000, 80.000000)">
                                            <polygon id="è·¯å¾„" points="22 7 12 2 2 7 2 17 12 22 22 17" stroke-width="1.5" />
                                            <line id="è·¯å¾„" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" x1="2" x2="12" y1="7" y2="12" />
                                            <line id="è·¯å¾„" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" x1="12" x2="12" y1="22" y2="12" />
                                            <line id="è·¯å¾„" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" x1="22" x2="12" y1="7" y2="12" />
                                            <line id="è·¯å¾„" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" x1="17" x2="7" y1="4.5" y2="9.5" />
                                        </g>
                                    </g>
                                </g>
                            </svg>
                            <span>محصولات</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['product_create'])
                        <a href="{{route('product.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد محصول جدید</a>
                        @endcan
                        @can('access',['product_list'])
                        <a href="{{route('product.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست محصولات</a>
                        @endcan
                    </div>
                </div>
                @endcan

                <!-- =====  کد تخفیف ===== -->
                @can('access',['discuntCode'])
                <!-- <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                        <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                            <div class='flex items-center gap-2 text-white text-base font-medium'>
                                <svg class="w-5 h-5 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3a2 2 0 0 1 0 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 0 1 0-4z" />
                                    <path d="M13 5v2" />
                                    <path d="M13 17v2" />
                                    <path d="M13 11v2" />
                                </svg>
                                <span class="text-[#9A9CAE]">کد تخفیف</span>
                            </div>
                            <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                            </svg>
                        </div>
                        <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                            @can('access',['discuntCode_create'])
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                                </svg>
                                <a href="{{route('discuntCode.create')}}" class="hover:text-white transition-colors font-medium">ایجاد کد تخفیف جدید</a>
                            </div>
                            @endcan
                            @can('access',['products_list'])
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                </svg>
                                <a href="{{route('discuntCode.list')}}" class="hover:text-white transition-colors font-medium">لیست کد تخفیف</a>
                            </div>
                            @endcan
                        </div>
                    </div> -->

                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <path d="M24 0C10.7 0 0 10.7 0 24S10.7 48 24 48H69.5c3.8 0 7.1 2.7 7.9 6.5l51.6 271c6.5 34 36.2 58.5 70.7 58.5H488c13.3 0 24-10.7 24-24s-10.7-24-24-24H199.7c-11.5 0-21.4-8.2-23.6-19.5L170.7 288H459.2c32.6 0 61.1-21.8 69.5-53.3l41-152.3C576.6 57 557.4 32 531.1 32h-411C111 12.8 91.6 0 69.5 0H24zM131.1 80H520.7L482.4 222.2c-2.8 10.5-12.3 17.8-23.2 17.8H161.6L131.1 80zM176 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm336-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z" />
                            </svg>
                            <span>کد تخفیف</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['discuntCode_create'])
                        <a href="{{route('discuntCode.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد کد تخفیف جدید</a>
                        @endcan
                        @can('access',['products_list'])
                        <a href="{{route('discuntCode.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست کد تخفیف</a>
                        @endcan
                    </div>
                </div>
                @endcan

                <!-- =====  دسته بندی ها ===== -->
                @can('access',['categories'])
                <!-- <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                        <div class='flex items-center gap-2 text-white text-base font-medium'>
                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#059669">
                                <path d="M184.1 59.8c-7.7-9.4-19.5-11.7-29.9-5.4L8.6 132.8c-8 5.1-13.3 14.3-13.3 24.5v198.2c0 10.2 5.3 19.4 13.3 24.5l145.6 78.3c10.4 6.3 22.2 3.9 29.9-5.4L306.7 256 184.1 59.8zM344 349.8L366.5 304H472V208H366.5L344 162.2 472 80V48H344.4L296 16 247.6 48H128v32h64.4L344 128v221.8zM306.7 256L418.5 460.2c7.7 9.4 19.5 11.7 29.9 5.4l145.6-78.3c8-5.1 13.3-14.3 13.3-24.5V164.5c0-10.2-5.3-19.4-13.3-24.5L448.4 61.8c-10.4-6.3-22.2-3.9-29.9 5.4L306.7 256z" />
                            </svg>
                            <span class="text-[#9A9CAE]">دسته بندی ها</span>
                        </div>
                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['category_create'])
                        <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                            <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                            </svg>
                            <a href="{{route('category.create')}}" class="hover:text-white transition-colors font-medium">ایجاد دسته بندی جدید</a>
                        </div>
                        @endcan
                        @can('access',['category_list'])
                        <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                            <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                            </svg>
                            <a href="{{route('category.list')}}" class="hover:text-white transition-colors font-medium">لیست دسته بندی ها</a>
                        </div>
                        @endcan
                    </div>
                </div> -->

                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                            <svg viewBox="0 0 24 24" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal"> fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="8" height="8" rx="2"></rect>
                                <rect x="13" y="3" width="8" height="5" rx="2"></rect>
                                <rect x="13" y="10" width="8" height="11" rx="2"></rect>
                                <rect x="3" y="13" width="8" height="8" rx="2"></rect>
                            </svg>
                            <span>دسته بندی ها</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['category_create'])
                        <a href="{{route('category.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد دسته بندی جدید</a>
                        @endcan
                        @can('access',['category_list'])
                        <a href="{{route('category.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست دسته بندی ها</a>
                        @endcan
                    </div>
                </div>
                @endcan
                <!-- =====  برند ===== -->
                @can('access',['brands'])


                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <path d="M197.5 32c17 0 33.3 6.7 45.3 18.7l176 176c25 25 25 65.5 0 90.5L285.3 450.7c-25 25-65.5 25-90.5 0l-176-176C6.7 262.7 0 246.5 0 229.5V80C0 53.5 21.5 32 48 32H197.5zM48 229.5c0 4.2 1.7 8.3 4.7 11.3l176 176c6.2 6.2 16.4 6.2 22.6 0L384.8 283.3c6.2-6.2 6.2-16.4 0-22.6l-176-176c-3-3-7.1-4.7-11.3-4.7H48V229.5zM112 112a32 32 0 1 1 0 64 32 32 0 1 1 0-64z" />
                            </svg>
                            <span>برند</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['brand_create'])
                        <a href="{{route('brand.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد برند جدید</a>
                        @endcan
                        @can('access',['brand_list'])
                        <a href="{{route('brand.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست برند</a>
                        @endcan
                    </div>
                </div>
                @endcan
                <!-- =====  تنظیمات ===== -->
                @can('access',['setting'])


                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <path d="M256 0c17 0 33.6 1.7 49.8 4.8c7.9 1.5 21.8 6.1 29.4 20.1c2 3.7 3.6 7.6 4.6 11.8l9.3 38.5C350.5 81 360.3 86.7 366 85l38-11.2c4-1.2 8.1-1.8 12.2-1.9c16.1-.5 27 9.4 32.3 15.4c22.1 25.1 39.1 54.6 49.9 86.3c2.6 7.6 5.6 21.8-2.7 35.4c-2.2 3.6-4.9 7-8 10L459 246.3c-4.2 4-4.2 15.5 0 19.5l28.7 27.3c3.1 3 5.8 6.4 8 10c8.2 13.6 5.2 27.8 2.7 35.4c-10.8 31.7-27.8 61.1-49.9 86.3c-5.3 6-16.3 15.9-32.3 15.4c-4.1-.1-8.2-.8-12.2-1.9L366 427c-5.7-1.7-15.5 4-16.9 9.8l-9.3 38.5c-1 4.2-2.6 8.2-4.6 11.8c-7.7 14-21.6 18.5-29.4 20.1C289.6 510.3 273 512 256 512s-33.6-1.7-49.8-4.8c-7.9-1.5-21.8-6.1-29.4-20.1c-2-3.7-3.6-7.6-4.6-11.8l-9.3-38.5c-1.4-5.8-11.2-11.5-16.9-9.8l-38 11.2c-4 1.2-8.1 1.8-12.2 1.9c-16.1 .5-27-9.4-32.3-15.4c-22-25.1-39.1-54.6-49.9-86.3c-2.6-7.6-5.6-21.8 2.7-35.4c2.2-3.6 4.9-7 8-10L53 265.7c4.2-4 4.2-15.5 0-19.5L24.2 218.9c-3.1-3-5.8-6.4-8-10C8 195.3 11 181.1 13.6 173.6c10.8-31.7 27.8-61.1 49.9-86.3c5.3-6 16.3-15.9 32.3-15.4c4.1 .1 8.2 .8 12.2 1.9L146 85c5.7 1.7 15.5-4 16.9-9.8l9.3-38.5c1-4.2 2.6-8.2 4.6-11.8c7.7-14 21.6-18.5 29.4-20.1C222.4 1.7 239 0 256 0zM218.1 51.4l-8.5 35.1c-7.8 32.3-45.3 53.9-77.2 44.6L97.9 120.9c-16.5 19.3-29.5 41.7-38 65.7l26.2 24.9c24 22.8 24 66.2 0 89L59.9 325.4c8.5 24 21.5 46.4 38 65.7l34.6-10.2c31.8-9.4 69.4 12.3 77.2 44.6l8.5 35.1c24.6 4.5 51.3 4.5 75.9 0l8.5-35.1c7.8-32.3 45.3-53.9 77.2-44.6l34.6 10.2c16.5-19.3 29.5-41.7 38-65.7l-26.2-24.9c-24-22.8-24-66.2 0-89l26.2-24.9c-8.5-24-21.5-46.4-38-65.7l-34.6 10.2c-31.8 9.4-69.4-12.3-77.2-44.6l-8.5-35.1c-24.6-4.5-51.3-4.5-75.9 0zM208 256a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm48 96a96 96 0 1 1 0-192 96 96 0 1 1 0 192z" />
                            </svg>
                            <span>تنظیمات</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['logo'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>لوگو</span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                <a href="{{route('logo.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">تغییر لوگو</a>
                            </div>
                        </div>
                        @endcan

                        @can('access',['hero_create'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>هیرو</span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['hero_create'])
                                <a href="{{route('hero.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد هیرو</a>
                                @endcan
                                @can('access',['hero_list'])
                                <a href="{{route('hero.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست هیرو</a>
                                @endcan
                            </div>
                        </div>
                        @endcan

                        @can('access',['supportInfo_create'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>اطلاعات پشتیبان</span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['supportInfo_create'])
                                <a href="{{route('support_information.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد اطلاعات</a>
                                @endcan
                                @can('access',['supportInfo_list'])
                                <a href="{{route('support_information.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست اطلاعات</a>
                                @endcan
                            </div>
                        </div>
                        @endcan

                        @can('access',['advertisment_create'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>تبلیغات</span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                <a href="{{route('advertisement.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ثبت تبلیغ</a>
                            </div>
                        </div>
                        @endcan

                        @can('access',['product_label'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>محصولات چند حالتی </span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                <a href="{{route('product_label.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ثبت محصولات</a>
                            </div>
                        </div>
                        @endcan

                        @can('access',['staticUser_create'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>نظرات دستی</span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['staticUser_create'])
                                <a href="{{route('staticUser.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ثبت نظر</a>
                                @endcan
                                @can('access',['staticUser_list'])
                                <a href="{{route('staticUser.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست نظر</a>
                                @endcan
                            </div>
                        </div>
                        @endcan

                        @can('access',['banner'])
                        <div class='element flex flex-col items-center gap-2 pr-5'>
                            <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                                <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                                    <span>بنر</span>
                                </div>
                                <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                <a href="{{route('advertisement.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ثبت بنر</a>
                            </div>
                        </div>
                        @endcan
                    </div>
                </div>
                @endcan

                <!-- =====  کاربر ===== -->
                @can('access',['users'])
                <!-- <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                        <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                            <div class='flex items-center gap-2 text-white text-base font-medium'>
                                <svg class='section-icon w-7' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="#059669">
                                    <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z" />
                                </svg>
                                <span class="text-[#9A9CAE]">کاربر</span>
                            </div>
                            <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                            </svg>
                        </div>
                        <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                            @can('access',['user_create'])
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                                </svg>
                                <a href="{{route('user.create')}}" class="hover:text-white transition-colors font-medium">ایجاد کاربر جدید</a>
                            </div>
                            @endcan
                            @can('access',['user_list'])
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                </svg>
                                <a href="{{route('user.list')}}" class="hover:text-white transition-colors font-medium">لیست کاربر</a>
                            </div>
                            @endcan
                            @can('access',['roles'])
                            <div class="w-full border-t border-[#DBDFE9] my-2"></div>
                            <span class='text-xs font-semibold text-[#1B84FF] text-start mt-1'>نقش</span>
                            @can('access',['role_create'])
                            <div class='w-12/12 justify-start text-white mr-3 flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                                </svg>
                                <a href="{{route('role.create')}}" class="hover:text-white transition-colors font-medium">ایجاد نقش</a>
                            </div>
                            @endcan
                            @can('access',['role_list'])
                            <div class='w-12/12 justify-start text-white mr-3 flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                </svg>
                                <a href="{{route('role.list')}}" class="hover:text-white transition-colors font-medium">لیست نقش ها</a>
                            </div>
                            @endcan
                            @endcan
                        </div>
                    </div> -->

                <div class='element flex flex-col items-center gap-2'>
                    <div class='flex w-full justify-between items-center px-4 py-3 text-center cursor-pointer hover:bg-white/5 hover:text-white transition_normal rounded-xl group'>
                        <div class='flex items-center gap-2 text-[#cad5e2] max-lg:text-[#142033] text-sm font-medium group-hover:text-white transition_normal'>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-5 fill-[#cad5e2] max-lg:fill-[#142033] hover:bg-white/5 hover:text-white transition_normal">
                                <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                            </svg>
                            <span>کاربر</span>
                        </div>
                        <svg class='size-4 fill-[#cad5e2] max-lg:fill-[#142033] group-hover:fill-white transition_normal rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z" />
                        </svg>
                    </div>
                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                        @can('access',['user_create'])
                        <a href="{{route('user.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجا کاربر جدید</a>
                        @endcan
                        @can('access',['user_list'])
                        <a href="{{route('user.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست کاربر</a>
                        @endcan
                        @can('access',['roles'])
                        <span class="w-full text-[#cad5e2] max-lg:text-[#142033] text-sm text-start px-4 py-3">نقش</span>
                        @can('access',['role_create'])
                        <a href="{{route('role.create')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">ایجاد نقش</a>
                        @endcan
                        @can('access',['role_list'])
                        <a href="{{route('role.list')}}" class="font-medium pr-9 w-12/12 justify-start flex py-2 text-xs text-slate-400 max-lg:text-slate-500 hover:bg-white/5 hover:text-white rounded-lg transition_normal">لیست نقش</a>
                        @endcan
                        @endcan
                    </div>
                </div>
                @endcan

                <!-- ===== دکمه خروج ===== -->
                <div class="mt-6 pt-4 border-t border-[#28303D]">
                    <a href="{{ route('user.logOut')}}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 shadow-sm text-[#dc2626] hover:text-[#ff4444] transition-all">
                        <svg class='size-5 fill-[#dc2626]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z" />
                        </svg>
                        <span class="font-medium">خروج از حساب</span>
                    </a>
                </div>

            </nav>
        </aside>

        <!-- ============================================================ -->
        <!-- =====  اصلی ===== -->
        <!-- ============================================================ -->
        <main class="main-content xl:w-79/100 lg:w-75/100 w-full transition-all bg-[#FCFCFC]">

            <!-- ===== هدر ===== -->
            <header dir="rtl" class="sticky top-0 z-2 w-full  float-left bg-white/95 backdrop-blur-xl border-b border-slate-100">

                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">

                    <div class="min-h-[78px] flex items-center justify-between gap-4">


                        <button type="button" onclick="menuSidebar('open')" id="menuBlockliet" aria-label="باز کردن منو" class="lg:hidden size-10 rounded-xl flex flex-col items-center justify-center gap-[5px] border border-slate-200 bg-white hover:border-(--primary_color) hover:bg-orange-50 transition-all duration-200">
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                                         transition-all duration-300"></span>
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                                         transition-all duration-300"></span>
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                                         transition-all duration-300"></span>
                        </button>

                        <!-- <div class="w-full flex items-center lg:justify-between gap-3 lg:gap-9 shrink-0"> -->







                        <!-- <nav class="hidden lg:flex items-center gap-7"> -->

                        <!-- <a href="{{url('/')}}" class="relative py-3 text-sm font-bold transition-colors
                        text-[#142033] hover:text-(--primary_color)">

                                    خانه

                                </a> -->
                        <!-- 
                                <a href="" class="py-3 text-sm font-medium transition-colors
                        text-slate-600 hover:text-(--primary_color)">
                                    درباره ما
                                </a>

                                <a href="" class="py-3 text-sm font-medium transition-colors
                        text-slate-600 hover:text-(--primary_color)">
                                    ارتباط با ما
                                </a> -->

                        <!-- </nav> -->

                        <!-- </div> -->

                        <a href="{{url('/')}}" class="flex lg:hidden items-center shrink-0 pr-10">
                            <img src="{{asset('assets/img/logo/IMG_20260730_170917_821.jpg')}}" alt="وفادارطب" class="w-[85px] sm:w-[120px] max-h-[55px] object-contain">
                        </a>

                        <form action="https://rinso.ir/search" method="GET" dir="rtl" class="hidden md:flex flex-1 max-w-[420px] mx-4">

                            <div class="group w-full h-[46px] flex items-center gap-3 px-4 rounded-2xl bg-slate-50 border border-slate-100 hover:border-slate-200 focus-within:bg-white focus-within:border-(--primary_color) focus-within:shadow-[0_0_0_4px_rgb(16 224 120 / 8%)] transition-all duration-200">

                                <svg viewBox="0 0 24 24" class="sm:size-5 size-4 shrink-0 text-slate-400 max-lg:text-slate-500 group-focus-within:text-(--primary_color)" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>

                                <input type="text" name="search" dir="rtl" value="" placeholder="دنبال چه چیزی می‌گردی؟" class="w-full min-w-0 bg-transparent outline-none
                            xl:text-sm text-xs text-[#142033]
                            placeholder:text-slate-400 max-lg:text-slate-500">

                                <button type="submit" class="xl:text-xs text-[10px] font-bold text-(--primary_color)
                            hover:text-[#142033] transition-colors shrink-0">
                                    جستجو
                                </button>

                            </div>
                        </form>



                        <div class="flex items-center gap-2 shrink-0">


                            <button type="button" onclick="searchPopup('open')" aria-label="جستجو" class="md:hidden size-10 rounded-xl flex items-center
                        justify-center bg-slate-50 border border-slate-100
                        hover:border-orange-200 hover:bg-orange-50
                        transition-all duration-200">

                                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>

                            </button>




                            <div class="relative group">

                                <button type="button" class="flex items-center gap-2 p-1.5
                                rounded-xl border border-transparent
                                hover:border-slate-200 hover:bg-slate-50
                                transition-all duration-200">

                                    <!-- <img src="https://rinso.ir/storage/images/1794659406_me.jpg" class="size-9 rounded-xl object-cover" alt="پروفایل"> -->

                                    @if(Auth::user()->path!=null)
                                    <img src="{{asset('storage/user_medias/'. Auth::user()->path)}}" class="size-9 rounded-xl object-cover" alt="پروفایل">
                                    @else
                                    <img src="{{asset('assets/img/user.jfif')}}" class="size-9 rounded-xl object-cover" alt="پروفایل">
                                    @endif
                                    <div class="hidden sm:block text-right">
                                        <span class="block text-xs font-bold text-[#142033]">
                                            {{Auth::user()->name}} {{Auth::user()->family}}
                                        </span>
                                        <span class="block text-[10px] text-slate-400 max-lg:text-slate-500 mt-1">
                                            {{Auth::user()->roles[0]->fa_title}}
                                        </span>
                                    </div>

                                    <svg viewBox="0 0 24 24" class="hidden sm:block size-4 text-slate-400 max-lg:text-slate-500
                                    transition-transform duration-200
                                    group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="m7 10 5 5 5-5"></path>
                                    </svg>

                                </button>



                                <div class="invisible opacity-0 translate-y-2 pointer-events-none group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto group-focus-within:visible group-focus-within:opacity-100 group-focus-within:translate-y-0 group-focus-within:pointer-events-auto transition-all duration-200 absolute left-0 top-full pt-3 w-[250px] z-50">

                                    <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_15px_45px_rgba(20,32,51,0.12)] p-3">

                                        <div class="px-3 py-3 border-b border-slate-100">
                                            <p class="text-sm font-bold text-[#142033]">
                                                {{Auth::user()->name}} {{Auth::user()->family}}
                                            </p>
                                            <p class="text-xs text-slate-400 max-lg:text-slate-500 mt-1">
                                                خوش آمدی!
                                            </p>
                                        </div>

                                        <a href="{{url('/')}}" class="flex items-center gap-3 p-3 mt-2
                                     text-slate-600                                         rounded-xl text-sm
                                        hover:bg-orange-50 hover:text-(--primary_color)
                                        transition-colors">
                                            خانه
                                        </a>

                                        <a href="{{route('user.profile')}}" class="flex items-center gap-3 p-3 mt-2
                                     text-slate-600                                         rounded-xl text-sm
                                        hover:bg-orange-50 hover:text-(--primary_color)
                                        transition-colors">
                                            پروفایل من
                                        </a>


                                        <div class="border-t border-slate-100 mt-2 pt-2">
                                            <a href="{{route('user.logOut')}}" class="block p-3 rounded-xl text-sm
                                            text-rose-500 hover:bg-rose-50
                                            transition-colors">
                                                خروج از حساب کاربری
                                            </a>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div class="relative group hidden">
                                <div class="flex items-center gap-2 sm:gap-3 pr-2 sm:pr-4" onclick="dashboard_profile_drap_down('open')">
                                    <div class="text-left">
                                        <p class="text-xs sm:text-sm font-bold text-white"> {{Auth::user()->name}} {{Auth::user()->family}} </p>
                                        <p class="text-[10px] sm:text-xs text-[#d7daf7]"> {{Auth::user()->roles[0]->fa_title}} </p>
                                    </div>
                                    <div id="header_avatar" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full avatar-gradient flex items-center justify-center text-white font-bold shadow-lg shadow-[#1B84FF]/25 cursor-pointer hover:scale-105 transition-all text-sm sm:text-base overflow-hidden p-1">

                                    </div>
                                </div>
                                <div class="w-full h-dvh fixed top-0 right-0 hidden z-2" id="dashboard_profile_drap_down_item_close" onclick="dashboard_profile_drap_down('close')"></div>
                                <div class="sm:w-60 w-42 max-h-0 bg-white absolute top-12 left-0 overflow-y-hidden group-hover:max-h-50 group-hover:border border-zinc-200 shadow-xl shadow-zinc-200 transition_normal z-3 flex flex-col gap-2 items-center group-hover:p-2 rounded-xl" id="dashboard_profile_drap_down_item">

                                    <a href="{{url('/')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 hover:bg-(--product) active:bg-(--product) flex gap-2 items-center rounded-xl transition_normal">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-4 max-sm:size-3">
                                                <path d="M272.5 5.7c9-7.6 22.1-7.6 31.1 0l264 224c10.1 8.6 11.4 23.7 2.8 33.8s-23.7 11.3-33.8 2.8L512 245.5V432c0 44.2-35.8 80-80 80H144c-44.2 0-80-35.8-80-80V245.5L39.5 266.3c-10.1 8.6-25.3 7.3-33.8-2.8s-7.3-25.3 2.8-33.8l264-224zM288 55.5L112 204.8V432c0 17.7 14.3 32 32 32h48V312c0-22.1 17.9-40 40-40H344c22.1 0 40 17.9 40 40V464h48c17.7 0 32-14.3 32-32V204.8L288 55.5zM240 464h96V320H240V464z" />
                                            </svg>
                                        </div>
                                        <span class="text-nowrap text-zinc-700 max-sm:text-xs">خانه</span>
                                    </a>
                                    <a href="{{route('user.profile')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 hover:bg-(--product) active:bg-(--product) flex gap-2 items-center rounded-xl transition_normal">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-4 max-sm:size-3">
                                                <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                                            </svg>
                                        </div>
                                        <span class="text-nowrap text-zinc-700 max-sm:text-xs">پروفایل</span>
                                    </a>
                                    <a href="{{route('user.logOut')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 flex gap-2 items-center rounded-xl hover:bg-red-100/30 active:bg-red-100/30 transition_normal">
                                        <div>
                                            <svg class="size-4 max-sm:size-3 fill-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-nowrap text-red-500 max-sm:text-xs">خروج از حساب کاربری</span>
                                    </a>

                                </div>
                            </div>


                        </div>

                    </div>
                </div>



                <div id="searchP" dir="rtl" onclick="if(event.target === this) searchPopup('close')" class="fixed inset-0 z-[99999] invisible opacity-0 bg-[#142033]/40 backdrop-blur-sm transition-all duration-300">

                    <div id="searchSection" class="w-full bg-white rounded-b-[28px] shadow-[0_15px_50px_rgba(20,32,51,0.15)] -translate-y-full transition-transform duration-300">

                        <div class="max-w-2xl mx-auto p-5 sm:p-7">

                            <div class="flex items-center justify-between mb-6">

                                <div>
                                    <h3 class="text-lg font-bold text-[#142033]">
                                        جستجو در رینسو
                                    </h3>

                                    <p class="text-xs text-slate-400 max-lg:text-slate-500 mt-1">
                                        سریع‌تر به چیزی که می‌خوای برس
                                    </p>
                                </div>

                                <button type="button" onclick="searchPopup('close')" aria-label="بستن جستجو" class="size-9 rounded-xl bg-slate-50 flex items-center justify-center hover:bg-orange-50 transition-colors">

                                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8">
                                        <path d="m18 6-12 12M6 6l12 12"></path>
                                    </svg>

                                </button>

                            </div>

                            <form action="https://rinso.ir/search" method="GET" dir="rtl">

                                <div class="flex items-center gap-3 p-2
                        rounded-2xl border border-slate-200
                        focus-within:border-(--primary_color)
                        focus-within:shadow-[0_0_0_4px_rgba(255,144,24,0.08)]
                        transition-all">

                                    <input type="text" name="search" dir="rtl" value="" placeholder="عبارت مورد نظرت رو بنویس..." class="w-full min-w-0 p-2 bg-transparent
                                outline-none text-sm text-[#142033]
                                placeholder:text-slate-400 max-lg:text-slate-500">

                                    <button type="submit" class="shrink-0 px-5 py-3 rounded-xl
                                bg-(--primary_color) text-white
                                text-sm font-bold
                                hover:bg-[#142033] transition-colors">
                                        جستجو
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>

            </header>

            <!-- ===== محتوای داشبورد ===== -->
            <div class="p-3 lg:p-8">
                <div class="fixed right-1/2 translate-x-1/2 text-center lg:text-start text-xs lg:text-sm lg:translate-x-0 top-4 z-110000 flex items-center gap-3 rounded-xl border border-[#e8dce1] bg-white px-5 py-4 font-bold text-[#ff005d] shadow-xl lg:right-8 lg:top-8 transition-all duration-300 invisible opacity-0" id="message"></div>
                @yield('content')
            </div>

            <!-- ===== فوتر ===== -->
            <div class="px-3 sm:px-5 lg:px-8 pb-4 sm:pb-6 mt-10">
                <div class="footer-divider"></div>
                <div class="text-center text-[10px] sm:text-xs text-[#9A9CAE] pt-4 sm:pt-6">
                    <p>© ۱۴۰۳ تمامی حقوق محفوظ است | وفادار - پنل مدیریت تجهیزات پزشکی</p>
                </div>
            </div>

        </main>


        <div class=" w-full felx justify-center items-center lg:hidden fixed bottom-0 right-0 z-5">

            <div class="w-full relative h-[70px] bg-white rounded-[24px]
                    border border-slate-100
                    shadow-[0_-5px_35px_rgba(20,32,51,0.12)]
                    flex items-center justify-around px-2">


                <a href="https://rinso.ir" id="homeIcon" class="flex-1 h-full flex flex-col items-center
                       justify-center gap-1.5 transition-all">

                    <svg viewBox="0 0 24 24" class="size-[22px]" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"></path>
                    </svg>

                    <span class="text-[10px] font-bold
                    text-slate-400 max-lg:text-slate-500">
                        خانه
                    </span>
                </a>



                <div class="flex-1 h-full flex flex-col items-center
                       justify-center gap-1.5 cursor-pointer">

                    <svg viewBox="0 0 24 24" class="size-[22px]" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"></path>
                    </svg>

                    <span class="text-[10px] font-medium text-slate-400 max-lg:text-slate-500">
                        علاقه‌مندی
                    </span>
                </div>



                <div class="flex-1 h-full flex justify-center relative" onclick="scanQr('open')">

                    <div id="qrIcon" class="absolute -top-[27px] flex flex-col
                           items-center gap-1.5 cursor-pointer">

                        <div class="size-[54px] rounded-[19px]
                                bg-[#FF9018]
                                border-[5px] border-white
                                shadow-[0_5px_15px_rgba(255,144,24,0.35)]
                                flex items-center justify-center
                                transition-all duration-200">

                            <svg viewBox="0 0 24 24" class="size-[23px]" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">

                                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                <path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 20v1"></path>
                            </svg>

                        </div>

                        <span class="text-[10px] font-bold text-[#FF9018]">
                            اسکنر
                        </span>

                    </div>
                </div>



                <div class="flex-1 h-full flex flex-col items-center
                       justify-center gap-1.5 cursor-pointer relative" id="orderLink">


                    <svg viewBox="0 0 24 24" class="size-[22px]" fill="none" stroke="#94A3B8" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 3h12v18l-2-1.5L12 21l-4-1.5L6 21z"></path>
                        <path d="M9 8h6M9 12h6M9 16h3"></path>
                    </svg>

                    <span class="text-[10px] font-medium text-slate-400 max-lg:text-slate-500">
                        سفارشات
                    </span>
                </div>



                <div id="userIcon" class="flex-1 h-full flex flex-col items-center
                       justify-center gap-1.5 relative cursor-pointer">

                    <img src="https://rinso.ir/storage/images/1794659406_me.jpg" class="size-[25px] rounded-full object-cover
                               ring-2 ring-slate-100" alt="پروفایل" onclick="pup_up_profil('open')">

                    <span class="text-[10px] font-medium
                    text-[#FF9018] font-bold">
                        پروفایل
                    </span>





                </div>

            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- ===== Scripts ===== -->
    <!-- ============================================================ -->
    <script>
        // =====================================
        // 1. منو موبایل
        // =====================================
        // function toggleSidebar() {
        //     const sidebar = document.getElementById('sidebar');
        //     const overlay = document.getElementById('overlay');
        //     sidebar.classList.toggle('max-lg:translate-x-full');
        //     // overlay?.classList.toggle('active');
        // }

        // function closeSidebar() {
        //     const sidebar = document.getElementById('sidebar');
        //     const overlay = document.getElementById('overlay');
        //     sidebar?.classList.remove('open');
        //     overlay?.classList.remove('active');
        // }

        // =====================================
        // 2. اکتیو کردن منو
        // =====================================
        // document.querySelectorAll('.sidebar-link').forEach(link => {
        //     link.addEventListener('click', function(e) {
        //         if (!this.getAttribute('href') || this.getAttribute('href') === '#') {
        //             e.preventDefault();
        //         }
        //         document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
        //         this.classList.add('active');
        //         if (window.innerWidth < 1024) {
        //             closeSidebar();
        //         }
        //     });
        // });

        // =====================================
        // 3. ریسایز
        // =====================================
        // window.addEventListener('resize', () => {
        //     if (window.innerWidth >= 1024) {
        //         closeSidebar();
        //     }
        // });


        let sidebar_close = document.getElementById('sidebar_close')
        let sidebar = document.getElementById('sidebar')

        function menuSidebar(state) {
            if (state == 'open') {
                sidebar.classList.remove('max-lg:translate-x-full')
                sidebar_close.classList.remove('invisible')
                sidebar_close.classList.remove('opacity-0')
            }
            if (state == 'close') {
                sidebar.classList.add('max-lg:translate-x-full')
                sidebar_close.classList.add('invisible')
                sidebar_close.classList.add('opacity-0')
            }
        }

        let element = document.querySelectorAll('.element');
        element.forEach((el) => {
            el.children[0].addEventListener('click', () => {
                if (el.children[1].classList.contains('max-h-0')) {
                    el.children[1].classList.remove('max-h-0')
                    el.children[1].classList.add('max-h-[700px]')
                    el.children[0].children[1].classList.remove('rotate-0')
                    el.children[0].children[1].classList.add('rotate-180')
                } else {
                    el.children[1].classList.remove('max-h-[700px]')
                    el.children[1].classList.add('max-h-0')
                    el.children[0].children[1].classList.remove('rotate-180')
                    el.children[0].children[1].classList.add('rotate-0')
                }
            })
        })

        let dashboard_profile_drap_down_item = document.getElementById('dashboard_profile_drap_down_item')
        let dashboard_profile_drap_down_item_close = document.getElementById('dashboard_profile_drap_down_item_close')

        function dashboard_profile_drap_down(item) {
            if (item == 'open') {
                console.log('sdfhskhfsd')
                dashboard_profile_drap_down_item.classList.remove('max-h-0')
                dashboard_profile_drap_down_item.classList.add('max-h-50')
                dashboard_profile_drap_down_item.classList.add('border')
                dashboard_profile_drap_down_item.classList.add('p-2')
                dashboard_profile_drap_down_item_close.classList.remove('hidden')
            }
            if (item == 'close') {
                dashboard_profile_drap_down_item.classList.add('max-h-0')
                dashboard_profile_drap_down_item.classList.remove('max-h-50')
                dashboard_profile_drap_down_item.classList.remove('border')
                dashboard_profile_drap_down_item.classList.remove('p-2')
                dashboard_profile_drap_down_item_close.classList.add('hidden')
            }

        }

        function searchPopup(state) {
            if (state == 'open') {
                searchP.classList.remove('invisible')
                searchP.classList.remove('opacity-0')
                searchSection.classList.remove('-translate-y-full')
            }
            if (state == 'close') {
                searchP.classList.add('invisible')
                searchP.classList.add('opacity-0')
                searchSection.classList.add('-translate-y-full')
            }
        }
    </script>

    @stack('scripts')

</body>

</html>