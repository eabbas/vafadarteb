@extends('admin.app.dashboard')
@section('title', 'باسکول درختی | تنظیمات دسته بندی ')
@section('content')
<div class="max-w-4xl mx-auto">

    <div id="successMessage"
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
                {{ session('success') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#successMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- عنوان صفحه -->
    <div class="mb-8 mt-14 lg:mt-10">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">تنظیمات دسته بندی ها</h1>
    </div>

    <form class="space-y-6" action="{{ route('setting.sroresettingCategory') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ==================== تبلیغ بالا (Top Ads) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                     دسته بندی        
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview1" src="{{ !empty($setting['categoryImg1']) ? asset('storage/'.$setting['categoryImg1']) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ !empty($setting['categoryImg1']) ? '' : 'hidden' }}">
                            <button type="button" onclick="removeCategoryImage(1)"
                                class="mb-3 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs hover:bg-red-100 transition">
                                حذف عکس
                            </button>
                            <input type="hidden" name="remove[categoryImg1]" id="removeCategoryImg1" value="0">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg1]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview1'); document.getElementById('removeCategoryImg1').value = '0'">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryTitle1" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryTitle1" name="setting[categoryTitle1]"
                            value="{{ $setting['categoryTitle1'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLinkTitle1" class="text-sm font-medium text-gray-700">عنوان لینک</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLinkTitle1" name="setting[categoryLinkTitle1]"
                            value="{{ $setting['categoryLinkTitle1'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink1" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink1" name="setting[categoryLink1]"
                            value="{{ $setting['categoryLink1'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview2" src="{{ !empty($setting['categoryImg2']) ? asset('storage/'.$setting['categoryImg2']) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ !empty($setting['categoryImg2']) ? '' : 'hidden' }}">
                            <button type="button" onclick="removeCategoryImage(2)"
                                class="mb-3 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs hover:bg-red-100 transition">
                                حذف عکس
                            </button>
                            <input type="hidden" name="remove[categoryImg2]" id="removeCategoryImg2" value="0">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg2]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview2'); document.getElementById('removeCategoryImg2').value = '0'">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>


                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryTitle2" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryTitle2" name="setting[categoryTitle2]"
                            value="{{ $setting['categoryTitle2'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLinkTitle2" class="text-sm font-medium text-gray-700">عنوان لینک</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLinkTitle2" name="setting[categoryLinkTitle2]"
                            value="{{ $setting['categoryLinkTitle2'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink2" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink2" name="setting[categoryLink2]"
                            value="{{ $setting['categoryLink2'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview3" src="{{ !empty($setting['categoryImg3']) ? asset('storage/'.$setting['categoryImg3']) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ !empty($setting['categoryImg3']) ? '' : 'hidden' }}">
                            <button type="button" onclick="removeCategoryImage(3)"
                                class="mb-3 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs hover:bg-red-100 transition">
                                حذف عکس
                            </button>
                            <input type="hidden" name="remove[categoryImg3]" id="removeCategoryImg3" value="0">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg3]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview3'); document.getElementById('removeCategoryImg3').value = '0'">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>


                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryTitle3" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryTitle3" name="setting[categoryTitle3]"
                            value="{{ $setting['categoryTitle3'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLinkTitle3" class="text-sm font-medium text-gray-700">عنوان لینک</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLinkTitle3" name="setting[categoryLinkTitle3]"
                            value="{{ $setting['categoryLinkTitle3'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink3" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink3" name="setting[categoryLink3]"
                            value="{{ $setting['categoryLink3'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview4" src="{{ !empty($setting['categoryImg4']) ? asset('storage/'.$setting['categoryImg4']) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ !empty($setting['categoryImg4']) ? '' : 'hidden' }}">
                            <button type="button" onclick="removeCategoryImage(4)"
                                class="mb-3 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs hover:bg-red-100 transition">
                                حذف عکس
                            </button>
                            <input type="hidden" name="remove[categoryImg4]" id="removeCategoryImg4" value="0">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg4]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview4'); document.getElementById('removeCategoryImg4').value = '0'">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>


                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryTitle4" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryTitle4" name="setting[categoryTitle4]"
                            value="{{ $setting['categoryTitle4'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLinkTitle4" class="text-sm font-medium text-gray-700">عنوان لینک</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLinkTitle4" name="setting[categoryLinkTitle4]"
                            value="{{ $setting['categoryLinkTitle4'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink4" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink4" name="setting[categoryLink4]"
                            value="{{ $setting['categoryLink4'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>



            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview5" src="{{ !empty($setting['categoryImg5']) ? asset('storage/'.$setting['categoryImg5']) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ !empty($setting['categoryImg5']) ? '' : 'hidden' }}">
                            <button type="button" onclick="removeCategoryImage(5)"
                                class="mb-3 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs hover:bg-red-100 transition">
                                حذف عکس
                            </button>
                            <input type="hidden" name="remove[categoryImg5]" id="removeCategoryImg5" value="0">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg5]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview5'); document.getElementById('removeCategoryImg5').value = '0'">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>


                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryTitle5" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryTitle5" name="setting[categoryTitle5]"
                            value="{{ $setting['categoryTitle5'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLinkTitle5" class="text-sm font-medium text-gray-700">عنوان لینک</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLinkTitle5" name="setting[categoryLinkTitle5]"
                            value="{{ $setting['categoryLinkTitle5'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink5" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink5" name="setting[categoryLink5]"
                            value="{{ $setting['categoryLink5'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




{{--
        <!-- ==================== بنر دوم (Second Ads) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>
                    بنر دوم (Second Ads)
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر بنر</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="secondBannerPreview" src="{{ $secondBanner ? asset('storage/'.$secondBanner) : '' }}" alt=""
                                class="w-full h-40 object-cover rounded-lg mb-3 {{ isset($secondBanner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[secondBanner]" class="hidden" accept="image/*" onchange="previewImage(event, 'secondBannerPreview')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG - حداکثر ۲ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="secondBannerTitle" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="secondBannerTitle" name="setting[secondBannerTitle]"
                            value="{{ $secondBannerTitle ?? '' }}"
                            placeholder="عنوان بنر دوم"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="secondBannerSubtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان</label>
                    <div class="md:col-span-2">
                        <textarea id="secondBannerSubtitle" name="setting[secondBannerSubtitle]" rows="3"
                            placeholder="توضیح کوتاه..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $secondBannerSubtitle ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="secondBannerButton" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="secondBannerButton" name="setting[secondBannerButton]"
                            value="{{ $secondBannerButton ?? '' }}"
                            placeholder="مثلا: اطلاعات بیشتر"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="secondBannerButtonLink" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="secondBannerButtonLink" name="setting[secondBannerButtonLink]"
                            value="{{ $secondBannerButtonLink ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== بنر راست (Right Banner) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    بنر سمت راست
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر بنر راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر بنر</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="rightBannerPreview" src="{{ $rightBanner ? asset('storage/'.$rightBanner) : '' }}" alt=""
                                class="w-full h-40 object-cover rounded-lg mb-3 {{ isset($rightBanner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[rightBanner]" class="hidden" accept="image/*" onchange="previewImage(event, 'rightBannerPreview')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک بنر راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="rightBannerLink" class="text-sm font-medium text-gray-700">لینک بنر</label>
                    <div class="md:col-span-2">
                        <input type="text" id="rightBannerLink" name="setting[rightBannerLink]"
                            value="{{ $rightBannerLink ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== بنر چپ (Left Banner) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    بنر سمت چپ
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر بنر</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="leftBannerPreview" src="{{ $leftBanner ? asset('storage/'.$leftBanner) : '' }}" alt=""
                                class="w-full h-40 object-cover rounded-lg mb-3 {{ isset($leftBanner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[leftBanner]" class="hidden" accept="image/*" onchange="previewImage(event, 'leftBannerPreview')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="leftBannerTitle" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="leftBannerTitle" name="setting[leftBannerTitle]"
                            value="{{ $leftBannerTitle ?? '' }}"
                            placeholder="عنوان بنر چپ"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="leftBannerSubtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان</label>
                    <div class="md:col-span-2">
                        <textarea id="leftBannerSubtitle" name="setting[leftBannerSubtitle]" rows="3"
                            placeholder="توضیح کوتاه..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $leftBannerSubtitle ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="leftBannerButton" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="leftBannerButton" name="setting[leftBannerButton]"
                            value="{{ $leftBannerButton ?? '' }}"
                            placeholder="مثلا: مشاهده"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="leftBannerButtonLink" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="leftBannerButtonLink" name="setting[leftBannerButtonLink]"
                            value="{{ $leftBannerButtonLink ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>
--}}
        <!-- ==================== دکمه‌های عملیات ==================== -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sticky bottom-4">
            <button type="button" onclick="resetCategoryForm()"
                class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">
                بازنشانی
            </button>
            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-sm hover:shadow transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                ذخیره تغییرات
            </button>
        </div>

    </form>
</div>

<script>
    // پیش‌نمایش تصاویر
    function previewImage(event, previewId) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.getElementById(previewId);
                img.src = e.target.result;
                img.classList.remove('hidden');
            };

            reader.readAsDataURL(file);
        }
    }

    // حذف تصویر انتخاب‌شده یا تصویر قبلی
    function removeCategoryImage(number) {
        const input = document.querySelector('input[name="setting[categoryImg' + number + ']"]');
        const preview = document.getElementById('topBannerPreview' + number);
        const removeInput = document.getElementById('removeCategoryImg' + number);

        input.value = '';
        preview.src = '';
        preview.classList.add('hidden');
        removeInput.value = '1';
    }

    // خالی کردن تمام فیلدها و تصاویر
    function resetCategoryForm() {
        const form = document.querySelector('form');

        form.querySelectorAll('input[type="text"], textarea').forEach(function(input) {
            input.value = '';
        });

        form.querySelectorAll('input[type="file"]').forEach(function(input) {
            input.value = '';
        });

        for (let i = 1; i <= 5; i++) {
            const preview = document.getElementById('topBannerPreview' + i);
            const removeInput = document.getElementById('removeCategoryImg' + i);

            preview.src = '';
            preview.classList.add('hidden');
            removeInput.value = '1';
        }
    }

    const successMessage = document.getElementById('successMessage');

    if (successMessage && !successMessage.classList.contains('invisible')) {
        setTimeout(() => {
            successMessage.classList.add('invisible', 'opacity-0', '-translate-y-4');
        }, 3000);
    }
</script>
@endsection