
@extends('admin.app.dashboard')
@section('title', 'باسکول درختی | تنظیمات تبلیغات')

@section('content')
<div class="max-w-4xl mx-auto">

    <div id="successMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
        w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
        flex items-center gap-3 px-4 py-3 rounded-2xl bg-white
        border border-emerald-100 shadow-lg transition-all duration-500
        @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
            flex items-center justify-center text-emerald-600">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="document.getElementById('successMessage').classList.add('invisible','opacity-0')"
            class="w-7 h-7 rounded-lg text-gray-400 hover:bg-gray-100">
            ✕
        </button>
    </div>

    <div class="mb-8 mt-14 lg:mt-10">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            تنظیمات تبلیغات و بنرها
        </h1>

        <p class="text-gray-500 mt-2 text-sm">
            مدیریت تبلیغات و بنرهای سایت
        </p>
    </div>

    <form id="bannerForm"
        class="space-y-6"
        action="{{ route('setting.storeBanners') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- بنر بالا -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="border-b bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    تبلیغ بالای سایت
                </h2>
            </div>

            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label class="text-sm font-medium text-gray-700">
                        تصویر تبلیغ
                    </label>

                    <div class="md:col-span-2">

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

                            <img id="topBannerPreview"
                                src="{{ $topBanner && $topBanner->meta_value ? asset('storage/'.$topBanner->meta_value) : '' }}"
                                class="w-full h-32 object-contain rounded-lg mb-3
                                {{ $topBanner && $topBanner->meta_value ? '' : 'hidden' }}"
                                alt="">

                            <div class="flex items-center justify-center gap-2 flex-wrap">

                                <label class="cursor-pointer px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm">
                                    انتخاب تصویر

                                    <input type="file"
                                        name="setting[topBanner]"
                                        class="hidden"
                                        accept="image/*"
                                        onchange="previewImage(event, 'topBannerPreview', 'removeTopBanner')">
                                </label>

                                <button type="button"
                                    onclick="removeBannerImage('topBannerPreview', 'topBanner', 'removeTopBanner')"
                                    class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm">
                                    حذف عکس
                                </button>

                            </div>

                            <input type="hidden"
                                name="remove[topBanner]"
                                id="removeTopBanner"
                                value="0">

                            <p class="text-xs text-gray-500 mt-2">
                                فرمت JPG, PNG, GIF
                            </p>

                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label class="text-sm font-medium text-gray-700">
                        لینک تبلیغ
                    </label>

                    <div class="md:col-span-2">
                        <input type="text"
                            name="setting[topBannerLink]"
                            value="{{ $topBannerLink->meta_value ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 outline-none"
                            dir="ltr">
                    </div>
                </div>

            </div>
        </div>


        <!-- بنر دوم -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="border-b bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    بنر دوم
                </h2>
            </div>

            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label class="text-sm font-medium text-gray-700">
                        تصویر بنر
                    </label>

                    <div class="md:col-span-2">

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

                            <img id="secondBannerPreview"
                                src="{{ $secondBanner && $secondBanner->meta_value ? asset('storage/'.$secondBanner->meta_value) : '' }}"
                                class="w-full h-40 object-cover rounded-lg mb-3
                                {{ $secondBanner && $secondBanner->meta_value ? '' : 'hidden' }}"
                                alt="">

                            <div class="flex items-center justify-center gap-2 flex-wrap">

                                <label class="cursor-pointer px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm">
                                    انتخاب تصویر

                                    <input type="file"
                                        name="setting[secondBanner]"
                                        class="hidden"
                                        accept="image/*"
                                        onchange="previewImage(event, 'secondBannerPreview', 'removeSecondBanner')">
                                </label>

                                <button type="button"
                                    onclick="removeBannerImage('secondBannerPreview', 'secondBanner', 'removeSecondBanner')"
                                    class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm">
                                    حذف عکس
                                </button>

                            </div>

                            <input type="hidden"
                                name="remove[secondBanner]"
                                id="removeSecondBanner"
                                value="0">

                            <p class="text-xs text-gray-500 mt-2">
                                فرمت JPG, PNG
                            </p>

                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label class="text-sm font-medium text-gray-700">
                        عنوان 1
                    </label>

                    <div class="md:col-span-2">
                        <input type="text"
                            name="setting[secondBannerTitle1]"
                            value="{{ $secondBannerTitle1->meta_value ?? '' }}"
                            placeholder="عنوان اول"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label class="text-sm font-medium text-gray-700">
                        عنوان 2
                    </label>

                    <div class="md:col-span-2">
                        <input type="text"
                            name="setting[secondBannerTitle2]"
                            value="{{ $secondBannerTitle2->meta_value ?? '' }}"
                            placeholder="عنوان دوم"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label class="text-sm font-medium text-gray-700">
                        زیرعنوان
                    </label>

                    <div class="md:col-span-2">
                        <textarea name="setting[secondBannerSubtitle]"
                            rows="3"
                            placeholder="توضیح کوتاه..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 outline-none resize-none">{{ $secondBannerSubtitle->meta_value ?? '' }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label class="text-sm font-medium text-gray-700">
                        متن دکمه
                    </label>

                    <div class="md:col-span-2">
                        <input type="text"
                            name="setting[secondBannerButton]"
                            value="{{ $secondBannerButton->meta_value ?? '' }}"
                            placeholder="مثلا اطلاعات بیشتر"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                    <label class="text-sm font-medium text-gray-700">
                        لینک دکمه
                    </label>

                    <div class="md:col-span-2">
                        <input type="text"
                            name="setting[secondBannerButtonLink]"
                            value="{{ $secondBannerButtonLink->meta_value ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 outline-none"
                            dir="ltr">
                    </div>
                </div>

            </div>
        </div>


        <!-- بنر کناری پک‌ها -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="border-b bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    بنر کناری پک‌های محصول
                </h2>
            </div>

            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                    <label class="text-sm font-medium text-gray-700">
                        تصویر تبلیغ
                    </label>

                    <div class="md:col-span-2">

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

                            <img id="packsBannerPreview"
                                src="{{ $packsBanner && $packsBanner->meta_value ? asset('storage/'.$packsBanner->meta_value) : '' }}"
                                class="w-full h-32 object-contain rounded-lg mb-3
                                {{ $packsBanner && $packsBanner->meta_value ? '' : 'hidden' }}"
                                alt="">

                            <div class="flex items-center justify-center gap-2 flex-wrap">

                                <label class="cursor-pointer px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm">
                                    انتخاب تصویر

                                    <input type="file"
                                        name="setting[packsBanner]"
                                        class="hidden"
                                        accept="image/*"
                                        onchange="previewImage(event, 'packsBannerPreview', 'removePacksBanner')">
                                </label>

                                <button type="button"
                                    onclick="removeBannerImage('packsBannerPreview', 'packsBanner', 'removePacksBanner')"
                                    class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm">
                                    حذف عکس
                                </button>

                            </div>

                            <input type="hidden"
                                name="remove[packsBanner]"
                                id="removePacksBanner"
                                value="0">

                            <p class="text-xs text-gray-500 mt-2">
                                فرمت JPG, PNG, GIF
                            </p>

                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- دکمه‌ها -->
        <div class="flex flex-col sm:flex-row justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4">

            <button type="button"
                onclick="resetBannerForm()"
                class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700">
                بازنشانی
            </button>

            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                ذخیره تغییرات
            </button>

        </div>

    </form>
</div>


<script>

// نمایش تصویر انتخاب شده
function previewImage(event, previewId, removeId) {

    const file = event.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {

            const image = document.getElementById(previewId);

            image.src = e.target.result;
            image.classList.remove('hidden');

        };

        reader.readAsDataURL(file);

        document.getElementById(removeId).value = '0';
    }
}


// حذف تصویر
function removeBannerImage(previewId, inputName, removeId) {

    const image = document.getElementById(previewId);

    const input = document.querySelector(
        'input[name="setting[' + inputName + ']"]'
    );

    const removeInput = document.getElementById(removeId);

    image.src = '';
    image.classList.add('hidden');

    input.value = '';

    removeInput.value = '1';
}


// بازنشانی فرم
function resetBannerForm() {

    const form = document.getElementById('bannerForm');

    form.reset();

    // تصویر بنر بالا
    document.getElementById('topBannerPreview').src = '';
    document.getElementById('topBannerPreview').classList.add('hidden');

    // تصویر بنر دوم
    document.getElementById('secondBannerPreview').src = '';
    document.getElementById('secondBannerPreview').classList.add('hidden');

    // تصویر بنر پک‌ها
    document.getElementById('packsBannerPreview').src = '';
    document.getElementById('packsBannerPreview').classList.add('hidden');

    // صفر کردن وضعیت حذف تصاویر
    document.getElementById('removeTopBanner').value = '0';
    document.getElementById('removeSecondBanner').value = '0';
    document.getElementById('removePacksBanner').value = '0';
}


// بستن پیام موفقیت
const successMessage = document.getElementById('successMessage');

if (successMessage && !successMessage.classList.contains('invisible')) {

    setTimeout(function() {

        successMessage.classList.add(
            'invisible',
            'opacity-0',
            '-translate-y-4'
        );

    }, 3000);
}

</script>

@endsection
