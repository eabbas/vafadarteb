const totalPriceEl = document.getElementById('totalPriceEl');
const discountEl = document.getElementById('discountEl');
const addPackToCartBtn = document.getElementById('addPackToCartBtn');
const cartItemsBlock = document.getElementById('cartItemsBlock');
const cartLink = document.getElementById('cartLink');
const orderBasket = document.getElementById('orderBasket');

let localProducts = readArray('vafadarLocalStorageProducts');
let localPacks = readArray('vafadarLocalStoragePacks');
let popupFlag = false;

// --------------------------------------------------
// ابزارهای عمومی
// --------------------------------------------------

function readArray(key) {
    try {
        const value = JSON.parse(localStorage.getItem(key) || '[]');
        return Array.isArray(value) ? value : [];
    } catch (error) {
        return [];
    }
}

function saveProducts(products) {
    localProducts = products;
    localStorage.setItem('vafadarLocalStorageProducts', JSON.stringify(products));
}

function savePacks(packs) {
    localPacks = packs;
    localStorage.setItem('vafadarLocalStoragePacks', JSON.stringify(packs));
}

function number(value) {
    const result = Number(value);
    return Number.isFinite(result) ? result : 0;
}

function getProductId(product) {
    return product.id ?? product.product_id;
}

function getProductTitle(product) {
    return product.title || product.product_name || 'محصول';
}

function getProductImage(product) {
    return product.mainImg || product.img || product.image || product.media_path || '';
}

// موجودی محصول متغیر از ویژگی انتخاب‌شده خوانده می‌شود.
function getProductStock(product) {
    if (product.feature_value_id) {
        return number(product.count ?? product.stock);
    }

    return number(product.stock ?? product.count);
}

function getPackId(pack) {
    return pack.id ?? pack.pack_id;
}

function getPackTitle(pack) {
    return pack.title || pack.package_name || pack.product_name || 'پکیج';
}

function getPackImage(pack) {
    return pack.mainImg || pack.img || pack.image || pack.path || '';
}

function getPackStock(pack) {
    return number(pack.stock ?? pack.count);
}

// --------------------------------------------------
// محاسبه قیمت
// --------------------------------------------------

function getProductPrice(product) {
    // ساختار جدید دیتابیس:
    // price = قیمت اصلی
    // discunt = مبلغ تخفیف

    if (product.price !== undefined && product.price !== null) {
        const price = number(product.price);
        const discount = number(product.discunt);

        return Math.max(0, price - discount);
    }

    // پشتیبانی از ساختار قدیمی LocalStorage
    const primary = number(product.primary_price);
    const secondary = number(product.secondary_price);

    return secondary > 0 ? secondary : primary;
}

function getProductDiscount(product) {
    if (product.price !== undefined && product.price !== null) {
        return Math.max(0, number(product.discunt));
    }

    const primary = number(product.primary_price);
    const secondary = number(product.secondary_price);

    return secondary > 0 ? Math.max(0, primary - secondary) : 0;
}

function getPackPrice(pack) {
    if (pack.price !== undefined && pack.price !== null) {
        return Math.max(0, number(pack.price) - number(pack.discunt));
    }

    const primary = number(pack.primary_price);
    const secondary = number(pack.secondary_price);

    return secondary > 0 ? secondary : primary;
}

function getPackDiscount(pack) {
    if (pack.price !== undefined && pack.price !== null) {
        return Math.max(0, number(pack.discunt));
    }

    const primary = number(pack.primary_price);
    const secondary = number(pack.secondary_price);

    return secondary > 0 ? Math.max(0, primary - secondary) : 0;
}

// --------------------------------------------------
// کلید یکتای محصول در سبد خرید
// --------------------------------------------------

function getProductCartKey(product) {
    if (product.cart_key) {
        return String(product.cart_key);
    }

    const productId = getProductId(product);

    if (product.feature_value_id) {
        return `${productId}:${product.feature_value_id}`;
    }

    return `product:${productId}`;
}

function getContainerCartKey(container) {
    return String(container.dataset.cartKey || '');
}

// --------------------------------------------------
// تعداد کل محصولات و پکیج‌ها
// --------------------------------------------------

function calculateTotalCartQuantity() {
    const products = readArray('vafadarLocalStorageProducts');
    const packs = readArray('vafadarLocalStoragePacks');

    return products.reduce((sum, item) => {
        return sum + number(item.quantity);
    }, 0) + packs.reduce((sum, item) => {
        return sum + number(item.quantity);
    }, 0);
}

window.totalCartQuantity = calculateTotalCartQuantity();

function updateBasketQuantity(change = 0) {
    window.totalCartQuantity = Math.max(
        0,
        number(window.totalCartQuantity) + number(change)
    );

    if (orderBasket && orderBasket.children[1]) {
        orderBasket.children[1].innerText = window.totalCartQuantity;
    }
}

function refreshBasketQuantity() {
    window.totalCartQuantity = calculateTotalCartQuantity();

    if (orderBasket && orderBasket.children[1]) {
        orderBasket.children[1].innerText = window.totalCartQuantity;
    }
}

refreshBasketQuantity();

// --------------------------------------------------
// کنترل تعداد محصول
// --------------------------------------------------

function renderProductQuantityControl(container, product) {
    if (!container) return;

    const productId = getProductId(product);
    const stock = getProductStock(product);
    const quantity = number(product.quantity);

    container.dataset.cartKey = getProductCartKey(product);
    container.dataset.productId = productId;
    container.dataset.count = String(stock);
    container.dataset.featureValueId = product.feature_value_id || '';

    const reachedStock = stock < 1 || quantity >= stock;
    const isPopup = container.closest('.parentItem') !== null;

    container.innerHTML = `
        <div class="${isPopup ? 'w-full' : 'w-full h-full p-2'}
            transition-all py-2 duration-300 hover:brightness-110
            group cursor-pointer bg-[#07563D] hover:bg-[#0B3F2F]
            text-white flex gap-2 justify-center items-center rounded-xl">

            <button
                type="button"
                onclick="event.stopPropagation(); setCount(this)"
                class="w-1/3 text-white flex justify-center items-center text-lg font-bold
                ${reachedStock ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}"
                ${reachedStock ? 'disabled' : ''}
                data-state="+">
                +
            </button>

            <input
                type="number"
                class="w-1/3 text-white text-sm text-center outline-none in-fa"
                readonly
                value="${quantity}">

            <button
                type="button"
                onclick="event.stopPropagation(); setCount(this)"
                class="w-1/3 text-white flex justify-center items-center text-lg font-bold cursor-pointer"
                data-state="-">
                -
            </button>
        </div>
    `;
}

function restoreProductAddButton(container) {
    if (!container) return;

    const cartKey = container.dataset.cartKey || '';
    const stock = number(container.dataset.count);
    const unavailable = stock < 1;

    container.innerHTML = `
        <button type="button"
            ${unavailable ? 'disabled' : 'onclick="addToCart(this)"'}
            aria-label="${unavailable ? 'ناموجود' : 'افزودن به سبد خرید'}"
            title="${unavailable ? 'ناموجود' : 'افزودن به سبد خرید'}"
            class="w-full h-full flex items-center justify-center gap-2
            bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs
            rounded-xl transition cursor-pointer">

            <span class="font-bold">
                ${unavailable ? 'ناموجود' : 'افزودن به سبد خرید'}
            </span>

            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                stroke-width="1.7" viewBox="0 0 24 24">
                <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />
            </svg>
        </button>
    `;

    if (cartKey) {
        container.dataset.cartKey = cartKey;
    }
}

function syncProductQuantityControls(product) {
    const key = getProductCartKey(product);
    const productId = getProductId(product);

    document.querySelectorAll('.addToCartBtns').forEach(container => {
        const containerKey = getContainerCartKey(container);

        if (product.feature_value_id) {
            if (containerKey !== key) return;
        } else {
            if (containerKey && containerKey !== key) return;

            if (String(container.dataset.productId) !== String(productId)) {
                return;
            }
        }

        renderProductQuantityControl(container, product);
    });
}
// --------------------------------------------------
// افزودن محصول به سبد خرید
// --------------------------------------------------

function addToCart(btn) {
    const container = btn.closest('.addToCartBtns');
    if (!container) return;

    const productId = container.dataset.productId;
    if (!productId) return;

    const featureValueId = container.dataset.featureValueId || '';

    const cartKey = getContainerCartKey(container) || (
        featureValueId
            ? `${productId}:${featureValueId}`
            : `product:${productId}`
    );

    const featureSelector = document.getElementById('productFeatureSelector');

    if (featureSelector && !featureValueId) {
        return;
    }

    let selectedFeatures = [];

    try {
        selectedFeatures = JSON.parse(
            container.dataset.selectedFeatures || '[]'
        );

        if (!Array.isArray(selectedFeatures)) {
            selectedFeatures = [];
        }
    } catch (error) {
        selectedFeatures = [];
    }

    const selectedStock = container.dataset.count !== undefined &&
        container.dataset.count !== ''
        ? number(container.dataset.count)
        : null;

    if (selectedStock !== null && selectedStock < 1) {
        btn.disabled = true;
        btn.removeAttribute('onclick');
        btn.classList.add('opacity-50', 'cursor-not-allowed');
        btn.innerHTML = '<span class="text-xs font-bold">ناموجود</span>';
        return;
    }

    const originalPrice = container.dataset.originalPrice !== undefined &&
        container.dataset.originalPrice !== ''
        ? number(container.dataset.originalPrice)
        : null;

    const specialPrice = container.dataset.specialPrice !== undefined &&
        container.dataset.specialPrice !== ''
        ? number(container.dataset.specialPrice)
        : null;

    if (cartLink) {
        cartLink.classList.remove('hidden');
    }

    btn.disabled = true;
    btn.removeAttribute('onclick');

    btn.innerHTML = `
        <div class="w-5 h-5 border-2 border-white
        border-t-(--primary-text-color) rounded-full animate-spin"></div>
    `;

    $.ajax({
        url: api + 'findProduct/' + productId,
        type: 'GET',
        dataType: 'json',

        success: function (response) {
            const products = readArray('vafadarLocalStorageProducts');

            // هماهنگ‌سازی نام فیلدهای محصول با دیتابیس
            response.id = response.id ?? response.product_id ?? productId;
            response.title = response.title || response.product_name || 'محصول';
            response.mainImg = response.mainImg || response.img || response.image || '';
            response.count = number(response.stock ?? response.count);

            if (featureValueId) {
                response.feature_value_id = String(featureValueId);
                response.cart_key = cartKey;
                response.selected_features = selectedFeatures;

                if (selectedStock !== null) {
                    // محصول متغیر: موجودی ویژگی انتخاب‌شده
                    response.count = selectedStock;
                    response.stock = selectedStock;
                }

                if (originalPrice !== null) {
                    response.primary_price = originalPrice;
                }

                if (specialPrice !== null) {
                    response.secondary_price = specialPrice;
                }
            } else {
                // محصول ساده: موجودی خود محصول
                response.cart_key = cartKey;
            }

            const existing = products.find(product => {
                return getProductCartKey(product) === cartKey;
            });

            const stock = getProductStock(response);
            const currentQuantity = number(existing?.quantity);

            if (stock < 1 || currentQuantity >= stock) {
                if (existing) {
                    syncProductQuantityControls(existing);
                } else {
                    container.dataset.count = String(stock);
                    restoreProductAddButton(container);
                }

                return;
            }

            if (existing) {
                existing.quantity = currentQuantity + 1;

                Object.assign(existing, {
                    count: response.count,

                    // در محصول متغیر stock نیز باید موجودی همان ویژگی باشد.
                    // در محصول ساده موجودی پاسخ خود محصول حفظ می‌شود.
                    stock: response.feature_value_id
                        ? response.count
                        : (response.stock ?? response.count),

                    price: response.price ?? existing.price,
                    discunt: response.discunt ?? existing.discunt,
                    primary_price: response.primary_price ?? existing.primary_price,
                    secondary_price: response.secondary_price ?? existing.secondary_price,
                    feature_value_id: response.feature_value_id || null,
                    cart_key: cartKey,
                    selected_features: response.selected_features ||
                        existing.selected_features || []
                });
            } else {
                response.quantity = 1;
                products.push(response);
            }

            const savedProduct = existing || response;

            saveProducts(products);

            updateBasketQuantity(1);

            syncProductQuantityControls(savedProduct);

            if (container.querySelector('.animate-spin')) {
                renderProductQuantityControl(container, savedProduct);
            }
        },

        error: function () {
            restoreProductAddButton(container);
            console.log('failed to load product data');
        }
    });
}

// --------------------------------------------------
// بازگرداندن دکمه افزودن به سبد
// --------------------------------------------------

function restoreAddToCartButton(btn) {
    if (!btn) return;

    btn.disabled = false;
    btn.setAttribute('onclick', 'addToCart(this)');

    btn.innerHTML = `
        <span class="lg:text-sm text-[10px]
        text-(--primary-text-color) font-bold
        transition-all duration-300 group-hover:text-white">
            افزودن به سبد خرید
        </span>
    `;
}

// --------------------------------------------------
// تغییر تعداد محصول
// --------------------------------------------------

function setCount(btn) {
    const container = btn.closest('.addToCartBtns');
    if (!container) return;

    const parentItem = btn.closest('.parentItem');
    const productId = container.dataset.productId;
    const cartKey = getContainerCartKey(container);

    if (!productId || !cartKey) return;

    localProducts = readArray('vafadarLocalStorageProducts');

    const product = localProducts.find(item => {
        return getProductCartKey(item) === cartKey;
    });

    if (!product) return;

    const input = btn.parentElement.querySelector('input[type="number"]');
    if (!input) return;

    const currentQuantity = number(product.quantity);
    const stock = getProductStock(product);

    let nextQuantity = currentQuantity;

    if (btn.dataset.state === '+') {
        if (currentQuantity >= stock) return;
        nextQuantity++;
    } else if (btn.dataset.state === '-') {
        nextQuantity = Math.max(0, currentQuantity - 1);
    } else {
        return;
    }

    const difference = nextQuantity - currentQuantity;
    if (difference === 0) return;

    product.quantity = nextQuantity;
    input.value = nextQuantity;

    if (totalPriceEl) {
        const currentTotal = totalPriceEl.dataset.price !== undefined
            ? number(totalPriceEl.dataset.price)
            : 0;

        const newTotal = currentTotal +
            (getProductPrice(product) * difference);

        totalPriceEl.innerText = newTotal.toLocaleString('fa-IR');
        totalPriceEl.dataset.price = newTotal;
    }

    updateBasketQuantity(difference);

    if (nextQuantity === 0) {
        localProducts = localProducts.filter(item => {
            return getProductCartKey(item) !== cartKey;
        });

        document.querySelectorAll('.addToCartBtns').forEach(button => {
            if (getContainerCartKey(button) === cartKey) {
                restoreProductAddButton(button);
            }
        });

        if (window.currentPage === 'cart') {
            document.querySelectorAll('.cartPages').forEach(item => {
                if (String(item.dataset.cartKey || '') === cartKey) {
                    item.remove();
                }
            });

            const packs = readArray('vafadarLocalStoragePacks');

            if (localProducts.length === 0 && packs.length === 0) {
                saveProducts(localProducts);
                window.location.href = url;
                return;
            }
        }

        if (popupFlag && parentItem) {
            const popup = orderBasket?.parentElement?.children[1];

            if (popup) {
                popup.classList.add('invisible', 'opacity-0');
            }

            parentItem.remove();
        }
    } else {
        syncProductQuantityControls(product);
    }

    saveProducts(localProducts);
    refreshBasketQuantity();
}

// --------------------------------------------------
// افزودن پکیج به سبد خرید
// --------------------------------------------------

function addPackToCart(btn) {
    const container = btn.closest('.addPackToCartBtn');
    if (!container) return;

    const packId = container.dataset.packId;
    if (!packId) return;

    if (cartLink) {
        cartLink.classList.remove('hidden');
    }

    btn.disabled = true;

    btn.innerHTML = `
        <div class="w-5 h-5 border-2 border-white
        border-t-(--primary-text-color) rounded-full animate-spin"></div>
    `;

    $.ajax({
        url: api + 'findPack/' + packId,
        type: 'GET',
        dataType: 'json',

        success: function (response) {
            const packs = readArray('vafadarLocalStoragePacks');

            response.id = response.id ?? response.pack_id ?? packId;
            response.title = getPackTitle(response);
            response.mainImg = getPackImage(response);
            response.count = getPackStock(response);

            const existing = packs.find(pack => {
                return String(getPackId(pack)) === String(packId);
            });

            const currentQuantity = number(existing?.quantity);
            const stock = getPackStock(response);

            if (stock < 1 || currentQuantity >= stock) {
                restorePackAddButton(container);
                return;
            }

            if (existing) {
                existing.quantity = currentQuantity + 1;

                Object.assign(existing, {
                    count: response.count,
                    stock: response.stock ?? response.count,
                    price: response.price ?? existing.price,
                    discunt: response.discunt ?? existing.discunt,
                    primary_price: response.primary_price ?? existing.primary_price,
                    secondary_price: response.secondary_price ?? existing.secondary_price
                });
            } else {
                response.quantity = 1;
                packs.push(response);
            }

            savePacks(packs);

            updateBasketQuantity(1);
            syncPackQuantityControls(existing || response);
        },

        error: function () {
            restorePackAddButton(container);
            console.log('failed to load pack data');
        }
    });
}
function restorePackAddButton(container) {
    if (!container) return;

    const stock = number(container.dataset.count);
    const unavailable = stock < 1;

    container.innerHTML = `
        <button
            type="button"
            ${unavailable ? 'disabled' : 'onclick="addPackToCart(this)"'}
            class="w-full p-3 h-full bg-(--light-green-btn)
            flex gap-2 justify-center items-center rounded-xl
            cursor-pointer transition-all duration-300 hover:bg-(--green-btn) group">

            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 576 512"
                class="lg:size-4 size-3 fill-(--primary-text-color)
                transition-all duration-300 group-hover:fill-white">
                <path d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 0 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 0 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 0 1-48 0zm80 0a56 56 0 1 0-112 0 56 56 0 0 0 112 0z"/>
            </svg>

            <span class="lg:text-sm text-[10px]
            text-(--primary-text-color) font-bold
            transition-all duration-300 group-hover:text-white">
                ${unavailable ? 'ناموجود' : 'افزودن به سبد خرید'}
            </span>
        </button>
    `;
}

function syncPackQuantityControls(pack) {
    const packId = getPackId(pack);
    const quantity = number(pack.quantity);
    const stock = getPackStock(pack);

    document.querySelectorAll('.addPackToCartBtn').forEach(container => {
        if (String(container.dataset.packId) !== String(packId)) {
            return;
        }

        container.dataset.count = String(stock);

        let input = container.querySelector('input[type="number"]');

        if (!input) {
            container.innerHTML = `
                <div class="w-full h-full p-2 bg-[#07563D]
                hover:bg-[#0B3F2F] text-white flex gap-2
                justify-center items-center rounded-xl">

                    <button type="button"
                        onclick="setPackCount(this)"
                        data-state="+"
                        class="w-1/3 text-white text-lg font-bold
                        flex justify-center items-center
                        ${quantity >= stock ? 'opacity-50 cursor-no-drop' : 'cursor-pointer'}"
                        ${quantity >= stock ? 'disabled' : ''}>
                        +
                    </button>

                    <input type="number"
                        class="w-1/3 text-white text-sm text-center outline-none in-fa"
                        readonly value="${quantity}">

                    <button type="button"
                        onclick="setPackCount(this)"
                        data-state="-"
                        class="w-1/3 text-white text-lg font-bold
                        flex justify-center items-center cursor-pointer">
                        -
                    </button>
                </div>
            `;
        } else {
            input.value = quantity;

            const plusButton = input.parentElement.children[0];

            if (quantity >= stock) {
                plusButton.disabled = true;
                plusButton.classList.add('opacity-50', 'cursor-no-drop');
            } else {
                plusButton.disabled = false;
                plusButton.classList.remove('opacity-50', 'cursor-no-drop');
            }
        }
    });
}

// --------------------------------------------------
// تغییر تعداد پکیج
// --------------------------------------------------

function setPackCount(btn) {
    const container = btn.closest('.addPackToCartBtn');
    if (!container) return;

    const packId = container.dataset.packId;
    if (!packId) return;

    localPacks = readArray('vafadarLocalStoragePacks');

    const pack = localPacks.find(item => {
        return String(getPackId(item)) === String(packId);
    });

    if (!pack) return;

    const input = btn.parentElement.querySelector('input[type="number"]');
    if (!input) return;

    const currentQuantity = number(pack.quantity);
    const stock = getPackStock(pack);

    let nextQuantity = currentQuantity;

    if (btn.dataset.state === '+') {
        if (currentQuantity >= stock) return;
        nextQuantity++;
    } else if (btn.dataset.state === '-') {
        nextQuantity = Math.max(0, currentQuantity - 1);
    } else {
        return;
    }

    const difference = nextQuantity - currentQuantity;
    if (difference === 0) return;

    pack.quantity = nextQuantity;
    input.value = nextQuantity;

    if (totalPriceEl) {
        const currentTotal = totalPriceEl.dataset.price !== undefined
            ? number(totalPriceEl.dataset.price)
            : 0;

        const newTotal = currentTotal +
            (getPackPrice(pack) * difference);

        totalPriceEl.innerText = newTotal.toLocaleString('fa-IR');
        totalPriceEl.dataset.price = newTotal;
    }

    updateBasketQuantity(difference);

    if (nextQuantity === 0) {
        localPacks = localPacks.filter(item => {
            return String(getPackId(item)) !== String(packId);
        });

        if (window.currentPage === 'cart') {
            document.querySelectorAll('.cartPages').forEach(item => {
                if (String(item.dataset.packId || '') === String(packId)) {
                    item.remove();
                }
            });

            const products = readArray('vafadarLocalStorageProducts');

            if (products.length === 0 && localPacks.length === 0) {
                savePacks(localPacks);
                window.location.href = url;
                return;
            }
        }

        if (popupFlag) {
            const parentItem = btn.closest('.parentItem');

            if (parentItem) {
                parentItem.remove();
            }
        }

        document.querySelectorAll('.addPackToCartBtn').forEach(button => {
            if (String(button.dataset.packId) === String(packId)) {
                restorePackAddButton(button);
            }
        });
    } else {
        document.querySelectorAll('.addPackToCartBtn').forEach(button => {
            if (String(button.dataset.packId) !== String(packId)) return;

            const otherInput = button.querySelector('input[type="number"]');

            if (otherInput) {
                otherInput.value = nextQuantity;
            }

            const plusButton = button.querySelector('[data-state="+"]');

            if (plusButton) {
                plusButton.disabled = nextQuantity >= stock;
            }
        });
    }

    savePacks(localPacks);
    refreshBasketQuantity();
}

// --------------------------------------------------
// نمایش ویژگی‌های انتخاب‌شده محصول
// --------------------------------------------------

function renderSelectedFeatures(features) {
    if (!Array.isArray(features) || !features.length) {
        return '';
    }

    return `
        <div class="flex flex-wrap items-center gap-2 mb-3">
            ${features.map(item => {
                if (item.feature === 'رنگ') {
                    return `
                        <div class="w-5 h-5 rounded-full border border-gray-300 shrink-0"
                            style="background-color:${item.value}"
                            title="${item.value}">
                        </div>
                    `;
                }

                return `
                    <span class="text-[11px] text-gray-500">
                        ${item.feature}: ${item.value}
                    </span>
                `;
            }).join('')}
        </div>
    `;
}

// --------------------------------------------------
// ساخت آیتم محصول در سبد کوچک
// --------------------------------------------------

function createProductPopupItem(product) {
    const element = document.createElement('div');

    const productId = getProductId(product);
    const stock = getProductStock(product);
    const quantity = number(product.quantity);
    const cartKey = getProductCartKey(product);

    const image = getProductImage(product);
    const title = getProductTitle(product);
    const price = getProductPrice(product);

    const imageUrl = image
        ? (typeof imgPath !== 'undefined' ? imgPath + image : image)
        : '';

    element.className = `
        bg-white rounded-2xl p-4 flex gap-4 items-center
        shadow-sm border border-(--border-color) parentItem
    `;

    element.innerHTML = `
        <div class="w-16 h-20 sm:w-20 sm:h-24 rounded-xl
            flex items-center justify-center shrink-0 overflow-hidden">
            <img src="${imageUrl}"
                class="size-full object-cover"
                alt="${title}">
        </div>

        <div class="flex-1 min-w-0 products">
            <h3 class="text-gray-600 text-sm sm:text-base truncate">
                ${title}
            </h3>

            ${renderSelectedFeatures(product.selected_features)}

            <div class="w-full bg-[#07563D] hover:bg-[#0B3F2F]
                text-white transition-all duration-300 group
                flex gap-2 justify-center items-center rounded-xl addToCartBtns"
                data-product-id="${productId}"
                data-cart-key="${cartKey}"
                data-feature-value-id="${product.feature_value_id || ''}"
                data-count="${stock}">

                <button type="button"
                    onclick="event.stopPropagation(); setCount(this)"
                    class="w-1/3 text-lg font-bold text-white
                    flex justify-center items-center
                    ${stock < 1 || quantity >= stock ? 'cursor-no-drop opacity-50' : 'cursor-pointer'}"
                    ${stock < 1 || quantity >= stock ? 'disabled' : ''}
                    data-state="+">
                    +
                </button>

                <input type="number"
                    class="w-1/3 text-sm text-center outline-none text-white in-fa"
                    readonly value="${quantity}">

                <button type="button"
                    onclick="event.stopPropagation(); setCount(this)"
                    class="w-1/3 text-lg font-bold text-white
                    flex justify-center items-center cursor-pointer"
                    data-state="-">
                    -
                </button>
            </div>
        </div>

        <div class="text-left shrink-0">
            <p class="text-gray-600 text-sm sm:text-base in-fa price">
                ${price.toLocaleString('fa-IR')}
            </p>
            <p class="text-xs text-gray-400">تومان</p>
        </div>
    `;

    return element;
}

// --------------------------------------------------
// ساخت آیتم پکیج در سبد کوچک
// --------------------------------------------------

function createPackPopupItem(pack) {
    const element = document.createElement('div');

    const packId = getPackId(pack);
    const stock = getPackStock(pack);
    const quantity = number(pack.quantity);

    const image = getPackImage(pack);
    const title = getPackTitle(pack);
    const price = getPackPrice(pack);

    const imageUrl = image
        ? (typeof imgPath !== 'undefined' ? imgPath + image : image)
        : '';

    element.className = `
        bg-white rounded-2xl p-4 flex gap-4 items-center
        shadow-sm border border-(--border-color) parentItem
    `;

    element.innerHTML = `
        <div class="w-16 h-20 sm:w-20 sm:h-24 shrink-0
            rounded-xl overflow-hidden bg-gray-100">
            <img src="${imageUrl}"
                class="size-full object-cover"
                alt="${title}">
        </div>

        <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">

            <div class="flex flex-col gap-1 min-w-0">
                <h3 class="font-bold text-gray-700 text-sm leading-6
                    whitespace-normal break-words">
                    ${title}
                </h3>

                <p class="text-xs text-gray-500 leading-5
                    max-h-10 overflow-hidden ellipsis-2">
                    ${pack.summary || pack.description || ''}
                </p>
            </div>

            <div class="w-full bg-[#07563D] hover:bg-[#0B3F2F]
                text-white transition-all duration-300 group
                flex gap-2 justify-center items-center rounded-xl addPackToCartBtn"
                data-pack-id="${packId}"
                data-count="${stock}">

                <button type="button"
                    onclick="setPackCount(this)"
                    data-state="+"
                    class="w-1/3 text-lg font-bold text-white
                    flex justify-center items-center
                    ${quantity >= stock ? 'opacity-50 cursor-no-drop' : 'cursor-pointer'}"
                    ${quantity >= stock ? 'disabled' : ''}>
                    +
                </button>

                <input type="number"
                    class="w-1/3 text-sm text-center outline-none text-white in-fa"
                    readonly value="${quantity}">

                <button type="button"
                    onclick="setPackCount(this)"
                    data-state="-"
                    class="w-1/3 text-lg font-bold text-white
                    flex justify-center items-center cursor-pointer">
                    -
                </button>
            </div>
        </div>

        <div class="shrink-0 self-start text-left min-w-[65px]">
            <p class="font-bold text-gray-700 text-sm in-fa price whitespace-nowrap">
                ${price.toLocaleString('fa-IR')}
            </p>
            <p class="text-xs text-gray-400">تومان</p>
        </div>
    `;

    return element;
}

// --------------------------------------------------
// نمایش سبد خرید کوچک
// --------------------------------------------------

if (orderBasket) {
    orderBasket.addEventListener('click', () => {
        const popup = orderBasket.parentElement.children[1];

        const parentCart = orderBasket.parentElement.querySelector(
            '.parentHeaderCarts'
        );

        if (!popup) return;

        localProducts = readArray('vafadarLocalStorageProducts');
        localPacks = readArray('vafadarLocalStoragePacks');

        const hasProducts = localProducts.length > 0;
        const hasPacks = localPacks.length > 0;

        if (hasProducts || hasPacks) {
            if (popup.classList.contains('invisible')) {
                popupFlag = true;

                popup.classList.remove('invisible', 'opacity-0');

                if (parentCart) {
                    parentCart.innerHTML = '';

                    localProducts.forEach(product => {
                        parentCart.append(
                            createProductPopupItem(product)
                        );
                    });

                    localPacks.forEach(pack => {
                        parentCart.append(
                            createPackPopupItem(pack)
                        );
                    });
                }
            } else {
                popup.classList.add('invisible', 'opacity-0');
                popupFlag = false;
            }
        } else {
            popup.classList.remove('invisible', 'opacity-0');

            if (parentCart) {
                parentCart.innerHTML = `
                    <div class="w-full flex flex-col items-center
                        justify-center gap-2 p-5 border border-gray-300
                        rounded-md cursor-pointer">

                        <h2 class="text-center lg:text-lg
                            font-bold text-gray-400">
                            سبد خرید خالی است
                        </h2>

                        <svg class="w-[29px] h-[29px] text-gray-400"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">

                            <path stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312" />
                        </svg>
                    </div>
                `;
            }

            if (cartLink) {
                cartLink.classList.add('hidden');
            }

            popupFlag = true;
        }
    });

    // بستن پاپ‌آپ با کلیک بیرون از آن
    document.addEventListener('click', event => {
        const popup = orderBasket.parentElement.children[1];

        if (!popup) return;

        if (
            !orderBasket.contains(event.target) &&
            !popup.contains(event.target)
        ) {
            popupFlag = false;
            popup.classList.add('invisible', 'opacity-0');
        }
    });
}