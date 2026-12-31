
@extends('admin.app.dashboard')

@section('title', 'باسکول درختی | تنظیمات محصولات ترند')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- پیام موفقیت --}}
    <div id="successMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2 w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px] flex items-center gap-3 px-4 py-3 rounded-2xl bg-white border border-emerald-100 shadow-lg transition-all duration-500 @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
            ✓
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">{{ session('success') }}</p>
        </div>

        <button type="button"
            onclick="this.closest('#successMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg text-gray-400 hover:bg-gray-100">
            ×
        </button>

    </div>


    <div class="mb-8 mt-14 lg:mt-10">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            تنظیمات محصولات ترند
        </h1>
    </div>


    {{-- فرم --}}
    <form id="trendProductsForm"
        class="space-y-6"
        action="{{ route('setting.storeTrendProducts') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        @for ($i = 1; $i <= 3; $i++)

            @php
                $imageKey = 'trendProductImage' . $i;
                $titleKey = 'trenTitleProduct' . $i;
                $subTitleKey = 'trenSubTitleProduct' . $i;
                $linkTitleKey = 'trenLinkTitleProduct' . $i;
                $linkKey = 'trenLinkProduct' . $i;
                $productIdKey = 'trendProductId' . $i;

                $savedProductId = $setting[$productIdKey] ?? '';

                $selectedProduct = $products->firstWhere('id', $savedProductId);

                $savedImage = $setting[$imageKey] ?? '';

                $selectedImage = $savedImage
                    ? asset('storage/' . $savedImage)
                    : ($selectedProduct && $selectedProduct->image
                        ? asset('storage/' . $selectedProduct->image)
                        : asset('storage/default.jpg'));

            @endphp


            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        محصول ترند {{ $i }}
                    </h2>
                </div>


                <div class="p-6 space-y-5">

                    {{-- انتخاب محصول --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                        <label class="text-sm font-medium text-gray-700 md:pt-3">
                            انتخاب محصول
                        </label>

                        <div class="md:col-span-2 relative">

                            <input type="hidden"
                                id="trendProductSelect{{ $i }}"
                                name="setting[{{ $productIdKey }}]"
                                value="{{ $savedProductId }}">

                            <button type="button"
                                onclick="toggleTrendProductList({{ $i }})"
                                id="trendProductButton{{ $i }}"
                                class="w-full flex items-center gap-3 text-right px-3 py-2.5 rounded-lg border border-gray-300 hover:border-indigo-400 transition">

                                <img id="trendProductSelectedImage{{ $i }}"
                                    src="{{ $selectedProduct && $selectedProduct->image ? asset('storage/' . $selectedProduct->image) : asset('storage/default.jpg') }}"
                                    class="w-12 h-12 rounded-lg object-cover shrink-0 {{ $selectedProduct ? '' : 'hidden' }}"
                                    alt="">

                                <span id="trendProductSelectedTitle{{ $i }}"
                                    class="flex-1 text-sm text-gray-700">

                                    {{ $selectedProduct->title ?? 'یک محصول انتخاب کنید' }}

                                </span>

                                <span class="text-gray-400">⌄</span>

                            </button>


                            {{-- لیست محصولات --}}
                            <div id="trendProductList{{ $i }}"
                                class="hidden absolute z-30 top-full mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">

                                <div class="p-2 border-b border-gray-100">

                                    <input type="text"
                                        id="trendProductSearch{{ $i }}"
                                        oninput="searchTrendProducts({{ $i }})"
                                        placeholder="جستجوی محصول..."
                                        class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 outline-none focus:border-indigo-500">

                                </div>


                                <div class="max-h-64 overflow-y-auto p-2 space-y-1">

                                    {{-- حذف انتخاب محصول --}}
                                    <button type="button"
                                        onclick="selectTrendProduct({{ $i }}, this)"
                                        data-id=""
                                        data-title=""
                                        data-summary=""
                                        data-image=""
                                        data-image-path=""
                                        data-link=""
                                        class="trend-product-option w-full flex items-center gap-3 p-2 rounded-lg text-right hover:bg-gray-50">

                                        <span class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                            ×
                                        </span>

                                        <span class="text-sm text-gray-600">
                                            حذف انتخاب محصول
                                        </span>

                                    </button>


                                    @foreach ($products as $product)

                                        <button type="button"
                                            onclick="selectTrendProduct({{ $i }}, this)"

                                            data-id="{{ $product->id }}"
                                            data-title="{{ $product->title }}"
                                            data-summary="{{ $product->summary ?? '' }}"
                                            data-image="{{ $product->image ? asset('storage/' . $product->image) : asset('storage/default.jpg') }}"
                                            data-image-path="{{ $product->image ?? 'default.jpg' }}"
                                            data-link="{{ route('product.show', $product->id) }}"

                                            class="trend-product-option w-full flex items-center gap-3 p-2 rounded-lg text-right hover:bg-indigo-50 transition">

                                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('storage/default.jpg') }}"
                                                class="w-12 h-12 rounded-lg object-cover shrink-0"
                                                alt="">

                                            <span class="text-sm text-gray-700">
                                                {{ $product->title }}
                                            </span>

                                        </button>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- تصویر محصول --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                        <label class="text-sm font-medium text-gray-700 md:pt-2.5">
                            تصویر محصول
                        </label>

                        <div class="md:col-span-2">

                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">

                                <img id="trendProductPreview{{ $i }}"
                                    src="{{ $savedImage ? $selectedImage : '' }}"
                                    alt=""
                                    class="w-full h-32 object-contain rounded-lg mb-3 {{ $savedImage ? '' : 'hidden' }}">


                                {{-- مسیر تصویر انتخاب شده --}}
                                <input type="hidden"
                                    id="trendProductImageValue{{ $i }}"
                                    name="setting[{{ $imageKey }}]"
                                    value="{{ $savedImage }}">


                                {{-- درخواست حذف تصویر --}}
                                <input type="hidden"
                                    name="remove[{{ $imageKey }}]"
                                    id="removeTrendProductImage{{ $i }}"
                                    value="0">


                                <button type="button"
                                    onclick="removeTrendProductImage({{ $i }})"
                                    class="mb-3 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs hover:bg-red-100 transition">

                                    حذف عکس

                                </button>


                                <div>

                                    <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">

                                        انتخاب تصویر جدید

                                        <input type="file"
                                            id="trendProductFile{{ $i }}"
                                            class="hidden"
                                            accept="image/*"
                                            onchange="previewTrendProductImage(event, {{ $i }})">

                                    </label>

                                </div>


                                <p class="text-xs text-gray-500 mt-2">
                                    با انتخاب محصول، تصویر اصلی آن به‌صورت خودکار قرار می‌گیرد.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- عنوان --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                        <label for="{{ $titleKey }}" class="text-sm font-medium text-gray-700">
                            عنوان
                        </label>

                        <div class="md:col-span-2">

                            <input type="text"
                                id="{{ $titleKey }}"
                                name="setting[{{ $titleKey }}]"
                                value="{{ $setting[$titleKey] ?? '' }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                        </div>

                    </div>


                    {{-- زیرعنوان --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                        <label for="{{ $subTitleKey }}" class="text-sm font-medium text-gray-700">
                            زیرعنوان
                        </label>

                        <div class="md:col-span-2">

                            <input type="text"
                                id="{{ $subTitleKey }}"
                                name="setting[{{ $subTitleKey }}]"
                                value="{{ $setting[$subTitleKey] ?? '' }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                        </div>

                    </div>


                    {{-- عنوان لینک --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                        <label for="{{ $linkTitleKey }}" class="text-sm font-medium text-gray-700">
                            عنوان لینک
                        </label>

                        <div class="md:col-span-2">

                            <input type="text"
                                id="{{ $linkTitleKey }}"
                                name="setting[{{ $linkTitleKey }}]"
                                value="{{ $setting[$linkTitleKey] ?? '' }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                        </div>

                    </div>


                    {{-- لینک محصول --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                        <label for="{{ $linkKey }}" class="text-sm font-medium text-gray-700">
                            لینک محصول
                        </label>

                        <div class="md:col-span-2">

                            <input type="text"
                                id="{{ $linkKey }}"
                                name="setting[{{ $linkKey }}]"
                                value="{{ $setting[$linkKey] ?? '' }}"
                                dir="ltr"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">

                        </div>

                    </div>

                </div>

            </div>

        @endfor


        {{-- دکمه‌ها --}}
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sticky bottom-4">

            <button type="button"
                onclick="resetTrendProductsForm()"
                class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">

                بازنشانی

            </button>


            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-sm hover:shadow transition flex items-center justify-center gap-2">

                ذخیره تغییرات

            </button>

        </div>

    </form>

</div>


<script>

    // باز و بسته کردن لیست محصولات
    function toggleTrendProductList(number) {

        const list = document.getElementById('trendProductList' + number);

        list.classList.toggle('hidden');

        document.getElementById('trendProductSearch' + number).value = '';

        searchTrendProducts(number);

    }


    // جستجوی محصول
    function searchTrendProducts(number) {

        const search = document.getElementById('trendProductSearch' + number).value.toLowerCase();

        const options = document.querySelectorAll(
            '#trendProductList' + number + ' .trend-product-option'
        );

        options.forEach(function(option) {

            const title = option.dataset.title || option.innerText;

            option.classList.toggle(
                'hidden',
                !title.toLowerCase().includes(search)
            );

        });

    }


    // انتخاب محصول
    function selectTrendProduct(number, option) {

        const select = document.getElementById('trendProductSelect' + number);

        const title = document.getElementById('trenTitleProduct' + number);

        const subTitle = document.getElementById('trenSubTitleProduct' + number);

        const linkTitle = document.getElementById('trenLinkTitleProduct' + number);

        const link = document.getElementById('trenLinkProduct' + number);

        const image = document.getElementById('trendProductPreview' + number);

        const imageValue = document.getElementById('trendProductImageValue' + number);

        const fileInput = document.getElementById('trendProductFile' + number);

        const removeInput = document.getElementById('removeTrendProductImage' + number);

        const selectedImage = document.getElementById('trendProductSelectedImage' + number);

        const selectedTitle = document.getElementById('trendProductSelectedTitle' + number);


        select.value = option.dataset.id || '';

        document.getElementById('trendProductList' + number).classList.add('hidden');


        // اگر محصول حذف شد
        if (!select.value) {

            title.value = '';

            subTitle.value = '';

            linkTitle.value = '';

            link.value = '';

            imageValue.value = '';

            image.src = '';

            image.classList.add('hidden');

            selectedImage.src = '';

            selectedImage.classList.add('hidden');

            selectedTitle.textContent = 'یک محصول انتخاب کنید';

            fileInput.value = '';

            fileInput.removeAttribute('name');

            removeInput.value = '1';

            return;

        }


        // پر کردن اطلاعات محصول انتخاب شده
        title.value = option.dataset.title || '';

        subTitle.value = option.dataset.summary || '';

        linkTitle.value = 'مشاهده محصول';

        link.value = option.dataset.link || '';


        // ذخیره مسیر تصویر محصول
        imageValue.value = option.dataset.imagePath || '';

        fileInput.value = '';

        fileInput.removeAttribute('name');

        removeInput.value = '0';


        // نمایش تصویر محصول
        image.src = option.dataset.image || '';

        image.classList.toggle('hidden', !option.dataset.image);

        selectedImage.src = option.dataset.image || '';

        selectedImage.classList.toggle('hidden', !option.dataset.image);

        selectedTitle.textContent = option.dataset.title || 'یک محصول انتخاب کنید';

    }


    // نمایش تصویر انتخاب شده
    function previewTrendProductImage(event, number) {

        const file = event.target.files[0];

        if (!file) return;


        const image = document.getElementById('trendProductPreview' + number);

        const imageValue = document.getElementById('trendProductImageValue' + number);

        const fileInput = document.getElementById('trendProductFile' + number);


        image.src = URL.createObjectURL(file);

        image.classList.remove('hidden');


        // فایل جدید به جای مسیر قبلی ارسال شود
        imageValue.removeAttribute('name');

        fileInput.name = 'setting[trendProductImage' + number + ']';


        document.getElementById('removeTrendProductImage' + number).value = '0';

    }


    // حذف تصویر
    function removeTrendProductImage(number) {

        const image = document.getElementById('trendProductPreview' + number);

        const imageValue = document.getElementById('trendProductImageValue' + number);

        const fileInput = document.getElementById('trendProductFile' + number);

        const selectedImage = document.getElementById('trendProductSelectedImage' + number);


        image.src = '';

        image.classList.add('hidden');

        selectedImage.src = '';

        selectedImage.classList.add('hidden');


        imageValue.value = '';

        imageValue.name = 'setting[trendProductImage' + number + ']';


        fileInput.value = '';

        fileInput.removeAttribute('name');


        document.getElementById('removeTrendProductImage' + number).value = '1';

    }


    // بازنشانی فرم
    function resetTrendProductsForm() {

        for (let i = 1; i <= 3; i++) {

            document.getElementById('trendProductSelect' + i).value = '';

            document.getElementById('trenTitleProduct' + i).value = '';

            document.getElementById('trenSubTitleProduct' + i).value = '';

            document.getElementById('trenLinkTitleProduct' + i).value = '';

            document.getElementById('trenLinkProduct' + i).value = '';


            document.getElementById('trendProductSelectedTitle' + i).textContent = 'یک محصول انتخاب کنید';


            document.getElementById('trendProductSelectedImage' + i).src = '';

            document.getElementById('trendProductSelectedImage' + i).classList.add('hidden');


            removeTrendProductImage(i);

        }

    }


    // پیام موفقیت
    const successMessage = document.getElementById('successMessage');

    if (successMessage && !successMessage.classList.contains('invisible')) {

        setTimeout(() => {

            successMessage.classList.add('invisible', 'opacity-0', '-translate-y-4');

        }, 3000);

    }

</script>

@endsection
