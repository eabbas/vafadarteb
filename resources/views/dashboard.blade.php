<!DOCTYPE html >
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
            transform: scaleY(1);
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
        .sub-menu-item {
            transition: all 0.25s ease;
            padding: 6px 12px;
        }
        
        /* ===== اصلاح هاور متن ===== */
        .sub-menu-item a {
            transition: color 0.3s ease;
        }
        
        .sub-menu-item a:hover {
            /* color: var(--metronic-primary) ; */
            background: transparent !important;
        }
        
        .element a {
            transition: color 0.3s ease;
        }
        
        .element a:hover {
            color: var(--metronic-primary) ;
            background: transparent !important;
        }
        
        .sub-menu-item:hover {
            background: transparent !important;
            transform: none !important;
            box-shadow: none !important;
        }
        
        .mt-6 a:hover {
            background: transparent !important;
            color: #dc2626 !important;
        }
        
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
            background-color:  var(--metronic-primary-dark);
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
            .sidebar {
                transform: translateX(100%);
                position: fixed;
                top: 0;
                right: 0;
                height: 100vh;
                z-index: 1000;
                width: 280px;
                transition: transform 0.3s ease;
                background: var(--metronic-sidebar) !important;
                box-shadow: var(--shadow-xl);
            }
            .sidebar.open {
                transform: translateX(0);
            }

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
            .sidebar {
                transform: translateX(0) !important;
                position: sticky !important;
                top: 0;
                height: 100vh;
                background: var(--metronic-sidebar) !important;
                box-shadow: var(--shadow-md);
            }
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
        <div id="overlay" class="overlay" onclick="closeSidebar()"></div>

        <!-- ============================================================ -->
        <!-- ===== سایدبار ===== -->
        <!-- ============================================================ -->
        <aside id="sidebar" class="xl:w-21/100 lg:w-25/100 sidebar fixed top-0 right-0 h-full bg-[#0D0E12] shadow-xl transition-all z-999 overflow-y-auto">
            
            <!-- لوگو -->
            <div class="flex items-center gap-3 px-6 py-6 bg-gradient-to-r from-[#0D0E12] to-[#1a1a20]">
                <div class="w-11 h-11 rounded-2xl logo-gradient flex items-center justify-center text-white text-xl shadow-lg shadow-[#1B84FF]/25">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white">وفادار طب</h1>
                    <p class="text-xs text-[#9A9CAE]">تجهیزات پزشکی و طبی</p>
                </div>
            </div>

            <!-- منو -->
            <nav class="px-4 py-6">
                <a href="{{url('/')}}" class="text-md font-semibold text-[#9A9CAE] uppercase tracking-wider px-3 mb-4 flex gap-1 text-center items-center"> 
                    <svg class='w-7' viewBox="-1.6 -1.6 19.20 19.20" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1fd699" stroke-width="0.00016" transform="matrix(1, 0, 0, 1, 0, 0)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.032"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8 0L0 6V8H1V15H4V10H7V15H15V8H16V6L14 4.5V1H11V2.25L8 0ZM9 10H12V13H9V10Z" fill="#18c390"></path> </g></svg>
                    <span>رفتن به خانه</span>
                </a>
                <a href="{{route('user.profile')}}" class="text-md font-semibold text-[#9A9CAE] uppercase tracking-wider px-3 mb-4 flex gap-1 text-center items-center"> 
                    <svg class='section-icon w-7' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="#FFFFFF">
                        <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z"/>
                    </svg>
                    <span>رفتن به پروفایل</span>
                </a>
                <a href="{{route('user.innerDashboard')}}" class="text-md font-semibold text-[#9A9CAE] uppercase tracking-wider px-3 mb-4 flex gap-1 text-center items-center"> 
                    <svg class="section-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"> <defs> <linearGradient id="sectionGrad" gradientUnits="objectBoundingBox" gradientTransform="rotate(77 0.5 0.5)"> <stop offset="0%"   stop-color="rgba(255,0,0,0.7)" /> <stop offset="100%" stop-color="rgba(85,255,0,0.7)" /> </linearGradient> </defs><path fill="url(#sectionGrad)" d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/></svg>
                    <span>رفتن به داشبورد</span>
                </a>


                    <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                        <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                            <div class='flex items-center gap-2 text-white text-base font-medium'>
                               <svg class='section-icon fill-orange-500' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" >
                                <!-- آیکون لوکیشن (Pin) -->
                                <path d="M128 28c-35.3 0-64 28.7-64 64 0 48 64 120 64 120s64-72 64-120c0-35.3-28.7-64-64-64z" stroke="black" stroke-width="10" stroke-linejoin="round"/>
                                <circle cx="128" cy="92" r="20" stroke="black" stroke-width="10"/>
                                </svg>
                                <span class="text-[#9A9CAE]">آدرس</span>
                            </div>
                            <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                            </svg>
                        </div>
                        <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                </svg>
                                <a href="{{route('address.create')}}" class="hover:text-white transition-colors font-medium">ایجاد آدرس جدید</a>
                            </div>
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                </svg>
                                <a href="{{route('address.list')}}" class="hover:text-white transition-colors font-medium">لیست آدرس ها</a>
                            </div>
                        </div>
                    </div>
                    <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                        <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                            <div class='flex items-center gap-2 text-white text-base font-medium'>
                                <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="#1B84FF">
                                    <path d="M0 24C0 10.7 10.7 0 24 0H69.5c22 0 41.5 12.8 50.6 32h411c26.3 0 45.5 25 38.6 50.4l-41 152.3c-8.5 31.4-37 53.3-69.5 53.3H170.7l5.4 28.5c2.2 11.3 12.1 19.5 23.6 19.5H488c13.3 0 24 10.7 24 24s-10.7 24-24 24H199.7c-34.6 0-64.3-24.6-70.7-58.5L77.4 54.5c-.7-3.8-4-6.5-7.9-6.5H24C10.7 48 0 37.3 0 24zM128 464a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm336-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                                </svg>
                                <span class="text-[#9A9CAE]">سفارش</span>
                            </div>
                            <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                            </svg>
                        </div>
                        <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                            <!-- @can('access',['orders']) -->
                                <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                    <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                    </svg>
                                    <a href="{{route('order.list')}}" class="hover:text-white transition-colors font-medium">لیست سفارش ها</a>
                                </div>
                            <!-- @endcan -->
                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                </svg>
                                <a href="{{route('order.userOrders')}}" class="hover:text-white transition-colors font-medium">لیست سفارشات من</a>
                            </div>
                        </div>
                    </div>



                    <!-- =====  محصولات ===== -->
                    @can('access',['products'])
                        <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                            <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                <div class='flex items-center gap-2 text-white text-base font-medium'>
                                <svg class='section-icon fill-red-400' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path d="M256 0c-4.7 0-9.4 1-13.7 3L28.6 82.4C11.4 89.2 0 105.9 0 124.6V387.4c0 18.7 11.4 35.4 28.6 42.2l213.7 79.4c4.3 2 9 3 13.7 3s9.4-1 13.7-3l213.7-79.4C500.6 422.8 512 406.1 512 387.4V124.6c0-18.7-11.4-35.4-28.6-42.2L269.7 3C265.4 1 260.7 0 256 0zM48 152.6l184-68.4v144.4L48 297V152.6zm232-68.4l184 68.4V297l-184-68.4V84.2zM232 472.2L48 403.8V312l184 68.4v91.8zm48 0v-91.8L464 312v91.8l-184 68.4z"/>
                                    </svg>
                                    <span class="text-[#9A9CAE]">محصولات</span>
                                </div>
                                <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['product_create'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                        </svg>
                                        <a href="{{route('product.create')}}" class="hover:text-white transition-colors font-medium">ایجاد محصول جدید</a>
                                    </div>
                                @endcan
                                @can('access',['product_list'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                        </svg>
                                        <a href="{{route('product.list')}}" class="hover:text-white transition-colors font-medium">لیست محصولات</a>
                                    </div>
                                @endcan

                            </div>
                        </div>
                    @endcan

                    <!-- =====  کد تخفیف ===== -->
                    @can('access',['discuntCode'])
                        <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                            <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                <div class='flex items-center gap-2 text-white text-base font-medium'>
                                    <svg class="w-5 h-5 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 10V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3a2 2 0 0 1 0 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 0 1 0-4z"/>
                                        <path d="M13 5v2"/>
                                        <path d="M13 17v2"/>
                                        <path d="M13 11v2"/>
                                    </svg>
                                    <span class="text-[#9A9CAE]">کد تخفیف</span>
                                </div>
                                <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['discuntCode_create'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                        </svg>
                                        <a href="{{route('discuntCode.create')}}" class="hover:text-white transition-colors font-medium">ایجاد کد تخفیف جدید</a>
                                    </div>
                                @endcan
                                @can('access',['products_list'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                        </svg>
                                        <a href="{{route('discuntCode.list')}}" class="hover:text-white transition-colors font-medium">لیست کد تخفیف</a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endcan

                    <!-- =====  دسته بندی ها ===== -->
                    @can('access',['categories'])
                        <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                            <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                <div class='flex items-center gap-2 text-white text-base font-medium'>
                                    <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#059669">
                                        <path d="M184.1 59.8c-7.7-9.4-19.5-11.7-29.9-5.4L8.6 132.8c-8 5.1-13.3 14.3-13.3 24.5v198.2c0 10.2 5.3 19.4 13.3 24.5l145.6 78.3c10.4 6.3 22.2 3.9 29.9-5.4L306.7 256 184.1 59.8zM344 349.8L366.5 304H472V208H366.5L344 162.2 472 80V48H344.4L296 16 247.6 48H128v32h64.4L344 128v221.8zM306.7 256L418.5 460.2c7.7 9.4 19.5 11.7 29.9 5.4l145.6-78.3c8-5.1 13.3-14.3 13.3-24.5V164.5c0-10.2-5.3-19.4-13.3-24.5L448.4 61.8c-10.4-6.3-22.2-3.9-29.9 5.4L306.7 256z"/>
                                    </svg>
                                    <span class="text-[#9A9CAE]">دسته بندی ها</span>
                                </div>
                                <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['category_create'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                        </svg>
                                        <a href="{{route('category.create')}}" class="hover:text-white transition-colors font-medium">ایجاد دسته بندی جدید</a>
                                    </div>
                                @endcan
                                @can('access',['category_list'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                        </svg>
                                        <a href="{{route('category.list')}}" class="hover:text-white transition-colors font-medium">لیست دسته بندی ها</a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endcan
                    <!-- =====  برند ===== -->
                     @can('access',['brands'])
                        <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                            <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                <div class='flex items-center gap-2 text-white text-base font-medium'>
                                    <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                        <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                    </svg>
                                    <span class="text-[#9A9CAE]">برند</span>
                                </div>
                                <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['brand_create'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                        </svg>
                                        <a href="{{route('brand.create')}}" class="hover:text-white transition-colors font-medium">ایجاد برند جدید</a>
                                    </div>
                                @endcan
                                @can('access',['brand_list'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                        </svg>
                                        <a href="{{route('brand.list')}}" class="hover:text-white transition-colors font-medium">لیست برند</a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endcan
                    <!-- =====  تنظیمات ===== -->
                    @can('access',['setting'])
                        <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                            <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                <div class='flex items-center gap-2 text-white text-base font-medium'>
                                    <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                        <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                    </svg>
                                    <span class="text-[#9A9CAE]">تنظیمات</span>
                                </div>
                                <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                </svg>
                            </div>
                            @can('access',['logo'])
                                <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                        <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                                <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                            </svg>
                                            <span class="text-[#9A9CAE]">لوگو</span>
                                        </div>
                                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                        </svg>
                                    </div>
                                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                        <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                            <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                            </svg>
                                            <a href="{{route('logo.create')}}" class="hover:text-white transition-colors font-medium">تغییر لوگو</a>
                                        </div>
                                    </div>
                                </div>
                            @endcan
                            @can('access',['hero_create'])
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                    <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                        <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                            <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                        </svg>
                                        <span class="text-[#9A9CAE]">هیرو</span>
                                    </div>
                                    <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                    </svg>
                                </div>
                                <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                    @can('access',['hero_create'])
                                        <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                            <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                            </svg>
                                            <a href="{{route('hero.create')}}" class="hover:text-white transition-colors font-medium">ایجاد هیرو</a>
                                        </div>
                                    @endcan
                                    @can('access',['hero_list'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                        </svg>
                                        <a href="{{route('hero.list')}}" class="hover:text-white transition-colors font-medium"> لیست هیرو</a>
                                    </div>
                                    @endcan
                                </div>
                                </div>
                            @endcan
                            @can('access',['supportInfo_create'])
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                        <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                                <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                            </svg>
                                            <span class="text-[#9A9CAE]">اطلاعات پشتیبان</span>
                                        </div>
                                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                        </svg>
                                    </div>
                                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                        @can('access',['supportInfo_create'])
                                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                                </svg>
                                                <a href="{{route('support_information.create')}}" class="hover:text-white transition-colors font-medium">ایجاد اطلاعات</a>
                                            </div>
                                        @endcan

                                        @can('access',['supportInfo_list'])
                                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                                </svg>
                                                <a href="{{route('support_information.list')}}" class="hover:text-white transition-colors font-medium"> لیست اطلاعات</a>
                                            </div>
                                        @endcan

                                    </div>
                                </div>
                            @endcan
                            @can('access',['advertisment_create'])
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                        <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                                <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                            </svg>
                                            <span class="text-[#9A9CAE]"> تبلیغات </span>
                                        </div>
                                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                        </svg>
                                    </div>
                                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                        <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                            <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                            </svg>
                                            <a href="{{route('advertisement.create')}}" class="hover:text-white transition-colors font-medium">ثبت تبلیغ</a>
                                        </div>
                                    </div>
                                </div>
                            @endcan
                            @can('access',['product_label'])
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                        <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                                <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                            </svg>
                                            <span class="text-[#9A9CAE]"> محصولات چند حالتی </span>
                                        </div>
                                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                        </svg>
                                    </div>
                                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                        <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                            <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                            </svg>
                                            <a href="{{route('product_label.create')}}" class="hover:text-white transition-colors font-medium">ثبت محصولات</a>
                                        </div>
                                    </div>
                                </div>
                            @endcan
                            @can('access',['staticUser_create'])
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                        <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                                <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                            </svg>
                                            <span class="text-[#9A9CAE]"> نظرات دستی</span>
                                        </div>
                                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                        </svg>
                                    </div>
                                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                        @can('access',['staticUser_create'])
                                            <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                                </svg>
                                                <a href="{{route('staticUser.create')}}" class="hover:text-white transition-colors font-medium">ثبت نظر</a>
                                            </div>
                                        @endcan
                                        @can('access',['staticUser_list'])
                                            <div class='w-12/12 justify-start text-white flex p-2 text-base gap-2 sub-menu-item'>
                                                <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                                </svg>
                                                <a href="{{route('staticUser.list')}}" class="hover:text-white transition-colors font-medium">لیست نظر</a>
                                            </div>
                                        @endcan
                                    </div>
                                </div>
                            @endcan
                            @can('access',['banner'])
                                <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all'>
                                    <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                        <div class='flex items-center gap-2 text-white text-sm font-medium'>
                                            <svg class='section-icon' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#d97706">
                                                <path d="M499.1 6.3c-8.1-6-12.9-17.1-11.1-27.1L496 0c-44.3 0-80 35.7-80 80c0 14.3 3.8 27.7 10.4 39.3L352 193.4l-25.4-25.4c-12.5-12.5-32.8-12.5-45.3 0l-56.6 56.6c-12.5 12.5-12.5 32.8 0 45.3l22.6 22.6-56.6 56.6-22.6-22.6c-12.5-12.5-32.8-12.5-45.3 0L88.1 368c-12.5 12.5-12.5 32.8 0 45.3l13.7 13.7L64 464l48 48 36.9-36.9 13.7 13.7c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6 22.6 22.6c12.5 12.5 32.8 12.5 45.3 0l56.6-56.6c12.5-12.5 12.5-32.8 0-45.3l-25.4-25.4L405.3 206c11.6 6.6 25 10.4 38.7 10.4c44.3 0 80-35.7 80-80c0-4.9-.4-9.7-1.2-14.4L505.7 15.4c1.5-7.8-1.8-15.9-6.6-19.1z"/>
                                            </svg>
                                            <span class="text-[#9A9CAE]"> بنر </span>
                                        </div>
                                        <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                        </svg>
                                    </div>
                                    <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                        <div class='w-12/12 justify-start text-white flex p-2 text-base gap-2 sub-menu-item'>
                                            <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                            </svg>
                                            <a href="{{route('banner.create')}}" class="hover:text-white transition-colors font-medium">ثبت بنر</a>
                                        </div>
                                    </div>
                                </div>
                            @endcan
                            </div>

                        </div>
                    @endcan

                    <!-- =====  کاربر ===== -->
                    @can('access',['users'])
                        <div class='element flex flex-col items-center gap-2 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm hover:shadow-md transition-all mb-3'>
                            <div class='flex w-full justify-between items-center text-center cursor-pointer'>
                                <div class='flex items-center gap-2 text-white text-base font-medium'>
                                    <svg class='section-icon w-7' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="#059669">
                                        <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z"/>
                                    </svg>
                                    <span class="text-[#9A9CAE]">کاربر</span>
                                </div>
                                <svg class='size-4 fill-white transition-all duration-700 rotate-0' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"/>
                                </svg>
                            </div>
                            <div class='w-full grid grid-cols-1 text-end max-h-0 overflow-hidden transition-all duration-500'>
                                @can('access',['user_create'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#059669]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                        </svg>
                                        <a href="{{route('user.create')}}" class="hover:text-white transition-colors font-medium">ایجاد کاربر جدید</a>
                                    </div>
                                @endcan
                                @can('access',['user_list'])
                                    <div class='w-12/12 justify-start text-white flex p-2 text-sm gap-2 sub-menu-item'>
                                        <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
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
                                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                                            </svg>
                                            <a href="{{route('role.create')}}" class="hover:text-white transition-colors font-medium">ایجاد نقش</a>
                                        </div>
                                    @endcan
                                    @can('access',['role_list'])
                                        <div class='w-12/12 justify-start text-white mr-3 flex p-2 text-sm gap-2 sub-menu-item'>
                                            <svg class='size-4 fill-[#1B84FF]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                                            </svg>
                                            <a href="{{route('role.list')}}" class="hover:text-white transition-colors font-medium">لیست نقش ها</a>
                                        </div>
                                    @endcan
                                @endcan
                            </div>
                        </div>
                    @endcan

                <!-- ===== دکمه خروج ===== -->
                <div class="mt-6 pt-4 border-t border-[#DBDFE9]">
                    <a href="{{ route('user.logOut')}}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#1a1a20] shadow-sm text-[#dc2626] hover:text-[#ff4444] transition-all">
                        <svg class='size-5 fill-[#dc2626]' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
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
            <header class="w-full bg-[#0D0E12] shadow-lg sticky top-0 z-40 transition-all">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    
                    <!-- دکمه منو موبایل -->
                    <button onclick="toggleSidebar()" class="mobile-menu-btn min-w-10 size-10 rounded-xl bg-white shadow-sm text-[#1a2a3a] hover:bg-[#1B84FF] hover:text-white hover:shadow-md transition-all lg:hidden ml-4">
                        <i class="fas fa-bars text-lg"></i>
                    </button>

                    <!-- جستجو -->
                    <!-- <div class="flex items-center gap-3 sm:gap-4 flex-1 max-w-xs sm:max-w-md mx-2 sm:mx-4">
                        <div class="relative flex-1 search-box">
                            <i class="fas fa-search absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 text-[#9A9CAE] text-xs sm:text-sm"></i>
                            <input type="text" placeholder="جستجوی محصولات پزشکی..." class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2 sm:py-2.5 rounded-xl text-[#1e293b] placeholder-[#9A9CAE] focus:outline-none text-xs sm:text-sm">
                        </div>

                    </div> -->

                    <!-- راست هدر -->
                    <div class="w-full flex justify-end items-center gap-2 sm:gap-4">
                        
                        <!-- اعلان -->
                        <!-- <button class="relative min-w-10 size-10 rounded-xl bg-white shadow-sm text-[#9A9CAE] hover:bg-[#1B84FF] hover:text-white hover:shadow-md transition-all">
                            <i class="fas fa-bell text-sm sm:text-xl"></i>
                            <span class="absolute -top-1 -left-1 w-3 h-3 bg-red-500 rounded-full badge-dot border-2 border-white"></span>
                        </button> -->
                        <!-- href="{{route('user.profile')}}" -->
                        <!-- پروفایل -->
                        <div class="relative group">
                            <div class="flex items-center gap-2 sm:gap-3 pr-2 sm:pr-4" onclick="dashboard_profile_drap_down('open')">
                                <div class="text-left">
                                    <p class="text-xs sm:text-sm font-bold text-white"> {{Auth::user()->name}} {{Auth::user()->family}} </p>
                                    <p class="text-[10px] sm:text-xs text-[#d7daf7]"> {{Auth::user()->roles[0]->fa_title}} </p>
                                </div>
                                <div id="header_avatar" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full avatar-gradient flex items-center justify-center text-white font-bold shadow-lg shadow-[#1B84FF]/25 cursor-pointer hover:scale-105 transition-all text-sm sm:text-base overflow-hidden p-1">
                                    @if(Auth::user()->path!=null)
                                        <img class='rounded-full w-full h-full object-cover' src="{{asset('storage/user_medias/'.Auth::user()->path)}}" alt="">
                                    @else
                                        <img class='rounded-full w-full h-full object-cover' src="{{asset('assets/img/user.jfif')}}" alt="">
                                    @endif
                                </div>
                            </div>
                            <div class="w-full h-dvh fixed top-0 right-0 hidden z-2" id="dashboard_profile_drap_down_item_close" onclick="dashboard_profile_drap_down('close')"></div>
                            <div class="sm:w-60 w-42 max-h-0 bg-white absolute top-12 left-0 overflow-y-hidden group-hover:max-h-50 group-hover:border border-zinc-200 shadow-xl shadow-zinc-200 transition_normal z-3 flex flex-col gap-2 items-center group-hover:p-2 rounded-xl" id="dashboard_profile_drap_down_item">
                                
                                <a href="{{url('/')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 hover:bg-(--product) active:bg-(--product) flex gap-2 items-center rounded-xl transition_normal">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-4 max-sm:size-3"><path d="M272.5 5.7c9-7.6 22.1-7.6 31.1 0l264 224c10.1 8.6 11.4 23.7 2.8 33.8s-23.7 11.3-33.8 2.8L512 245.5V432c0 44.2-35.8 80-80 80H144c-44.2 0-80-35.8-80-80V245.5L39.5 266.3c-10.1 8.6-25.3 7.3-33.8-2.8s-7.3-25.3 2.8-33.8l264-224zM288 55.5L112 204.8V432c0 17.7 14.3 32 32 32h48V312c0-22.1 17.9-40 40-40H344c22.1 0 40 17.9 40 40V464h48c17.7 0 32-14.3 32-32V204.8L288 55.5zM240 464h96V320H240V464z"/></svg>
                                    </div>
                                    <span class="text-nowrap text-zinc-700 max-sm:text-xs">خانه</span>
                                </a>
                                <a href="{{route('user.profile')}}" class="w-full sm:px-4 px-2 sm:py-2 py-1 hover:bg-(--product) active:bg-(--product) flex gap-2 items-center rounded-xl transition_normal">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-4 max-sm:size-3"><path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/></svg>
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
    </div>

    <!-- ============================================================ -->
    <!-- ===== Scripts ===== -->
    <!-- ============================================================ -->
    <script>
        // =====================================
        // 1. منو موبایل
        // =====================================
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar?.classList.toggle('open');
            overlay?.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar?.classList.remove('open');
            overlay?.classList.remove('active');
        }

        // =====================================
        // 2. اکتیو کردن منو
        // =====================================
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.getAttribute('href') || this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
                document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            });
        });

        // =====================================
        // 3. ریسایز
        // =====================================
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });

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
        function dashboard_profile_drap_down(item){
            if(item == 'open'){
                console.log('sdfhskhfsd')
                dashboard_profile_drap_down_item.classList.remove('max-h-0')
                dashboard_profile_drap_down_item.classList.add('max-h-50')
                dashboard_profile_drap_down_item.classList.add('border')
                dashboard_profile_drap_down_item.classList.add('p-2')
                dashboard_profile_drap_down_item_close.classList.remove('hidden')
            }
            if(item == 'close'){
                dashboard_profile_drap_down_item.classList.add('max-h-0')
                dashboard_profile_drap_down_item.classList.remove('max-h-50')
                  dashboard_profile_drap_down_item.classList.remove('border')
                dashboard_profile_drap_down_item.classList.remove('p-2')
                dashboard_profile_drap_down_item_close.classList.add('hidden')
            }
            
        }
    </script>
    
    @stack('scripts')

</body>
</html>