@extends('app.document')
@section('title', ' ارتباط با ما')
@section('content')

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

    <div class="fixed -top-5 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out"
        id="message"></div>

    <div dir="rtl" class="vt-page w-full flex flex-col gap-8 items-center mt-20">
        <!-- بخش هیرو (Hero Section) -->
        <section class="bg-[#F2FAFD] relative w-full py-4">
            <div class="w-11/12 mx-auto px-4 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-12">

                    <!-- تصویر سمت چپ -->
                    <div class="w-full h-full lg:w-1/2 flex justify-center relative">
                        <!-- تصویر ماسک (جایگزین با عکس خودتان) -->
                        <img src="{{asset('assets/img/about_my_hero.webp')}}" alt="ماسک KN95" class="min-w-[66.666667%] min-h-[66.666667%] max-w-full sm:max-h-[22.5rem] max-h-[15rem] relative z-10 mask-shadow">
                    </div>

                    <!-- متن سمت راست -->
                    <div class="w-full lg:w-1/2 text-center lg:text-center z-10">
                        <h1 class="sm:text-4xl text-3xl lg:text-5xl font-extrabold text-[#0f172a] mb-4">تماس با وفادارطب</h1>
                        <h2 class="text-xl lg:text-2xl font-semibold text-[#64748b] mb-6">همیشه در کنار شما هستیم</h2>
                        <div class="w-24 h-1 bg-[#10b981] rounded-full mb-6 mx-auto"></div>
                        <p class="text-[#64748b] leading-relaxed sm:text-lg lg:text-xl mx-auto">
                            در صورت داشتن هرگونه سوال، پیشنهاد یا مشکل، از طریق راه‌های ارتباطی زیر با ما در تماس باشید.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- اطلاعات ارتباط مستقیم -->
        <section class="w-11/12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- کارت ۱: قیمت مناسب -->
            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-full fill-green-700">
                        <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">آدرس ما</h3>
                <p class="xl:text-sm text-xs text-[#64748b]">{{ $setting['contactUsAddress'] ?? 'آذربایجان شرقی ،بناب ،میدان معلم' }}</p>
            </div>

            <!-- کارت ۲: تضمین اصالت کالا -->

            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2.5 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-full fill-green-700">
                        <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z" />
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">شماره تماس </h3>
                <p class="xl:text-sm text-xs text-[#64748b]" dir="ltr">{{ $setting['contactUsPhoneNumber'] ?? '041-1212-3232' }}</p>
            </div>

            <!-- کارت ۳: پشتیبانی حرفه‌ای -->


            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-full fill-green-700">
                        <path d="M8.1,21.21q-1.82-0.79-3.17-2.14Q3.58,17.73 2.79,15.9T2,12Q2,9.92 2.79,8.1Q3.58,6.27 4.93,4.93Q6.28,3.57 8.1,2.79Q9.93,2 12,2t3.9,0.79t3.17,2.14q1.35,1.35 2.14,3.17Q22,9.92 22,12t-0.79,3.9t-2.14,3.17q-1.35,1.35-3.17,2.14T12,22q-2.07,0-3.9-0.79ZM6.33,17.68L12,12V4Q8.65,4 6.33,6.32T4,12q0,1.6 0.6,3.07t1.72,2.6Z" />
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full">ساعات کاری</h3>
                <p class="xl:text-sm text-xs text-[#64748b]">{{ $setting['contactUsWorkHours'] ?? 'هر روز از 8 صبح تا 10 شب' }}</p>
            </div>

            <!-- کارت ۴: کیفیت تضمینی -->

            <div class="w-full p-4 bg-white rounded-2xl text-center border border-gray-100 shadow-sm hover-lift flex flex-col items-center">
                <div class="size-12 p-2 vt-icon-bg rounded-full flex items-center justify-center mb-3 text-[#10b981]">
                    <!-- <svg class="size-full text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg> -->

                    <svg class="size-full fill-green-700 text-[#9BF2C7]" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="font-bold xl:text-lg mb-2 text-[var(--vt-title)] max-w-full truncate">ایمیل ما</h3>
                <p class="xl:text-sm text-xs text-[#64748b]" style="overflow-wrap:anywhere">{{ $setting['contactUsEmail'] ?? 'vafadarteb@gmail.com' }}</p>
            </div>

        </section>
        <!-- فرم ارتباط -->
        <section class="w-11/12">
            <!-- <div class="container mx-auto px-4 lg:px-8"> -->
            <div class="rounded-3xl flex gap-3">

                <!-- تصویر فرم -->
                <div class="w-full lg:w-4/12 min-h-full bg-[#ecfdf5] flex items-center justify-center max-lg:hidden">
                    <!-- المان‌های تزئینی -->
                    <!-- <div class="absolute top-0 right-0 w-64 h-64 bg-[#10b981] opacity-10 rounded-full blur-3xl"></div> -->
                    <!-- تصویر (جایگزین با عکس خودتان شود) -->
                    <img src="{{asset('assets/img/call_my.webp')}}" alt="تماس با وفادار طب" class="lg:min-w-full min-w-[41.666667%] min-h-full max-w-full lg:max-h-[25rem] max-h-[20rem] rounded-2xl">
                </div>
                <!-- فرم تماس -->
                <div class="w-full min-h-full lg:w-8/12 bg-white shadow-[0_0_10px_1px] shadow-zinc-200 p-5 rounded-xl">
                    <h2 class="lg:text-2xl sm:text-xl text-lg font-bold text-[#0f172a] mb-2">{{ $setting['contactUsTitle'] ?? 'با ما در ارتباط باشید' }}</h2>
                    <p class="text-[#64748b] sm:text-sm text-xs mb-8">{{ $setting['contactUsSubTitle'] ?? 'پیام خود را برای ما ارسال کنید. در کوتاه‌ترین زمان پاسخ می‌دهیم.' }}</p>

                    <form action="{{ route('contactUs.store') }}" method="post" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- شماره تماس -->
                            <div class="w-full flex items-center gap-3 border border-zinc-200 bg-white rounded-xl h-11 px-2.5 focus-within:border-[#10b981]">
                                <span class="text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg></span>
                                <input type="tel" name="phoneNumber" id="phoneNumber" placeholder="شماره تماس *" title="شماره تماس" required dir="rtl" class="custom-input w-full outline-none text-[var(--vt-title)] max-xl:text-sm">
                            </div>
                            <!-- موضوع -->
                            <div class="w-full flex items-center gap-3 border border-zinc-200 bg-white rounded-xl h-11 px-2.5 focus-within:border-[#10b981]">
                                <span class="text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg></span>
                                <input type="text" name="title" placeholder="موضوع پیام *" required class="custom-input w-full outline-none text-[var(--vt-title)] max-xl:text-sm">
                            </div>
                            <!-- متن پیام -->
                            <div class="w-full flex gap-3 border border-zinc-200 bg-white rounded-xl py-2 px-2.5 sm:col-span-2 focus-within:border-[#10b981]">
                                <span class="text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg></span>
                                <textarea name="description" placeholder="متن پیام *" required rows="5" class="custom-input w-full outline-none text-[var(--vt-title)] max-xl:text-sm"></textarea>
                            </div>
                            <!-- کد تأیید -->
                            <div class="w-full flex items-center gap-3 border border-zinc-200 bg-white rounded-xl h-11 px-2.5 focus-within:border-[#10b981]">
                                <span class="text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm12-10V7a6 6 0 00-12 0v4" />
                                    </svg></span>
                                <input type="text" name="verificationCode" id="code" placeholder="کد تأیید پیامک شده" maxlength="6" inputmode="numeric" autocomplete="one-time-code" class="custom-input w-full outline-none text-[var(--vt-title)] max-xl:text-sm">
                            </div>
                            <button type="button" id="countDown" onclick="sendCode(this)" class="w-full h-11 flex justify-center items-center gap-2 rounded-xl border border-green-600 text-green-700 font-bold text-sm hover:bg-green-50 vt-t cursor-pointer">ارسال کد تأیید</button>
                        </div>
                        <p class="text-xs text-[#64748b]">برای ثبت پیام، ابتدا شماره تماس خود را با کد پیامکی تأیید کنید.</p>

                        <button type="submit" id="submitButton" disabled class="w-full py-2 flex justify-center items-center gap-2 rounded-full bg-green-600 hover:bg-green-700 vt-t text-white cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                            <svg class="size-5 rotate-[40deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <span>ارسال پیام</span>
                        </button>
                    </form>
                </div>
            </div>
            <!-- </div> -->
        </section>
        <!-- ادرس -->
        <section class="w-11/12 flex max-md:flex-col gap-4">
            <div class="md:w-5/12 w-full min-h-full flex flex-col gap-2 justify-center">
                <h5 class="xl:text-4xl lg:text-3xl sm:text-2xl text-xl text-[var(--vt-title)] font-bold">آدرس ما</h5>
                <p class="lg:text-lg font-bold text-zinc-500 mb-2">ما مفتخریم در کنار شما هستیم</p>
                <div class="flex gap-2 items-center mb-1">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 fill-green-700">
                            <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"></path>
                        </svg>
                    </div>
                    <p class="text-zinc-500 font-bold max-lg:text-sm">{{ $setting['contactUsAddress'] ?? 'آذربایجان شرقی ،بناب ،میدان معلم' }}</p>
                </div>
                <a href="{{ $setting['contactUsMapLink'] ?? '#' }}" class="lg:w-1/3 w-1/2 py-2 rounded-full flex justify-center items-center gap-2 bg-[var(--vt-product)]">
                    <span class="text-sm text-green-800 font-bold">مشاهده در نقشه</span>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="xl:size-4 size-3.5 rotate-180 fill-green-600">
                            <path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"></path>
                        </svg>
                    </div>
                </a>
            </div>
            <div class="md:w-7/12 w-full">
                <img src="{{asset('assets/img/location_contactUs.webp')}}" alt="" class="md:w-full max-w-full lg:max-h-72 max-h-40">
            </div>
        </section>

        <!-- سکشن سوالات متداول -->
        <section class="w-11/12 bg-[#F0FAFC] rounded-xl flex justify-between p-4">

            <!-- کانتینر اصلی با پس‌زمینه گرادیانت -->
            <!-- <div class="w-full rounded-[2.5rem] p-6 md:p-10 lg:p-12 relative overflow-hidden flex flex-col lg:flex-row items-center gap-10"> -->

            <!-- المان‌های تزئینی پس‌زمینه (دایره‌های محو) -->
            <!-- <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl opacity-40 -translate-y-1/2 translate-x-1/3 pointer-events-none"></div> -->
            <!-- <div class="absolute bottom-0 left-0 w-80 h-80 bg-[#10b981] rounded-full blur-3xl opacity-10 translate-y-1/3 -translate-x-1/4 pointer-events-none"></div> -->
            <div class="md:w-4/12 h-full flex justify-center items-center max-md:hidden">
                <img src="{{asset('assets/img/img_question.webp')}}" alt="" class="min-w-full lg:min-h-[12.5rem] min-h-[8.75rem] max-w-full lg:max-h-[17.5rem] max-h-[12.5rem]">
            </div>
            <!-- بخش محتوا (سوالات) -->
            <div class="w-full md:w-8/12 h-full flex flex-col">

                <!-- هدر سکشن -->
                <div class="text-center lg:text-right mb-3 relative">
                    <!-- برگ تزئینی بالای عنوان -->
                    <!-- <img src="https://api.iconify.design/flat-color-icons:leaf.svg?color=%2310b981" alt="leaf" class="absolute -top-6 right-0 w-8 h-8 opacity-60 -rotate-45 hidden lg:block"> -->

                    <h2 class="sm:text-2xl text-xl lg:text-3xl font-bold text-[#0f172a] mb-2">
                        سوالات متداول
                        <!-- خط سبز زیر عنوان -->
                        <!-- <span class="absolute -bottom-2 right-0 w-1/2 h-1 bg-[#10b981] rounded-full"></span> -->
                    </h2>
                    <p class="text-gray-600 mt-4 text-sm md:text-base">پاسخ سوالات رایج شما درباره محصولات و خدمات ما</p>
                </div>

                <!-- لیست آکاردئون‌ها -->
                <div class="flex flex-col items-center gap-2">

                    <div class="vt-faq w-full overflow-y-hidden flex flex-col gap-2 items-center vt-ts bg-white rounded-xl">
                        <div class="w-full h-12 flex justify-between items-center px-4 py-2 border-b-2 border-zinc-200 frequently_question_button cursor-pointer" role="button" tabindex="0" aria-expanded="false">
                            <span class="text-[var(--vt-title)] font-bold min-[370px]:text-sm sm:text-base text-xs">مدت زمان ارسال چقدر است ؟</span>
                            <div>
                                <svg class="vt-faq-arrow size-4 fill-[var(--vt-title)] vt-t" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="w-full lg:max-h-40 max-h-30 pr-7 py-3 font-bold max-lg:text-sm max-sm:text-xs text-zinc-500 overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-[var(--vt-primary)] [&::-webkit-scrollbar-thumb]:rounded-full">
                            از دو روز کاری تا 10 روز کاری به دست شما میرسد
                        </div>
                    </div>
                    <div class="vt-faq w-full overflow-y-hidden flex flex-col gap-2 items-center vt-ts bg-white rounded-xl">
                        <div class="w-full h-12 flex justify-between items-center px-4 py-2 border-b-2 border-zinc-200 frequently_question_button cursor-pointer" role="button" tabindex="0" aria-expanded="false">
                            <span class="text-[var(--vt-title)] font-bold min-[370px]:text-sm sm:text-base text-xs">روش های پرداخت به چه صورت است ؟</span>
                            <div>
                                <svg class="vt-faq-arrow size-4 fill-[var(--vt-title)] vt-t" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="w-full lg:max-h-40 max-h-30 pr-7 py-3 font-bold max-lg:text-sm max-sm:text-xs text-zinc-500 overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-[var(--vt-primary)] [&::-webkit-scrollbar-thumb]:rounded-full">
                            {{ str_repeat('نقد و اقساط ', 55) }}
                        </div>
                    </div>



                </div>
            </div>



            <!-- </div> -->

        </section>

        <!-- سکشن ارتباط با ما (شبکه‌های اجتماعی) -->
        <section class="w-11/12 bg-[#f8fafc] font-sans antialiased flex max-sm:flex-col max-sm:gap-5 sm:justify-between items-center max-md:p-5">
            <!-- <div class="container mx-auto max-w-6xl"> -->

            <!-- کانتینر اصلی بنر -->
            <!-- <div class="relative w-full bg-gradient-to-l from-[#ccfbf1] to-[#e0f2fe] rounded-[2rem] overflow-hidden flex flex-col md:flex-row items-center justify-between p-8 lg:px-16 py-10 md:py-12 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white/50"> -->

            <!-- المان‌های تزئینی پس‌زمینه (دایره‌های محو) -->
            <!-- <div class="absolute top-0 right-0 w-64 h-64 bg-[#10b981] rounded-full blur-3xl opacity-[0.07] -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-72 h-72 bg-[#10b981] rounded-full blur-3xl opacity-[0.05] translate-y-1/3 -translate-x-1/4 pointer-events-none"></div> -->

            <!-- بخش تصویر (راست) -->
            <div class="w-1/4 h-full flex justify-center items-center max-md:hidden">
                <img src="{{asset('assets/img/about_my_hero.webp')}}" alt="" class="min-w-[66.666667%] max-w-full min-h-20 max-h-[11.25rem]">
            </div>
            <!-- بخش متن (وسط) -->
            <div class="w-full sm:w-2/3 md:w-2/4 md:text-center max-sm:text-center flex flex-col justify-center md:items-center max-sm:items-center">
                <h2 class="lg:text-2xl xl:text-3xl sm:text-xl text-lg font-extrabold text-[#0f172a] mb-3">همیشه در کنار شما هستیم!</h2>
                <p class="text-[#475569] text-sm lg:text-base leading-relaxed">برای ارتباط سریع‌تر، از شبکه‌های اجتماعی ما نیز با ما در تماس باشید.</p>
            </div>


            <!-- بخش آیکون‌های شبکه‌های اجتماعی (چپ) -->
            <div class="w-full sm:w-1/3 md:w-1/4 flex gap-3 justify-center items-center">

                <!-- تلگرام -->
                <a href="#" class="group w-10 h-10 lg:size-12 p-2.5 bg-[#10b981] rounded-full flex items-center justify-center text-white hover:bg-[#059669] transition-all duration-300 hover:-translate-y-1 shadow-lg shadow-[#10b981]/30">
                    <svg class="size-full" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                    </svg>
                </a>
                <a href="#" class="group w-10 h-10 lg:size-12 p-2.5 bg-[#10b981] rounded-full flex items-center justify-center text-white hover:bg-[#059669] transition-all duration-300 hover:-translate-y-1 shadow-lg shadow-[#10b981]/30">
                    <svg class="size-full" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
                <a href="#" class="group w-10 h-10 lg:size-12 p-2.5 bg-[#10b981] rounded-full flex items-center justify-center text-white hover:bg-[#059669] transition-all duration-300 hover:-translate-y-1 shadow-lg shadow-[#10b981]/30">
                    <svg class="size-full" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </a>

                <!-- اینستاگرام -->
                <!-- <a href="#" class="group w-12 h-12 lg:w-14 lg:h-14 bg-[#10b981] rounded-full flex items-center justify-center text-white hover:bg-[#059669] transition-all duration-300 hover:-translate-y-1 shadow-lg shadow-[#10b981]/30">
                            <svg class="w-6 h-6 lg:w-7 lg:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a> -->

                <!-- وب‌سایت / ایمیل -->
                <!-- <a href="#" class="group w-12 h-12 lg:w-14 lg:h-14 bg-[#10b981] rounded-full flex items-center justify-center text-white hover:bg-[#059669] transition-all duration-300 hover:-translate-y-1 shadow-lg shadow-[#10b981]/30">
                            <svg class="w-6 h-6 lg:w-7 lg:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                        </a> -->

            </div>

            <!-- </div> -->
            <!-- </div> -->
        </section>


    </div>

    {{-- Scripts --}}
    <script>
        const phoneNumber = document.getElementById('phoneNumber');
        const submitButton = document.getElementById('submitButton');
        const code = document.getElementById('code');
        const countDown = document.getElementById('countDown');

        let countdownInterval = null;
        let checkCodeTimeout = null;
        let isSendingCode = false;
        let lastSentPhone = '';

        function setSendButtonEnabled(enabled, text = 'ارسال مجدد') {
            countDown.disabled = !enabled;
            countDown.classList.toggle('cursor-no-drop', !enabled);
            countDown.classList.toggle('cursor-pointer', enabled);
            countDown.removeAttribute('dir');
            countDown.innerHTML = enabled ? text : `
                <div class="size-8 mx-auto border-2 border-[#397453] border-t-transparent rounded-full animate-spin"></div>
            `;
        }

        function sendCode(el) {
            const phone = phoneNumber.value.trim();

            if (!phone) {
                openMessage('وارد کردن شماره تلفن الزامی است');
                phoneNumber.focus();
                return;
            }

            // جلوگیری از ارسال چند درخواست هم‌زمان
            if (isSendingCode || el.disabled) return;

            isSendingCode = true;
            setSendButtonEnabled(false);
            submitButton.disabled = true;
            code.value = '';

            $.ajax({
                url: api + 'contact/sendCode',
                type: 'POST',
                dataType: 'json',
                data: { phoneNumber: phone },
                success: function(response) {
                    lastSentPhone = phone;
                    openMessage('کد تأیید ارسال شد');
                    startCounter();
                },
                error: function(xhr) {
                    openMessage(xhr.responseJSON?.message || 'خطا در ارسال کد تأیید!');
                    setSendButtonEnabled(true, 'ارسال کد تأیید');
                },
                complete: function() {
                    isSendingCode = false;
                }
            });
        }

        function startCounter() {
            if (countdownInterval !== null) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }

            let remainingSeconds = 120;
            countDown.disabled = true;
            countDown.classList.add('cursor-no-drop');
            countDown.classList.remove('cursor-pointer');
            countDown.setAttribute('dir', 'ltr');

            const updateCounter = function() {
                const minutes = Math.floor(remainingSeconds / 60);
                const seconds = remainingSeconds % 60;

                countDown.textContent = minutes.toString().padStart(2, '0') +
                    ' : ' + seconds.toString().padStart(2, '0');

                if (remainingSeconds === 0) {
                    clearInterval(countdownInterval);
                    countdownInterval = null;
                    removeActivationCode(lastSentPhone);
                    return;
                }

                remainingSeconds--;
            };

            updateCounter();
            countdownInterval = setInterval(updateCounter, 1000);
        }

        function removeActivationCode(phone) {
            // اگر متغیر link در فایل اصلی تعریف نشده باشد، دکمه باز هم آزاد می‌شود.
            if (typeof link === 'undefined' || !link) {
                setSendButtonEnabled(true, 'ارسال مجدد');
                return;
            }

            $.ajax({
                url: link + 'api/removeActivationCode',
                type: 'POST',
                dataType: 'json',
                data: { phoneNumber: phone },
                complete: function() {
                    // حتی در صورت خطای حذف کد قبلی، دکمه در حالت disabled باقی نمی‌ماند.
                    setSendButtonEnabled(true, 'ارسال مجدد');
                }
            });
        }

        code.addEventListener('input', function() {
            clearTimeout(checkCodeTimeout);
            submitButton.disabled = true;

            const enteredCode = code.value.trim();
            const currentPhone = phoneNumber.value.trim();

            // طول کد را ثابت فرض نمی‌کنیم؛ ممکن است کد 4، 5 یا 6 رقمی باشد.
            if (!enteredCode || !currentPhone) {
                return;
            }

            checkCodeTimeout = setTimeout(function() {
                $.ajax({
                    url: api + 'contact/checkCode',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        phoneNumber: currentPhone,
                        code: enteredCode
                    },
                    success: function(response) {
                        // حفظ منطق پاسخ API در نسخه اصلی پروژه
                        submitButton.disabled = true;
                        if (response) {
                            submitButton.disabled = false;
                        }
                    },
                    error: function() {
                        submitButton.disabled = true;
                        openMessage('بررسی کد تأیید با خطا مواجه شد');
                    }
                });
            }, 300);
        });

        phoneNumber.addEventListener('input', function() {
            submitButton.disabled = true;
            code.value = '';
            clearTimeout(checkCodeTimeout);
        });

        function openMessage(content) {
            const message = document.getElementById('message');
            message.innerHTML = '';

            const element = document.createElement('div');
            element.classList = 'bg-white rounded-md flex items-center justify-center shadow-md';
            element.innerHTML = `
                <div class="p-3">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="size-4 fill-gray-800 cursor-pointer"
                        onclick="closeMessage()"
                        viewBox="0 0 384 512">
                        <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-24.6 0-33.9l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 24.6 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                    </svg>
                </div>
                <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">${content}</span>
            `;

            message.appendChild(element);
            message.classList.remove('-top-5', 'invisible', 'opacity-0');
            message.classList.add('top-10');
            setTimeout(closeMessage, 3000);
        }

        function closeMessage() {
            const message = document.getElementById('message');
            message.classList.remove('top-10');
            message.classList.add('-top-5', 'invisible', 'opacity-0');
        }
    </script>

    <script>
        (function () {
            const buttons = document.querySelectorAll('.vt-page .frequently_question_button');
            buttons.forEach(function (button) {
                function toggle() {
                    const open = !button.parentElement.classList.contains('is-open');
                    buttons.forEach(function (other) {
                        other.parentElement.classList.remove('is-open');
                        other.setAttribute('aria-expanded', 'false');
                    });
                    button.parentElement.classList.toggle('is-open', open);
                    button.setAttribute('aria-expanded', String(open));
                }
                button.addEventListener('click', toggle);
                button.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
                });
            });
        })();
    </script>

@endsection
