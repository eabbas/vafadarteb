@extends('admin.app.dashboard')
@section('title', 'باسکول درختی | تنظیمات تبلیغات')

@section('content')

@php
    $productStates = [
        'new' => 'جدید',
        'cheap' => 'ارزان',
        'expensive' => 'گران',
        'discounted' => 'تخفیف‌دار',
        'special' => 'ویژه',
    ];
@endphp

<div class="max-w-4xl mx-auto">

    {{-- پیام موفقیت --}}
    <div id="successMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
        w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
        flex items-center gap-3 px-5 py-4 rounded-xl
        bg-green-100 text-green-700 shadow-lg
        {{ session('success') ? '' : 'hidden' }}">

        <span>{{ session('success') }}</span>
    </div>

    <form id="bannerForm"
        action="{{ route('setting.storeProductShowcase') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="bg-white rounded-2xl shadow-sm p-5 md:p-6 space-y-8">

            {{-- عنوان --}}
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    تنظیمات ویترین محصولات
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    تنظیمات بنر و نوع محصولات قابل نمایش در ویترین
                </p>
            </div>

            {{-- بنر ویترین --}}
            <div class="border border-gray-200 rounded-2xl p-5 space-y-5">

                <div>
                    <h3 class="font-bold text-gray-800">
                        تصویر بنر ویترین محصولات
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        تصویر موردنظر برای نمایش در ویترین محصولات را انتخاب کنید.
                    </p>
                </div>

                {{-- پیش نمایش تصویر --}}
                <div class="relative w-full h-52 sm:h-64 rounded-xl overflow-hidden
                    bg-gray-50 border border-gray-200">

                    <div id="showCaseBannerEmpty"
                        class="absolute inset-0 flex flex-col items-center justify-center gap-3
                        text-gray-400
                        {{ $showCaseBanner && $showCaseBanner->meta_value ? 'hidden' : '' }}">

                        <svg class="w-12 h-12" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M3 16.5V19a2 2 0 002 2h14a2 2 0 002-2v-2.5M12 3v12m0-12L7 8m5-5l5 5"/>

                        </svg>

                        <span class="text-sm">
                            هنوز تصویری انتخاب نشده است
                        </span>

                    </div>

                    <img id="showCaseBannerPreview"
                        src="{{ $showCaseBanner && $showCaseBanner->meta_value
                            ? asset('storage/'.$showCaseBanner->meta_value)
                            : '' }}"
                        alt="پیش نمایش بنر"
                        class="w-full h-full object-contain
                        {{ $showCaseBanner && $showCaseBanner->meta_value ? '' : 'hidden' }}">

                </div>

                {{-- انتخاب و حذف تصویر --}}
                <div class="flex flex-wrap items-center gap-3">

                    <label for="showCaseBannerInput"
                        class="cursor-pointer inline-flex items-center gap-2
                        px-5 py-3 rounded-xl bg-blue-600 text-white
                        hover:bg-blue-700 transition text-sm">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 4v12m0-12L7 9m5-5l5 5"/>

                        </svg>

                        انتخاب تصویر

                    </label>

                    <input type="file"
                        id="showCaseBannerInput"
                        name="setting[showCaseBanner]"
                        accept="image/*"
                        class="hidden"
                        onchange="previewImage(event, 'showCaseBannerPreview', 'removeShowCaseBanner')">

                    <button type="button"
                        onclick="removeBannerImage(
                            'showCaseBannerPreview',
                            'showCaseBanner',
                            'removeShowCaseBanner'
                        )"
                        class="inline-flex items-center gap-2 px-5 py-3
                        rounded-xl bg-red-50 text-red-600 hover:bg-red-100
                        transition text-sm">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"/>

                        </svg>

                        حذف تصویر

                    </button>

                    <input type="hidden"
                        name="remove[showCaseBanner]"
                        id="removeShowCaseBanner"
                        value="0">

                </div>

            </div>

            {{-- انتخاب نوع محصولات --}}
            <div class="border border-gray-200 rounded-2xl p-5 space-y-5">

                <div>
                    <h3 class="font-bold text-gray-800">
                        نوع محصولات ویترین
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        برای هر قسمت، نوع محصول موردنظر را انتخاب کنید.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    {{-- انتخاب اول --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            نوع محصولات اول
                        </label>

                        <select name="setting[showCaseProductState1]"
                            class="w-full border border-gray-200 rounded-xl p-3 bg-white
                            focus:outline-none focus:border-blue-500 transition">

                            @foreach ($productStates as $value => $title)

                                <option value="{{ $value }}"
                                    {{ ($showCaseProductState1->meta_value ?? '') == $value ? 'selected' : '' }}>

                                    {{ $title }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- انتخاب دوم --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            نوع محصولات دوم
                        </label>

                        <select name="setting[showCaseProductState2]"
                            class="w-full border border-gray-200 rounded-xl p-3 bg-white
                            focus:outline-none focus:border-blue-500 transition">

                            @foreach ($productStates as $value => $title)

                                <option value="{{ $value }}"
                                    {{ ($showCaseProductState2->meta_value ?? '') == $value ? 'selected' : '' }}>

                                    {{ $title }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- انتخاب سوم --}}
                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            نوع محصولات سوم
                        </label>

                        <select name="setting[showCaseProductState3]"
                            class="w-full border border-gray-200 rounded-xl p-3 bg-white
                            focus:outline-none focus:border-blue-500 transition">

                            @foreach ($productStates as $value => $title)

                                <option value="{{ $value }}"
                                    {{ ($showCaseProductState3->meta_value ?? '') == $value ? 'selected' : '' }}>

                                    {{ $title }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

            {{-- دکمه ها --}}
            <div class="flex flex-wrap items-center justify-end gap-3">

                <button type="button"
                    onclick="resetBannerForm()"
                    class="px-5 py-3 rounded-xl bg-gray-100 text-gray-700
                    hover:bg-gray-200 transition">

                    بازنشانی

                </button>

                <button type="submit"
                    class="px-6 py-3 rounded-xl bg-blue-600 text-white
                    hover:bg-blue-700 transition">

                    ذخیره تنظیمات

                </button>

            </div>

        </div>

    </form>

</div>

<script>

    // پیش نمایش تصویر
    function previewImage(event, previewId, removeId) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const preview = document.getElementById(previewId);

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');

        document.getElementById('showCaseBannerEmpty').classList.add('hidden');

        document.getElementById(removeId).value = 0;
    }


    // حذف تصویر
    function removeBannerImage(previewId, inputName, removeId) {

        const preview = document.getElementById(previewId);

        preview.src = '';
        preview.classList.add('hidden');

        document.getElementById('showCaseBannerEmpty').classList.remove('hidden');

        const input = document.querySelector(
            'input[name="setting[' + inputName + ']"]'
        );

        if (input) {
            input.value = '';
        }

        document.getElementById(removeId).value = 1;
    }


    // بازنشانی فرم
    function resetBannerForm() {

        document.getElementById('bannerForm').reset();

        const preview = document.getElementById('showCaseBannerPreview');

        preview.src = '';
        preview.classList.add('hidden');

        document.getElementById('showCaseBannerEmpty').classList.remove('hidden');

        document.getElementById('removeShowCaseBanner').value = 0;
    }


    // مخفی کردن پیام موفقیت
    setTimeout(function () {

        const message = document.getElementById('successMessage');

        if (message) {
            message.classList.add('hidden');
        }

    }, 4000);

</script>

@endsection