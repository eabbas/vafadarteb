<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\role;
use App\Models\role_user;
use App\Models\permision;
use App\Models\role_permision;
use App\Models\discunt_code;
use App\Models\headerSetting;
use App\Models\hero;
use App\Models\category;
use App\Models\product;
use App\Models\address;
use App\Models\brand;
use App\Models\order;
use App\Models\cart;
use App\Models\advertisement;
use App\Models\product_labels;
use App\Models\phone_code;
use App\Models\staticUser;
use App\Models\support_information;
use App\Models\banner;
use App\Models\attribute;
use App\Models\product_category;
use App\Models\product_media;
use App\Models\product_attribute;
use App\Models\package;
use App\Models\attribute_package;
use App\Models\package_media;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Log;
use Illuminate\Support\Facades\DB;
use App\Models\product_attributes;
use App\Models\package_attribute;
class ProductController extends Controller
{
    public function create(){
        $categories = category::all();
        
        // $brands = brand::all()->all();
        $brands = brand::all();
        // dd($brands);
        // array_shift($categories);
        return view('product.create',['categories'=>$categories,'brands'=>$brands ,'categoriesData' => $this->buildCategoriesData($categories)]);
        // dd('create');
    }
    // public function store(Request $request ,product $product){

    //         dd($request->all());
    //     $validation=$request->validate([
    //         'title'=>['required'],
    //     ],[
    //         "title.required"=>"عنوان محصول را پرکنید",
    //     ]);

    //     if(isset($request['is_active'])){
    //         $is_active=1;
    //     }else{
    //         $is_active=0;
    //     }
    //     if(isset($request['show_in_home'])){
    //         $show_in_home=1;
    //     }else{
    //         $show_in_home=0;
    //     }
    //     if(isset($request['featured'])){
    //         $featured=1;
    //     }else{
    //         $featured=0;
    //     }
    //     // ایجاد محصول
    //     $createdProduct=product::create([
    //         'title'=>$validation['title'],
    //         'description'=>$request['description'],
    //         'summary'=>$request->summary,
    //         'brand_id'=>$request->brand_id,
    //         'is_active'=>$is_active,
    //         'show_in_home'=>$show_in_home,
    //         'featured'=>$featured,
    //         'slug'=>$request->slug,
    //         'stock'=>$request['stock'],
    //         'price'=>$request['price'],
    //         'discunt'=>$request->discunt,
    //     ]);

    //     //ذخیره کردن عکس اصلی برای پروداکت
    //     if(isset($request['mainImage'])){
    //         $fullName=Str::uuid().$request->mainImage->getClientOriginalName();
    //         $extension=$request->mainImage->getClientOriginalExtension();
    //         $request->mainImage->storeAs('product_medias',"$fullName","public");
    //         product_media::create([
    //             'path'=>$fullName,
    //             'product_id'=>$createdProduct->id,
    //             'is_main'=>1,
    //             'is_active'=>1,
    //             'type'=>$extension,
    //         ]);
    //     }

    //     //ذخیره کردن عکس های گالری
    //     if(isset($request['gallery'])){

    //         foreach ($request->gallery as $image) {
    //             $fullNameGallery=Str::uuid().$image->getClientOriginalName();
    //             $extensionGallery=$image->getClientOriginalExtension();
    //             $image->storeAs('product_medias',"$fullNameGallery","public");
    //             product_media::create([
    //                 'path'=>$fullNameGallery,
    //                 'product_id'=>$createdProduct->id,
    //                 'is_main'=>0,
    //                 'is_active'=>1,
    //                 'type'=>$extensionGallery,
    //             ]);
    //         }
    //     }
        
    //     //ایجاد کتگوری پروداکت
    //     $createdProductCategory=product_category::create([
    //         'product_id'=>$createdProduct->id,
    //         'category_id'=>$request->category,
    //     ]);



    //     if(isset($request['attributes_id'])){
    //         foreach ($request['attributes_id'] as $key => $id) {
    //             product_attribute::create([
    //                 'product_id'=>$createdProduct->id,
    //                 'attribute_id'=>$id,
    //                 'value'=>$request['attributes_value'][$key],
    //             ]);
    //         }
    //     }
        

    //     return to_route('product.list');


    //     // dd('store');
    // }
    public function store(Request $request, product $product)
    {
        // dd($request->all());
        $validation = $request->validate([
            'title' => ['required'],
        ], [
            'title.required' => 'عنوان محصول را پرکنید',
        ]);

        $is_active = $request->has('is_active') ? 1 : 0;
        $show_in_home = $request->has('show_in_home') ? 1 : 0;
        $featured = $request->has('featured') ? 1 : 0;
        $uploadedFiles = [];
        // ایجاد محصول
        $createdProduct = product::create([
            'title' => $validation['title'],
            'description' => $request->description,
            'summary' => $request->summary,
            'brand_id' => $request->brand_id,
            'is_active' => $is_active,
            'show_in_home' => $show_in_home,
            'featured' => $featured,
            // 'slug' => $request->slug,
            'stock' => $request->stock,
            'price' => $request->price,
            'discunt' => $request->discunt,
        ]);

        // // ذخیره تصویر اصلی
        // if ($request->hasFile('mainImage')) {
        //     $image = $request->file('mainImage');

        //     $fullName = Str::uuid() . $image->getClientOriginalName();
        //     $extension = $image->getClientOriginalExtension();

        //     $image->storeAs('product_medias', $fullName, 'public');

        //     product_media::create([
        //         'path' => $fullName,
        //         'product_id' => $createdProduct->id,
        //         'is_main' => 1,
        //         'is_active' => 1,
        //         'type' => $extension,
        //     ]);
        // }

        // // ذخیره تصاویر گالری
        // if ($request->hasFile('gallery')) {
        //     foreach ($request->file('gallery') as $image) {
        //         $fullName = Str::uuid() . $image->getClientOriginalName();
        //         $extension = $image->getClientOriginalExtension();

        //         $image->storeAs('product_medias', $fullName, 'public');

        //         product_media::create([
        //             'path' => $fullName,
        //             'product_id' => $createdProduct->id,
        //             'is_main' => 0,
        //             'is_active' => 1,
        //             'type' => $extension,
        //         ]);
        //     }
        // }

        // تصویر اصلی اختیاری
        if ($request->hasFile('mainImage')) {
            $this->storeMedia(
                $createdProduct->id,
                $request->file('mainImage'),
                true,
                $uploadedFiles
            );
        }

        // گالری اختیاری
        foreach ($request->gallery ?? [] as $image) {
            $this->storeMedia(
                $createdProduct->id,
                $image,
                false,
                $uploadedFiles
            );
        }



        // دریافت دسته‌بندی‌ها
        $categoryIds = $request->input('category_ids', []);

        // سازگاری با فرم قبلی که فقط یک category ارسال می‌کرد
        if (empty($categoryIds) && $request->filled('category')) {
            $categoryIds = [$request->category];
        }

        $categoryIds = $this->getProductCategoryIds($categoryIds);

        // ذخیره دسته‌بندی‌های محصول
        foreach ($categoryIds as $categoryId) {
            product_category::create([
                'product_id' => $createdProduct->id,
                'category_id' => $categoryId,
            ]);
        }

        // آماده‌سازی ویژگی‌های عمومی
        $attributes = [];

        foreach ($request->input('attributes_id', []) as $key => $id) {
            $value = $request->input("attributes_value.$key");

            if ($value !== null && trim((string) $value) !== '') {
                $attributes[] = [
                    'attribute_id' => $id,
                    'values' => [$value],
                ];
            }
        }

        // ذخیره ویژگی‌های عمومی
        $this->saveProductAttributes(
            $createdProduct->id,
            $attributes
        );

        // ذخیره پکیج‌ها
        $this->savePackages(
            $createdProduct->id,
            $request->input('packages', [])
        );

        // ذخیره ویژگی‌های چندسطحی
        $this->saveProductFeatures(
            $createdProduct->id,
            $request->input('product_features', [])
        );

        return to_route('product.list');
    }
    // public function list(){
    //     $products=product::all();
    //     foreach ($products as $product) {
    //         $result= brand::where('id',$product->brand_id)->first();
    //         if($result){
    //             $product->brand_id=brand::find($product->brand_id)->title;
    //         }else{
    //             $product->brand_id='ندارد';
    //         }
    //         $product->categories;
    //         $product->medias;
    //         foreach ($product['medias'] as $media) {
    //             if($media->is_main==1){
    //                 $product->is_main_media=$media->path;
    //             }
    //         }
    //         if ($product->discunt) {
    //             $campare = $product->price - $product->discunt;
    //             $x = $campare / $product->price;
    //             $product->percent = intval($x * 100);
    //         }
    //     }

    //     return view("product.list",['products'=>$products]);
    //     // dd('list');
    // }
    public function list()
    {
        $categories = category::with('products')
            ->has('products')
            ->get();

        $products = product::with('medias')->get();

        foreach ($products as $product) {
            $mainMedia = $product->medias->firstWhere('is_main', true);

            $product->image = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';
        }
        $brands = brand::all();
        return view('product.list', [
            'categories' => $categories,
            'products' => $products,
            'cartCount' => 0,
            'brands' => $brands,
        ]);
    }
    // public function single(product $product){
    //     $result= brand::where('id',$product->brand_id)->first();
    //     if($result){
    //         $product->brand_id=brand::find($product->brand_id)->title;
    //     }else{
    //         $product->brand_id='ندارد';
    //     }
    //     $product->categories;
    //     $product->medias;
    //     $packages=$product->packages;
    //     $product->attributes;
    //     foreach ($product->packages as $package) {
    //         $package->attributes;
    //         // $package->medias;
    //     }
    //     // $is_main='';
    //     // $gallery=[];
    //     // foreach ($product->medias as $media) {
    //     //     if($media->is_main==1){
    //     //         $is_main=$media->path;
    //     //     }else{
    //     //         $gallery[]=$media->path;
    //     //     }
    //     // }
    //     // $product->is_main=$is_main;
    //     // $product->gallery=$gallery;
    //     // dd($product);
    //     return view("product.single",['product'=>$product]);
    //     // dd('single');
    // }

    // public function single(product $product)
    // {
    //     $product->load([
    //         'categories',
    //         'medias',
    //         'productAttributes.attribute',
    //         'carts',
    //     ]);

    //     $category = $product->categories->first();

    //     // ویژگی‌های محصول
    //     $productFeatures = $this->buildProductFeatureTree((int) $product->id);

    //     // تصویر اصلی
    //     $mainMedia = $product->medias->firstWhere('is_main', 1);

    //     $mainImage = $mainMedia
    //         ? asset('storage/' . $mainMedia->media_path)
    //         : asset('storage/images/noImage.png');

    //     // تصاویر گالری
    //     $galleryMedia = $product->medias->where('is_main', 0);

    //     // قیمت و تخفیف محصول
    //     $hasDiscount = (bool) $product->discunt;

    //     $discountPercent = (
    //         $hasDiscount &&
    //         $product->price > 0
    //     )
    //         ? (int) round($product->discunt)
    //         : 0;

    //     // سبد خرید کاربر
    //     $cart = Auth::check()
    //         ? $product->carts
    //             ->where('user_id', Auth::id())
    //             ->whereNull('order_id')
    //             ->first()
    //         : null;

    //     $inCart = (bool) $cart;
    //     $cartQuantity = $cart?->quantity ?? 0;

    //     $attributes = [];
    //     $variants = [];

    //     // ویژگی‌های عمومی محصول
    //     foreach ($product->productAttributes as $attribute) {
    //         if (!$attribute->attribute) {
    //             continue;
    //         }

    //         $attributes[] = [
    //             'key' => $attribute->attribute->key,
    //             'value' => $attribute->value,
    //         ];
    //     }

    //     // ویژگی‌های محصول به‌عنوان تنوع
    //     if ($product->productAttributes->isNotEmpty()) {
    //         foreach ($product->productAttributes as $attribute) {
    //             if (!$attribute->attribute) {
    //                 continue;
    //             }

    //             $variants[] = [
    //                 'key' => $attribute->attribute->key,
    //                 'value' => $attribute->value,
    //                 'price' => $product->price,
    //                 'discunt' => $product->discunt,
    //             ];
    //         }
    //     }

    //     // پکیج‌ها و ویژگی‌های آن‌ها
    //     foreach ($product->packages as $package) {
    //         foreach ($package->packageAttributes as $packAttribute) {
    //             if (!$packAttribute->attribute) {
    //                 continue;
    //             }

    //             $variants[] = [
    //                 'key' => $packAttribute->attribute->key,
    //                 'value' => $packAttribute->value,
    //                 'price' => $package->price,
    //                 'discunt' => $package->discunt,
    //             ];
    //         }
    //     }

    //     $product->setAttribute('attributes', $attributes);
    //     $product->setAttribute('variants', $variants);
    //     $product->setAttribute('product_features', $productFeatures);







    //     $comments=staticUser::all();
    //     $support_informations=support_information::all();
    //     $logo = headerSetting::first();
    //     $banner = banner::first();
    //     $hero = hero::first();
    //     $product_label = product_labels::first();
    //     $advertisement = advertisement::first();
    //     // $product=product::find(8);
    //     $user=Auth::user();
    //     $flag=false;
    //     $localCash='cashSave';
    //     if($localCash=='cashSave'){
    //         if($user){
    //             $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
    //             if(count($user->carts)>0){
    //                 foreach ($user->carts as $cart) {
    //                     if($cart->product->medias){
    //                         foreach ($cart->product->medias as $media) {
    //                             if($media->is_main==1){
    //                                 $cart->product->path=$media->path;
    //                             }
    //                         }
    //                     }
    //                     if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
    //                         $campare = $cart->product->price - $cart->product->discunt;
    //                         $x = $campare / $cart->product->price;
    //                         $cart->product->percent = intval($x * 100);
    //                     }
                        
                        
    //                 }
    //             }
    //             $is_mainpicture='';
    //             $galleryPicture=[];
    //         }
    //     }
    //     $parentCategories=category::where('parent_id',0)->get();
    //     $subCats=$this->recursiveCategory1();
    //     $brands=brand::where('show_in_home',1)->get();

    //     $categories = category::has('products')->get();
    //     $category_products=[];
    //     if(isset($categories[0]->products)){
    //         foreach ($categories[0]->products as $product) {
    //             foreach($product->medias as $media){
    //                 if($media->is_main!=1){
    //                     $product->is_main_image=$media->path;
    //                 }else{
    //                     $product->is_main_image=$media->path;
    //                 }
    //             }
    //             $category_products[]=$product;
    //         }
    //     }
    //     $products=product::all();
    //     foreach ($products as $product) {
    //         foreach ($product->medias as $media) {
    //             if($media->is_main!=1){
    //                 $product->is_main_image=$media->path;
    //             }else{
    //                 $product->is_main_image=$media->path;
    //             }
    //         }
    //     }







    //     dd($product);
    //     return view('product.single', [
    //         'product' => $product,
    //         'category' => $category,
    //         'mainImage' => $mainImage,
    //         'galleryMedia' => $galleryMedia,
    //         'discountPercent' => $discountPercent,
    //         'cartQuantity' => $cartQuantity,
    //         'hasSecondary' => $hasDiscount,
    //         'inCart' => $inCart,
    //         'user'=>$user,
    //         'logo'=>$logo ,
    //         'hero'=>$hero ,
    //         'SI'=>$support_informations ,
    //         'advertisement'=>$advertisement,
    //         'product_label'=>$product_label,
    //         'comments'=>$comments,
    //         'banner'=>$banner,
    //         'products'=>$products,
    //         'localCash'=>$localCash,
    //         'parentCategories'=>$parentCategories,
    //         'categories'=>$categories,
    //         'category_products'=>$category_products,
    //         'subCats'=>$subCats,
    //         'brands'=>$brands,
    //     ]);
    // }


    public function single(product $product)
    {
        $product->load([
            'categories',
            'medias',
            'productAttributes.attribute',
            'carts',
            'brand',
        ]);

        $category = $product->categories->first();

        // درخت ویژگی‌ها همراه شناسه و موجودی هر مقدار برای انتخاب ترکیب در صفحه محصول
        $productFeatures = $this->buildProductFeatureTree((int) $product->id);

        $mainMedia = $product->medias->firstWhere('is_main', true);

        $mainImage = $mainMedia
            ? asset('storage/' . $mainMedia->media_path)
            : asset('storage/images/noImage.png');

        $galleryMedia = $product->medias->where('is_main', false);

        $hasSecondary = (bool) $product->discunt;

        $discountPercent = (
            $hasSecondary &&
            $product->price > 0
        )
            ? (int) round(
                (1 - $product->discunt / $product->price) * 100
            )
            : 0;

        $cart = Auth::check()
            ? $product
                ->carts
                ->where('user_id', Auth::id())
                ->whereNull('order_id')
                ->first()
            : null;

        $inCart = (bool) $cart;
        $cartQuantity = $cart?->quantity ?? 0;

        $attributes = [];
        $variants = [];

        foreach ($product->productAttributes as $attribute) {
            if (!$attribute->attribute) {
                continue;
            }

            $attributes[] = [
                'key' => $attribute->attribute->key,
                'value' => $attribute->value,
            ];
        }

        if ($product->productAttributes->isNotEmpty()) {
            $firstAttribute = $product->productAttributes->first();

            if ($firstAttribute->attribute) {
                $variants[] = [
                    'key' => $firstAttribute->attribute->key,
                    'value' => $firstAttribute->value,
                    'price' => $product->price,
                    'discunt' => $product->discunt,
                ];
            }
        }

        $product->setAttribute('attributes', $attributes);
        $product->setAttribute('variants', $variants);
        $product->setAttribute('product_features', $productFeatures);

        $comments = staticUser::all();
        $support_informations = support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();

        $user = Auth::user();
        $flag = false;
        $localCash = 'cashSave';

        if ($localCash == 'cashSave') {
            if ($user) {
                $user->load([
                    'carts' => function ($query) {
                        $query->whereNull('order_id');
                    }
                ]);

                if (count($user->carts) > 0) {
                    foreach ($user->carts as $cartItem) {

                        if ($cartItem->product && $cartItem->product->medias) {
                            foreach ($cartItem->product->medias as $media) {
                                if ($media->is_main == 1) {
                                    $cartItem->product->path = $media->media_path;
                                }
                            }
                        }

                        if (
                            $cartItem->product &&
                            $cartItem->product->discunt != null &&
                            $cartItem->product->discunt > 0 &&
                            $cartItem->product->price > 0
                        ) {
                            $campare = $cartItem->product->price - $cartItem->product->discunt;
                            $x = $campare / $cartItem->product->price;
                            $cartItem->product->percent = intval($x * 100);
                        }
                    }
                }

                $is_mainpicture = '';
                $galleryPicture = [];
            }
        }

        $parentCategories = category::where('parent_id', 0)->get();
        $subCats = $this->recursiveCategory1();
        $brands = brand::where('show_in_home', 1)->get();

        $categories = category::has('products')->get();

        $category_products = [];

        if (isset($categories[0]->products)) {
            foreach ($categories[0]->products as $item) {
                foreach ($item->medias as $media) {
                    if ($media->is_main != 1) {
                        $item->is_main_image = $media->media_path;
                    } else {
                        $item->is_main_image = $media->media_path;
                    }
                }

                $category_products[] = $item;
            }
        }

        $products = product::all();

        foreach ($products as $item) {
            foreach ($item->medias as $media) {
                if ($media->is_main != 1) {
                    $item->is_main_image = $media->media_path;
                } else {
                    $item->is_main_image = $media->media_path;
                }
            }
        }


        $prepareProduct = function ($product) {

            if (!$product) {
                return;
            }

            // ویژگی‌ها و قیمت پیش‌فرض محصول متغیر
            $this->applyDefaultVariant($product);

            // دریافت تصویر اصلی محصول
            $mainImage = $product->medias
                ->firstWhere('is_main', 1);

            // اگر تصویر اصلی ثبت نشده بود، اولین تصویر را انتخاب کن
            if (!$mainImage) {
                $mainImage = $product->medias->first();
            }

            if ($mainImage) {
                $product->is_main_image = $mainImage->media_path;
                $product->path = $mainImage->media_path;
            } else {
                $product->is_main_image = null;
                $product->path = null;
            }

            // محاسبه درصد تخفیف
            $price = (float) $product->price;
            $discount = (float) $product->discunt;

            $product->percent = (
                $price > 0 &&
                $discount > 0 &&
                $discount < $price
            )
                ? (int) round((($price - $discount) / $price) * 100)
                : 0;
        };

    
        $newProducts = product::with('medias')
            ->latest('created_at')
            ->take(8)
            ->get();

        foreach ($newProducts as $newProduct) {
            $prepareProduct($newProduct);
        }


        return view('product.single', [
            'product' => $product,
            'category' => $category,
            'mainImage' => $mainImage,
            'galleryMedia' => $galleryMedia,
            'discountPercent' => $discountPercent,
            'cartQuantity' => $cartQuantity,
            'hasSecondary' => $hasSecondary,
            'inCart' => $inCart,
            'user' => $user,
            'logo' => $logo,
            'hero' => $hero,
            'SI' => $support_informations,
            'advertisement' => $advertisement,
            'product_label' => $product_label,
            'comments' => $comments,
            'banner' => $banner,
            'products' => $products,
            'localCash' => $localCash,
            'newProducts' => $newProducts,
            'parentCategories' => $parentCategories,
            'categories' => $categories,
            'category_products' => $category_products,
            'subCats' => $subCats,
            'brands' => $brands,
        ]);
    }



    // public function singlePackage(Package $package){
    //     $package->product;
    //     $result= brand::where('id',$package->product->brand_id)->first();
    //     if($result){
    //         $package->product->brand_id=brand::find($package->product->brand_id)->title;
    //     }else{
    //         $package->product->brand_id='ندارد';
    //     }
    //     $package->product->categories;

    //     $package->medias;
    //     $packages=$package->packages;
    //     $package->attributes;
    //     return view("product.singlePackage",['package'=>$package ]);
    //     // dd('single');
    // }
    // public function edit(product $product){
    //     $categories = category::all();
    //     $categories = $categories->all();
    //     array_shift($categories);
    //     $brands = brand::all()->pluck('title','id')->all();
    //     $product->categories;
    //     $product->medias;
    //     $product->attributes;
    //     $packages=$product->packages;
    //     foreach ($product->packages as $package) {
    //         $package->attributes;
    //         // $package->medias;
    //     }
    //     // dd($product->packages);
    //     return view('product.edit',['categories'=>$categories,'brands'=>$brands,'product'=>$product]);
    //     // dd('edit');
    // }
    
    public function edit(product $product)
    {
        // $request->validate([
        //     'id' => ['required', 'integer', 'exists:products,id'],
        // ]);

        $product = product::with([
            'medias',
            'categories',
        ])->findOrFail($product->id);

        $product->brand;
        //        $product->publication;
        $product->medias->each(function ($media) {
            $media->url = asset('storage/' . $media->media_path);
            $media->media_path = $media->media_path;
        });

        // ویژگی‌های عمومی
        $attributes = $this->groupAttributes(
            product_attributes::where('product_id', $product->id)->get()
        );

        // // ویژگی‌های پکیج‌ها
        // $packageAttributes = package_attribute::where(
        //     'product_id',
        //     $product->id
        // )->get()->groupBy('package_id');

        // $packages = package::where('product_id', $product->id)
        //     ->get()
        //     ->map(function ($package) use ($packageAttributes) {
        //         return [
        //             'count' => $package->count,
        //             'price' => $package->price,
        //             'discunt' => $package->discunt,
        //             'attributes' => $this->groupAttributes(
        //                 $packageAttributes->get($package->id, collect())
        //             ),
        //         ];
        //     })
        //     ->values();

        // درخت ویژگی‌های محصول
        $productFeatures = $this->buildProductFeatureTree($product->id);

        $productData = $product->toArray();

        $productData['attributes'] = $attributes;
        $productData['media'] = $product->medias->values();
        // $productData['packages'] = $packages;
        $productData['product_features'] = $productFeatures;

        $categories = category::with('attributes')->get();
        $brands=brand::all();
        return response()->json([
            'product' => $productData,
            'brands' => $brands,

            'cats' => $categories->map(fn($category) => [
                'id' => $category->id,
                'title' => $category->title,
            ])->values(),
            'catIds' => $product->categories->pluck('id'),
            'categoriesData' => $this->buildCategoriesData($categories),
        ]);
    }

    // public function update(Request $request ,product $product){
    //     // dd($request->all());


    //     //////قسمت اپدیت و فیلد های اصلی محصول
    //     $product["title"]=$request['title'];
    //     $product["description"]=$request['description'];
    //     $product["summary"]=$request['summary'];
    //     $product["brand_id"]=$request['brand_id'];
    //     $product["slug"]=$request['slug'];
    //     $product["discunt"]=$request['discunt'];
    //     $product["price"]=$request['price'];
    //     $product["stock"]=$request['stock'];
    //     $product["is_active"]=$request['is_active'];
    //     $product["featured"]=$request['featured'];
    //     $product["show_in_home"]=$request['show_in_home'];
    //     $product->save();
    //     ////
    //     // $product["category"]=$request['category'];
    //     ////


    //     //////   قسمت حذف و ایجاد مدیا های محصول   

    //     if(isset($request['deletedProductMedias'])){
    //         foreach ($request['deletedProductMedias'] as $media_id) {
    //             $medias=product_media::where('id',$media_id)->get();
    //             foreach ($medias as $media) {
    //                 Storage::disk('public')->delete("product_medias/".$media->path);
    //                 $media->delete();
    //             }
    //         }

    //     }

    //     if(isset($request['is_main'])){
    //         $media=product_media::where('product_id',$product->id)->where('is_main',1)->first();
    //         if($media){
    //             $media->is_main=0;
    //             $media->save();
    //         }
    //         $fullName=Str::uuid().$request->is_main->getClientOriginalName();
    //         $extension=$request->is_main->getClientOriginalExtension();
    //         $request->is_main->storeAs("product_medias","$fullName","public");
    //         product_media::create([
    //             'path'=>$fullName,
    //             'type'=>$extension,
    //             'product_id'=>$product->id,
    //             'is_main'=>1,
    //             'is_active'=>1,
    //         ]);
    //     }
    //     if(isset($request['gallery'])){
    //         foreach ($request['gallery'] as $gallery) {
    //             $fullName=Str::uuid().$gallery->getClientOriginalName();
    //             $extension=$gallery->getClientOriginalExtension();
    //             $gallery->storeAs("product_medias","$fullName","public");
    //             product_media::create([
    //             'path'=>$fullName,
    //             'type'=>$extension,
    //             'product_id'=>$product->id,
    //             'is_main'=>0,
    //             'is_active'=>1,
    //             ]);
    //         }
    //     }

    //     /////// قسمت حذف و ایجاد اتریبیوت های محصول
    //     if(isset($request['deletedProductAttributes'])){
    //         foreach ($request['deletedProductAttributes'] as $attribute_id) {
    //             $att=product_attribute::find($attribute_id);
    //             if($att){
    //                 $att->delete();
    //             }
    //         }

    //     }

    //     // if(isset($request['attributes'])){
    //     //     foreach ($request['attributes'] as $att_id => $atts_array) {
    //     //         foreach ($atts_array as $attribute_value) {
    //     //             product_attribute::create([
    //     //                 'product_id'=>$product->id,
    //     //                 'attribute_id'=>$att_id,
    //     //                 'value'=>$attribute_value,
    //     //             ]);
    //     //         }
    //     //     }
    //     // }
    //     if(isset($request['attributes_id'])){
    //         foreach ($request['attributes_id'] as $key => $id) {
    //             product_attribute::create([
    //                 'product_id'=>$product->id,
    //                 'attribute_id'=>$id,
    //                 'value'=>$request['attributes_value'][$key],
    //             ]);
    //         }
    //     }

 
    //     ////// آپدیت و جذف مدیا ها و اتریبیوت پکیج های قدیمی 
    //     if(isset($request['createdPackages'])){
    //         foreach ($request['createdPackages'] as $package_id => $oldpackage) {
    //             $package=package::find($package_id);
    //             // $package["description"]=$oldpackage['description'];
    //             // $package["summary"]=$oldpackage['summary'];
    //             $package["stock"]=$oldpackage['stock'];
    //             $package["price"]=$oldpackage['price'];
    //             $package["discunt"]=$oldpackage['discunt'];
    //             $package["is_active"]=$oldpackage['is_active'];
    //             // $package["featured"]=$oldpackage['featured'];
    //             $package->save();
    //             // if(isset($oldpackage['attributes'])){
    //             //     foreach ($oldpackage['attributes'] as $att_id => $atts_array) {
    //             //         foreach ($atts_array as $attribute_value) {
    //             //             attribute_package::create([
    //             //                 'attribute_id'=>$att_id,
    //             //                 'package_id'=>$package->id,
    //             //                 'value'=>$attribute_value,
    //             //             ]);
    //             //         }
    //             //     }
    //             // }
    //             if(isset($oldpackage['attribute_id'])){
    //                 foreach ($oldpackage['attribute_id'] as $key => $id) {
    //                     attribute_package::create([
    //                         'attribute_id'=>$id,
    //                         'package_id'=>$package->id,
    //                         'value'=>$oldpackage['attribute_value'][$key],
    //                     ]);
    //                 }
    //             }
                                
    //             // //ذخیره عکس پکیچ ها
    //             // if(isset($oldpackage['is_main'])){
    //             //     $fullName=Str::uuid().$oldpackage['is_main']->getClientOriginalName();
    //             //     $extension=$oldpackage['is_main']->getClientOriginalExtension();
    //             //     $oldpackage['is_main']->storeAs('package_medias',"$fullName","public");
    //             //     package_media::create([
    //             //         'path'=>$fullName,
    //             //         'package_id'=>$package->id,
    //             //         'is_main'=>1,
    //             //         'is_active'=>1,
    //             //         'type'=>$extension,
    //             //     ]);
    //             // }

    //             // //ذخیره کردن عکس های گالری
    //             // if(isset($oldpackage['gallery'])){
    //             //     foreach ($oldpackage['gallery'] as $image) {
    //             //         $fullName=Str::uuid().$image->getClientOriginalName();
    //             //         $extension=$image->getClientOriginalExtension();
    //             //         $image->storeAs('package_medias',"$fullName","public");
    //             //         package_media::create([
    //             //             'path'=>$fullName,
    //             //             'package_id'=>$package->id,
    //             //             'is_main'=>0,
    //             //             'is_active'=>1,
    //             //             'type'=>$extension,
    //             //         ]);
    //             //     }
    //             // }

    //         }
    //     }

    //     // if(isset($request['deletedPackageMedias'])){
    //     //     foreach ($request['deletedPackageMedias'] as $media_id) {
    //     //         $medias=package_media::where('id',$media_id)->get();
    //     //         foreach ($medias as $media) {
    //     //             Storage::disk('public')->delete("package_medias/".$media->path);
    //     //             $media->delete();
    //     //         }
    //     //     }
    //     // }
    //     /////// قسمت حذف و ایجاد اتریبیوت های محصول
    //     if(isset($request['deletedPackageAttributes'])){
    //         foreach ($request['deletedPackageAttributes'] as $attribute_id) {
    //             attribute_package::find($attribute_id)->delete();
    //         }

    //     }

        

    //     if(isset($request['deleteCreatedPackage'])){
    //         foreach ($request['deleteCreatedPackage'] as $package_id) {
    //             $package=package::find($package_id); 
    //             // $medias=package_media::where('package_id',$package_id)->get();
    //             // foreach ($medias as $media) {
    //             //     Storage::disk('public')->delete("package_medias/".$media->path);
    //             //     $media->delete();
    //             // }
    //             attribute_package::where('package_id',$package->id)->delete();
    //             $package->delete();
    //         }
    //     }


    //     ///// ایجاد پکیج جدید 

    //     if(isset($request['packages'])){

    //         foreach ($request->packages as $package) {
    //             if(isset($package['is_active'])){
    //                 $is_active=1;
    //             }else{
    //                 $is_active=0;
    //             }
    //             // if(isset($package['featured'])){
    //             //     $featured=1;
    //             // }else{
    //             //     $featured=0;
    //             // }

    //             // ذخیره پکیچ
    //             $creratedPackage=package::create([
    //                 'product_id'=>$product->id,
    //                 // 'description'=>$package['description'],
    //                 // 'summary'=>$package['summary'],
    //                 'is_active'=>$is_active,
    //                 'stock'=>$package['stock'],
    //                 'price'=>$package['price'],
    //                 'discunt'=>$package['discunt'],
    //                 // 'featured'=>$featured,
    //             ]);
                
    //             // //ذخیره عکس پکیچ ها
    //             // if(isset($package['is_main'])){
    //             //     $fullName=Str::uuid().$package['is_main']->getClientOriginalName();
    //             //     $extension=$package['is_main']->getClientOriginalExtension();
    //             //     $package['is_main']->storeAs('package_medias',"$fullName","public");
    //             //     package_media::create([
    //             //         'path'=>$fullName,
    //             //         'package_id'=>$creratedPackage->id,
    //             //         'is_main'=>1,
    //             //         'is_active'=>1,
    //             //         'type'=>$extension,
    //             //     ]);
    //             // }

    //             // //ذخیره کردن عکس های گالری
    //             // if(isset($package['gallery'])){

    //             //     foreach ($package['gallery'] as $image) {
    //             //         $fullName=Str::uuid().$image->getClientOriginalName();
    //             //         $extension=$image->getClientOriginalExtension();
    //             //         $image->storeAs('package_medias',"$fullName","public");
    //             //         package_media::create([
    //             //             'path'=>$fullName,
    //             //             'package_id'=>$creratedPackage->id,
    //             //             'is_main'=>0,
    //             //             'is_active'=>1,
    //             //             'type'=>$extension,
    //             //         ]);
    //             //     }
    //             // }

    //             //افزودن اتریبیوت برای پکیج
    //             // if(isset($package['attributes'])){
    //             //     foreach ($package['attributes'] as $att_id => $atts_array) {
    //             //         foreach ($atts_array as $attribute_value) {
    //             //             attribute_package::create([
    //             //                 'attribute_id'=>$att_id,
    //             //                 'package_id'=>$creratedPackage->id,
    //             //                 'value'=>$attribute_value,
    //             //             ]);
    //             //         }
    //             //     }
    //             // }
    //             if(isset($package['attribute_id'])){
    //                 foreach ($package['attribute_id'] as $key => $id) {
    //                     attribute_package::create([
    //                         'attribute_id'=>$id,
    //                         'package_id'=>$creratedPackage->id,
    //                         'value'=>$package['attribute_value'][$key],
    //                     ]);
    //                 }
    //             }
    //         }
    //     }



    //     return to_route('product.list');


    //     // dd('update');
    // }

    public function update(Request $request)
    {
        //        $validated = $this->validateProductRequest($request, true);

        $product = product::findOrFail($request->product_id);

        $oldTitle = $product->title;

        $uploadedFiles = [];
        $filesToDelete = [];
        // dd($validated);

                // اطلاعات اصلی محصول
                $product->title = $request->title;

                foreach ([
                    'description',
                    'summary',
                    'brand_id',
                    'stock',
                    'price',
                    'discunt',
                ] as $field) {
                    if (array_key_exists($field, $request->all())) {
                        $product->{$field} = $request[$field];
                    }
                }

                // وضعیت‌ها مطابق checkboxهای فرم ویرایش ذخیره می‌شوند.
                $product->show_in_home = $request->boolean('show_in_home');
                $product->is_active = $request->boolean('is_active');
                $product->featured = $request->boolean('featured');

                $product->save();

                // جایگزینی دسته‌بندی‌ها
                $categoryIds = $this->getProductCategoryIds(
                    $request->category_ids ?? []
                );

                product_category::where(
                    'product_id',
                    $product->id
                )->delete();

                $categoryRows = [];

                foreach ($categoryIds as $categoryId) {
                    $categoryRows[] = [
                        'product_id' => $product->id,
                        'category_id' => $categoryId,
                    ];
                }

                if (!empty($categoryRows)) {
                    product_category::insert($categoryRows);
                }

                // حذف تصاویر گالری انتخاب‌شده
                $removed = $request->input('removedImgs', []);

                if (!is_array($removed)) {
                    $removed = [];
                }

                $removedMainImage = $removed['mainImg'] ?? null;
                if (is_string($removedMainImage) && $removedMainImage !== '') {
                    $storedMainPath = $this->normalizeMediaPath($removedMainImage);
                    if ($storedMainPath) {
                        $mainMedia = product_media::where('product_id', $product->id)
                            ->where('is_main', true)
                            ->where('media_path', $storedMainPath)
                            ->first();

                        if ($mainMedia) {
                            $filesToDelete[] = $mainMedia->media_path;
                            $mainMedia->delete();
                        }
                    }
                }

                $removedGallery = $removed['gallery'] ?? [];

                if (is_array($removedGallery)) {
                    foreach ($removedGallery as $removedPath) {
                        $storedPath = $this->normalizeMediaPath(
                            is_string($removedPath) ? $removedPath : null
                        );

                        if (!$storedPath) {
                            continue;
                        }

                        $media = product_media::where(
                            'product_id',
                            $product->id
                        )
                            ->where('is_main', false)
                            ->where('media_path', $storedPath)
                            ->first();

                        if ($media) {
                            $filesToDelete[] = $media->media_path;
                            $media->delete();
                        }
                    }
                }

                // جایگزینی تصویر اصلی فقط در صورت آپلود تصویر جدید
                if ($request->hasFile('mainImage')) {
                    $oldMainImages = product_media::where(
                        'product_id',
                        $product->id
                    )
                        ->where('is_main', true)
                        ->get();

                    foreach ($oldMainImages as $oldImage) {
                        $filesToDelete[] = $oldImage->media_path;
                        $oldImage->delete();
                    }

                    $this->storeMedia(
                        $product->id,
                        $request->file('mainImage'),
                        true,
                        $uploadedFiles
                    );
                }

                // تصاویر جدید گالری
                foreach ($request->gallery ?? [] as $image) {
                    $this->storeMedia(
                        $product->id,
                        $image,
                        false,
                        $uploadedFiles
                    );
                }
                // جایگزینی ویژگی‌های عمومی
                product_attributes::where(
                    'product_id',
                    $product->id
                )->delete();

                $this->saveProductAttributes(
                    $product->id,
                    $request['attributes'] ?? []
                );

             
                $this->savePackages(
                    $product->id,
                    $request->packages ?? []
                );

                // جایگزینی کامل درخت ویژگی‌ها
                $this->deleteProductFeatureTree($product->id);

                $this->saveProductFeatures(
                    $product->id,
                    $request->product_features ?? []
                );





        // حذف فایل‌های قدیمی بعد از موفقیت تراکنش
        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('product.list')
            ->with(
                'message',
                'محصول ' . $oldTitle . ' با موفقیت به‌روزرسانی شد.'
            );
    }

    // public function delete(product $product){
    //     $product->medias;
    //     $product->packages;
    //     foreach ($product['medias'] as $media) {
    //         Storage::disk('public')->delete($media->media_path);
    //         $media->delete();
    //     }
    //     product_attribute::where('product_id',$product->id)->delete();
    //     foreach ($product['packages'] as $package) {
    //         // $package->medias;

    //         // foreach ($package['medias'] as $media) {
    //         //     Storage::disk('public')->delete("package_medias/".$media->path);
    //         //     $media->delete();
    //         // }
    //         attribute_package::where('package_id',$package->id)->delete();
    //         $package->delete();
    //     }
    //     $product->delete();

    //     return to_route('product.list');
    //     // dd('delete');
    // }
    private function deleteProductData(
        product $product,
        array &$filesToDelete
    ): void {
        // دریافت تصاویر محصول
        $medias = product_media::where(
            'product_id',
            $product->id
        )->get();

        foreach ($medias as $media) {
            if (!empty($media->media_path)) {
                $filesToDelete[] = $media->media_path;
            }
        }

        // حذف درخت ویژگی‌های چندسطحی
        $this->deleteProductFeatureTree($product->id);

        // حذف ویژگی‌های عمومی محصول
        product_attributes::where(
            'product_id',
            $product->id
        )->delete();

        // حذف تصاویر محصول از دیتابیس
        product_media::where(
            'product_id',
            $product->id
        )->delete();


        // حذف دسته‌بندی‌های مرتبط
        product_category::where(
            'product_id',
            $product->id
        )->delete();

        // حذف خود محصول
        $product->delete();
    }


    public function delete(product $product)
    {
        $filesToDelete = [];

        DB::transaction(function () use (
            $product,
            &$filesToDelete
        ) {
            $this->deleteProductData(
                $product,
                $filesToDelete
            );
        });

        // حذف فایل‌ها بعد از موفقیت تراکنش
        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('product.list')
            ->with(
                'message',
                'محصول ' . $product->title . ' با موفقیت حذف شد.'
            );
    }


    public function deleteAll(Request $request)
    {
        $validated = $request->validate([
            'products' => ['required', 'array', 'min:1'],
            'products.*' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
        ]);

        $filesToDelete = [];

        DB::transaction(function () use (
            $validated,
            &$filesToDelete
        ) {
            $products = product::whereIn(
                'id',
                $validated['products']
            )->get();

            foreach ($products as $product) {
                $this->deleteProductData(
                    $product,
                    $filesToDelete
                );
            }
        });

        // حذف فایل‌ها بعد از موفقیت تراکنش
        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('product.list')
            ->with(
                'message',
                'محصولات انتخاب‌شده با موفقیت حذف شدند.'
            );
    }
    public function categoryAttributes(category $category){
        $attributes = $category->attributes->pluck('title' , 'id');
        return response()->json($attributes);
        // return response()->json($category);
    }
    public function packages(product $product){
        $packages=$product->packages;
        return view('product.packages',['packages'=>$packages]);
    }
    public function attributes(product $product){
        $attribut_array=[];
        $attributes = product_attributes::where('product_id', $product->id)->get();
        // dd($product->attributes);
        foreach ($attributes as $attribute) {
            $attribute=attribute::find($attribute->attribute_id);
            $attribut_array[]=1;
        }
        return view('product.attributes',['attributes'=>$attributes]);
    }
    public function client_pro_single(product $product){
        $user=Auth::user();
        $flag=false;
        if($user){
            $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
            if(count($user->carts)>0){
                foreach ($user->carts as $cart) {
                    foreach ($cart->product->medias as $media) {
                        if($media->is_main==1){
                            $cart->product->path=$media->path;
                        }
                    }
                    if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
                        $campare = $cart->product->price - $cart->product->discunt;
                        $x = $campare / $cart->product->price;
                        $cart->product->percent = intval($x * 100);
                    }
                    
                }
            }
            foreach ($user->carts as $cart) {
                if($cart->product->id==$product->id){
                    $flag=true;
                }
            }
            $is_mainpicture='';
            $galleryPicture=[];
        }
        
        foreach ($product->medias as $media) {
            if($media->is_main==1){
                $product->is_main=$media->path;
            }else{
                $galleryPicture[]=$media->path;
            }
        }
        $product->gallery=$galleryPicture;
        if ($product->discunt) {
            $campare = $product->price - $product->discunt;
            $x = $campare / $product->price;
            $product->percent = intval($x * 100);
        }
        $attributes=$this->arranged_attributes($product->attributes);
        // dd($attributes);
        return view('client.product.single',['product'=>$product, 'user'=>$user,'flag'=>$flag,'attributes'=>$attributes]);
    }
    public function searchProduct(Request $request){
        $products=product::where('title','like','%'.$request['title'].'%')->with('medias')->get();
        $bishtarin=0;
        $kamtarin=0;
        foreach ($products as $product) {
            if($product->price > $bishtarin){
                $bishtarin=$product->price;
            }
            foreach ($product->medias as $media) {
                if($media->is_main==1){
                    $product->image=$media->path;
                }
            }
        }
        $kamtarin=$bishtarin;
        foreach ($products as $product) {
            if($product->price < $bishtarin){
                if($kamtarin>$product->price){
                    $kamtarin=$product->price;
                }
            }
            if ($product->discunt) {
                $campare = $product->price - $product->discunt;
                $x = $campare / $product->price;
                $product->percent = intval($x * 100);
            }
        }
        // dd(['bishtarin'=>$bishtarin,'kamtarin'=>$kamtarin]);
        $categories=category::all();
        $brands=brand::all();
            // dd($products);
        return view('search',['products'=>$products,'searchTitle'=>$request->title,'categories'=>$categories,'brands'=>$brands,'bishtarin'=>$bishtarin,'kamtarin'=>$kamtarin]);
    }
    // public function getFilteredProducts(Request $request){

    //     // Log::info($filters);
    //     dd($request['filters']);

    //     return response()->json($filters);
    // }
    public function getFilters(Request $request){
        $filters = $request->input('filters');
        // Log::info($filters);
        //  در این شرط تک حطی اگر قسمت اول ترو باشه اون جایگذاری میشه اگه فالس باشه قسمت دوم
        $category = $filters['category'] ?? null;
        $brand = $filters['brand'] ?? null;
        $exists = $filters['exists'] ?? 1;
        $hasDescount = $filters['hasDescount'] ?? 0;
        $fromPrice = $filters['fromPrice'] ?? 0;
        $toPrice = $filters['toPrice'] ?? null;
        $sortType = $filters['sortType'] ?? 'asc';
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $keyword = $filters['keyword'] ?? null;
        $products = Product::where(function ($query) use ( $exists, $hasDescount, $fromPrice, $toPrice) {
            
            if ($fromPrice && !$toPrice) {
                $query->where('products.price', '>=', $fromPrice);
            }
            if ($toPrice && !$fromPrice) {
                $query->where('products.price', '<=', $toPrice);
            }
            if ($fromPrice && $toPrice) {
                $query->whereBetween('products.price', [$fromPrice, $toPrice]);
            }
            if ($exists == 1) {
                $query->where('products.stock', '!=', 0);
            }
            if ($hasDescount == 1) {
                $query->whereNotNull('products.discunt');
            }
        });
        if ($brand && is_array($brand) && count($brand) > 0) {
            $products = $products->whereHas('brand', function ($q) use ($brand) {
                $q->whereIn('brands.id', $brand);
            });
        }
        
        if ($category && is_array($category) && count($category) > 0) {
            $products = $products->whereHas('categories', function ($q) use ($category) {
                $q->whereIn('categories.id', $category);
            });
        }
        if ($keyword) {
            $products = $products->where(function ($q) use ($keyword) {
                $q
                    ->where('products.title', 'like', '%' . $keyword . '%')
                    ->orWhere('products.summary', 'like', '%' . $keyword . '%')
                    ->orWhere('products.description', 'like', '%' . $keyword . '%');
            });
        }
        $products = $products->orderBy($sortBy, $sortType)->get();
        Log::info($products);
        foreach ($products as $product) {
            if ($product->medias->isNotEmpty()) {
                foreach ($product->medias as $media) {
                    if ($media->is_main) {
                        $product->image  = $media->path;
                        break;
                    } else {
                        $product->image = 'default.jpg';
                    }
                }
            } else {
                $product->image = 'default.jpg';
            }

            if ($product->discunt) {
                $campare = $product->price - $product->discunt;
                $x = $campare / $product->price;
                $product->percent = intval($x * 100);
            }
        }
        return response()->json($products);
    }
    public function header_test(){
        $logo = headerSetting::first();
        $product=product::find(8);
        $user=Auth::user();
        $flag=false;
        if($user){
            $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
            if(count($user->carts)>0){
                foreach ($user->carts as $cart) {
                    foreach ($cart->product->medias as $media) {
                        if($media->is_main==1){
                            $cart->product->path=$media->path;
                        }
                        if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
                            $campare = $cart->product->price - $cart->product->discunt;
                            $x = $campare / $cart->product->price;
                            $cart->product->percent = intval($x * 100);
                        }
                    }
                    
                    
                }
            }
            foreach ($user->carts as $cart) {
                // dd($product);
                if($cart->product->id==$product->id){
                    $flag=true;
                }
            }
            $is_mainpicture='';
            $galleryPicture=[];
        }
            return view('header',['user'=>$user,'flag'=>$flag,'logo'=>$logo]);
    }
    public function arranged_attributes($attributes){
        $array=[];
        foreach ($attributes as $attribute) {
            if (!array_key_exists($attribute->title, $array)) {
                $array[$attribute->title]=[];
            }
        }
        foreach ($attributes as $attribute) {
            if (array_key_exists($attribute->title, $array)) {
                $array[$attribute->title][]=$attribute->pivot->value;
            }
        }
        return $array;
    }
    public function getNoAuthProduct(product $product){
        return response()->json($product);
    }
    public function uploadImage(Request $request){
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|image|max:2048',
        ]);

        $uploadedFiles = [];

        foreach ($request->file('files') as $file) {
            $path = $file->store(
                'articles',
                'public'
            );

            $uploadedFiles[] = [
                'name' => $file->getClientOriginalName(),
                'url' => asset('storage/' . $path),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'files' => $uploadedFiles,
            ],
        ]);
    }
    private function buildCategoriesData($categories)
    {
        return $categories->mapWithKeys(function ($category) {
            return [
                $category->id => [
                    'name' => $category->title,
                    'attributes' => $category->attributes->map(function ($attribute) {
                        return [
                            'id' => $attribute->id,
                            'key' => $attribute->key,
                            'type' => $attribute->type ?? null,
                        ];
                    })->values(),
                ],
            ];
        });
    }
    private function saveProductAttributes(
        int $productId,
        array $attributes
    ): void {
        $rows = [];

        foreach ($attributes as $attribute) {
            $attributeId = $attribute['attribute_id'] ?? null;

            foreach ($attribute['values'] ?? [] as $value) {
                if ($value === null || trim((string) $value) === '') {
                    continue;
                }

                $rows[] = [
                    'product_id' => $productId,
                    'attribute_id' => $attributeId,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if ($rows) {
            product_attributes::insert($rows);
        }
    }
    private function savePackages(
        int $productId,
        array $packages
    ): void {
        foreach ($packages as $packageData) {
            $packageId = package::insertGetId([
                'product_id' => $productId,
                'count' => $packageData['count'] ?? 0,
                'price' => $packageData['price'] ?? null,
                'discunt' => $packageData['discunt'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $rows = [];

            foreach ($packageData['attributes'] ?? [] as $attribute) {
                $attributeId = $attribute['attribute_id'] ?? null;

                $value = collect($attribute['values'] ?? [])
                    ->filter(fn($item) => $item !== null && $item !== '')
                    ->unique()
                    ->first();

                if ($value === null || !$attributeId) {
                    continue;
                }

                $rows[] = [
                    'product_id' => $productId,
                    'package_id' => $packageId,
                    'attribute_id' => $attributeId,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($rows)) {
                package_attribute::insert($rows);
            }
        }
    }
    private function saveProductFeatures(
        int $productId,
        array $features,
        ?int $parentValueId = null
    ): void {
        foreach ($features as $featureIndex => $featureData) {
            $featureId = DB::table('product_features')->insertGetId([
                'product_id' => $productId,
                'attribute_id' => $featureData['attribute_id'],
                'parent_value_id' => $parentValueId,
                'name' => $featureData['name'],
                'type' => $featureData['type'] ?? null,
                'sort_order' => $featureIndex,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($featureData['values'] ?? [] as $valueIndex => $valueData) {
                $originalPrice = $valueData['original_price'] ?? null;
                $specialPrice = $valueData['special_price'] ?? null;

                $valueId = DB::table('product_feature_values')->insertGetId([
                    'product_feature_id' => $featureId,
                    'name' => $valueData['name'],
                    'original_price' => (
                        $originalPrice !== '' && $originalPrice !== null
                    ) ? $originalPrice : null,
                    'special_price' => (
                        $specialPrice !== '' && $specialPrice !== null
                    ) ? $specialPrice : null,
                    'count' => (int) ($valueData['count'] ?? 0),
                    'is_default' => filter_var(
                        $valueData['is_default'] ?? false,
                        FILTER_VALIDATE_BOOLEAN
                    ),
                    'sort_order' => $valueIndex,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $children = $valueData['children'] ?? [];

                if (!empty($children)) {
                    $this->saveProductFeatures(
                        $productId,
                        $children,
                        $valueId
                    );
                }
            }
        }
    }
    private function normalizeMediaPath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $path = trim($path);
        $path = parse_url($path, PHP_URL_PATH) ?: $path;
        $path = ltrim($path, '/');

        $storagePrefix = 'storage/';
        if (str_starts_with($path, $storagePrefix)) {
            $path = substr($path, strlen($storagePrefix));
        }

        $mediaFolder = 'productImgs/';
        $position = strpos($path, $mediaFolder);
        if ($position === false) {
            return null;
        }

        return substr($path, $position);
    }
    private function getProductCategoryIds($categoryIds): array
    {
        if (!is_array($categoryIds)) {
            $categoryIds = [$categoryIds];
        }

        return array_values(array_unique(array_filter(
            $categoryIds,
            fn($id) => is_numeric($id) && (int) $id > 0
        )));
    }
    private function storeMedia(
        int $productId,
        $file,
        bool $isMain,
        array &$uploadedFiles
    ): void {
        $path = $file->store('productImgs', 'public');

        if (!$path) {
            throw new \RuntimeException('ذخیره تصویر با خطا مواجه شد.');
        }

        $uploadedFiles[] = $path;

        product_media::insert([
            'product_id' => $productId,
            'media_type' => $file->getClientOriginalExtension(),
            'media_path' => $path,
            'is_main' => $isMain ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    private function groupAttributes($rows)
    {
        return $rows
            ->groupBy('attribute_id')
            ->map(function ($items, $attributeId) {
                return [
                    'attribute_id' => (int) $attributeId,
                    'values' => $items->pluck('value')->values(),
                ];
            })
            ->values();
    }
    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $values = DB::table('product_feature_values')
            ->whereIn(
                'product_feature_id',
                $features->pluck('id')
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $this->buildFeatureNodes(
            $features,
            $values,
            null
        );
    }
    public function findProduct(product $product)
    {
        $product->load('medias');

        $mainMedia = $product->medias->firstWhere('is_main', true);

        $product->mainImg = $mainMedia
            ? $mainMedia->media_path
            : 'default.jpg';

        // findProduct برای سبد خرید نیز باید اطلاعات درخت و ترکیب‌های محصول را برگرداند.
        $product->setAttribute(
            'product_features',
            $this->buildProductFeatureTree((int) $product->id)
        );

        return response()->json($product);
    }
    private function applyDefaultVariant($product): void
    {
        $tree = $this->buildProductFeatureTree(
            (int) $product->id
        );

        $product->setAttribute('product_features', $tree);

        $variant = $this->resolveDefaultVariant($tree);

        if ($variant['has_price']) {

            $product->price = $variant['price'];

            $product->discunt = $variant['discunt'];

            $product->stock = $variant['stock'];

            $product->percent = (
                $variant['price'] > 0 &&
                $variant['discunt'] !== null &&
                $variant['discunt'] > 0
            )
                ? (int) round(
                    (($variant['price'] - $variant['discunt'])
                    / $variant['price']) * 100
                )
                : 0;
        }

        $product->setAttribute(
            'default_value_ids',
            $variant['value_ids']
        );
    }
    private function resolveDefaultVariant(array $nodes): array
    {
        $result = [
            'has_price' => false,
            'value_ids' => [],
            'price' => null,
            'discunt' => null,
            'stock' => 0,
        ];

        foreach ($nodes as $node) {

            $values = collect($node['values'] ?? []);

            $value = $values->firstWhere('is_default', true)
                ?? $values->first();

            if (!$value) {
                continue;
            }

            $result['value_ids'][] = $value['id'];

            if ($value['original_price'] !== null) {

                $result['has_price'] = true;

                $result['price'] = $value['original_price'];

                $result['discunt'] = $value['special_price'] ?? null;

                $result['stock'] = (int) ($value['count'] ?? 0);
            }

            if (!empty($value['children'])) {

                $child = $this->resolveDefaultVariant(
                    $value['children']
                );

                $result['value_ids'] = array_merge(
                    $result['value_ids'],
                    $child['value_ids']
                );

                if ($child['has_price']) {
                    $result['has_price'] = true;
                    $result['price'] = $child['price'];
                    $result['discunt'] = $child['discunt'];
                    $result['stock'] = $child['stock'];
                }
            }
        }

        return $result;
    }
    private function buildFeatureNodes(
        $features,
        $values,
        ?int $parentValueId
    ): array {
        return $features
            ->where('parent_value_id', $parentValueId)
            ->values()
            ->map(function ($feature) use ($features, $values) {
                $featureValues = $values
                    ->where('product_feature_id', $feature->id)
                    ->values()
                    ->map(function ($value) use ($features, $values) {
                        return [
                            'id' => (int) $value->id,
                            'name' => $value->name,
                            'original_price' => $value->original_price,
                            'special_price' => $value->special_price,
                            'count' => (int) ($value->count ?? 0),
                            'is_default' => (bool) ($value->is_default ?? false),
                            'children' => $this->buildFeatureNodes(
                                $features,
                                $values,
                                (int) $value->id
                            ),
                        ];
                    });

                return [
                    'attribute_id' => (int) $feature->attribute_id,
                    'name' => $feature->name,
                    'type' => $feature->type,
                    'values' => $featureValues,
                ];
            })
            ->all();
    }
    private function deleteProductFeatureTree(int $productId): void
    {
        $rootFeatureIds = DB::table('product_features')
            ->where('product_id', $productId)
            ->whereNull('parent_value_id')
            ->pluck('id');

        foreach ($rootFeatureIds as $featureId) {
            $this->deleteFeatureTree((int) $featureId);
        }
    }
    private function deleteFeatureTree(int $featureId): void
    {
        $values = DB::table('product_feature_values')
            ->where('product_feature_id', $featureId)
            ->pluck('id');

        foreach ($values as $valueId) {
            $childFeatureIds = DB::table('product_features')
                ->where('parent_value_id', $valueId)
                ->pluck('id');

            foreach ($childFeatureIds as $childFeatureId) {
                $this->deleteFeatureTree((int) $childFeatureId);
            }

            DB::table('product_feature_values')
                ->where('id', $valueId)
                ->delete();
        }

        DB::table('product_features')
            ->where('id', $featureId)
            ->delete();
    }
    public function recursiveCategory1(){
        $cat=category::where('parent_id',0)->first();
        $cats=category::where('parent_id',$cat->id)->with('children')->get();
        $result=$this->recursiveCategory2($cats->all());
        return $result;
    }
    public function recursiveCategory2($categories)
    {
        $result = '';

        if ($categories instanceof \Illuminate\Support\Collection) {
            $categories = $categories->all();
        }

        if (!is_iterable($categories)) {
            return '';
        }

        foreach ($categories as $category) {

            if (!$category || $category->is_active != 1) {
                continue;
            }

            $children = $category->children ?? [];

            // رد شدن از دسته بندی اصلی
            if ($category->id == 1) {
                $result .= $this->recursiveCategory2($children);
                continue;
            }

            // شروع ستون دسته بندی
            $result .= "
                <div class='flex flex-col gap-5'>

                <!-- عنوان دسته بندی -->
                <a href='{$category->id}'
                   class='flex items-center gap-2 text-sm font-bold text-gray-800 whitespace-nowrap hover:text-blue-600 transition'>

                    <span class='text-gray-500'>‹</span>

                        <span>{$category->title}</span>

                        <span class='w-[2px] h-[17px] bg-red-500 mr-auto'></span>

                    </a>

                    <!-- زیر دسته بندی ها -->
                    <div class='flex flex-col gap-5 pr-6 text-sm text-gray-400'>
            ";

            foreach ($children as $child) {

                if (!$child || $child->is_active != 1) {
                    continue;
                }

                $result .= "
                    <a href='{$child->id}'
                    class='hover:text-blue-600 transition duration-200'>
                        {$child->title}
                    </a>
                ";
            }

            $result .= "
                    </div>
                </div>
            ";

            // بررسی زیرمجموعه های عمیق تر
            foreach ($children as $child) {

                if (
                    $child->is_active == 1 &&
                    $child->children &&
                    $child->children->isNotEmpty()
                ) {
                    $result .= $this->recursiveCategory2($child->children);
                }
            }
        }

        return $result;
    }
    
}
