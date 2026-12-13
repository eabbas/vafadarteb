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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Middleware\checkUserExist;
use App\Http\Middleware\checkAuthUser;
use Illuminate\Support\Facades\storage;
use Illuminate\Support\Str;
use Log;
use Illuminate\Support\Facades\DB;
class UserController extends Controller
{

    public function create(){
        $roles=role::all();
        return view('admin.user.create',['roles'=>$roles]);
    }
    public function store(Request $request){
        // dd($request->all());
        // $comments=staticUser::all();
        // $support_informations=support_information::all();
        // $logo = headerSetting::first();
        // $banner = banner::first();
        // $hero = hero::first();
        // $product_label = product_labels::first();
        // $advertisement = advertisement::first();

        $phone_code=phone_code::where('phoneNumber',$request->phoneNumber)->first();
        if($phone_code->code!=$request->code){
            return to_route("user.loginPage");
        }
        $validation=$request->validate(
            [
                'name'=>['required','max:255'],
                'family'=>['required','max:255'],
                'phoneNumber'=>['required','max:11'],
                // 'email'=>['required','max:255'],
                'password'=>['required','max:255'],
            ],[
                'name.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'name.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
                'family.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'family.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
                'phoneNumber.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'phoneNumber.max'=>'تعداد کاراکتر های مجاز 11 تا میباشد',
                // 'email.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                // 'email.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
                'password.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'password.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
            ]
        );
        // $products=json_decode($request->products[0], true);
        $user=User::where('phoneNumber',$validation['phoneNumber'])->first();
        // dd($request->all());
        if($user){
            if (!Hash::check($request->password, $user->password)) {
                return back()->with('error', 'رمز عبور اشتباه است');
            }
            Auth::login($user);
            // $user=Auth::user();
            
            // if($products!=null){
            //     if(count($products)>0){
            //         if((count(Auth::user()->carts))){
            //             $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
            //             // dd($products);
            //             $cartProductsId=[];
            //             foreach ($user->carts as $cart) {
            //                 $cartProductsId[]=$cart['product_id'];
            //             }
            //             if(count($user->carts)<1){
            //                 foreach ($products as $product) {
            //                     cart::create([
            //                         'user_id'=>$user->id,
            //                         'product_id'=>$product['id'],
            //                         'order_id'=>null,
            //                         'quantity'=>$product['quantity'],
            //                     ]);
            //                 }
            //             }else{
            //                 foreach ($products as $product) {
            //                     if(in_array($product['id'] , $cartProductsId)){
            //                         foreach ($user->carts as $cart) {
            //                             if($cart->product_id == $product['id']){
            //                                 $cart->quantity=$cart->quantity+$product['quantity'];
            //                                 $cart->save();
            //                             }
            //                         }
            //                     }else{
            //                         cart::create([
            //                             'user_id'=>$user->id,
            //                             'product_id'=>$product['id'],
            //                             'order_id'=>null,
            //                             'quantity'=>$product['quantity'],
            //                         ]); 
            //                     }
            //                 }
            //             }
            //         }else{
            //             foreach ($products as $product) {
            //                 cart::create([
            //                     'user_id'=>$user->id,
            //                     'product_id'=>$product['id'],
            //                     'order_id'=>null,
            //                     'quantity'=>$product['quantity'],
            //                 ]);
            //             }
            //         }
            //         $localCash='cashClear';
            //     }else{
            //         $localCash='cashSave';
            //     }
            // }else{
            //     $localCash='cashSave';
            // }


            // $product=product::find(8);

            // if((count(Auth::user()->carts))){
            //     $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
            //     if((count(Auth::user()->carts))){
            //         foreach ($user->carts as $cart) {
            //             foreach ($cart->product->medias as $media) {
            //                 if($media->is_main==1){
            //                     $cart->product->path=$media->path;
            //                 }
            //                 if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
            //                     $campare = $cart->product->price - $cart->product->discunt;
            //                     $x = $campare / $cart->product->price;
            //                     $cart->product->percent = intval($x * 100);
            //                 }
            //             }
                        
                        
            //         }
            //     }
            //     $is_mainpicture='';
            //     $galleryPicture=[];
            // }
            // $products=product::all();
            // return view('firstPage',[
            //     'user'=>$user,
            //     'logo'=>$logo ,
            //     'hero'=>$hero ,
            //     'SI'=>$support_informations ,
            //     'advertisement'=>$advertisement,
            //     'product_label'=>$product_label,
            //     'comments'=>$comments,
            //     'banner'=>$banner,
            //     'products'=>$products,
            //     'localCash'=>$localCash
            // ]);
            return redirect('/');
        }

        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code= substr(str_shuffle(str_repeat($chars, 5)), 0,6);
        $invitation_code = User::where('invitation_code', $request->invitation_code)->first() ?? null;
        $createdUser=User::create([
            "name"=>$validation['name'],
            "family"=>$validation['family'],
            "phoneNumber"=>$validation['phoneNumber'],
            "email"=>$request['email'],
            "password"=>$validation['password'],
            "referral_code"=>$code,
            "invitation_code"=>$invitation_code,
        ]);
        $role=role::where('ea_title','user')->first();
        role_user::create([
            'user_id'=>$createdUser->id,
            'role_id'=>$role->id,
        ]);
        Auth::login($createdUser);
        // $user=Auth::user();
        // $cartProductsId=[];
        // if($products!=null){
        //     if(count($products)>0){

        //         foreach ($products as $product) {
        //             cart::create([
        //                 'user_id'=>$user->id,
        //                 'product_id'=>$product['id'],
        //                 'order_id'=>null,
        //                 'quantity'=>$product['quantity'],
        //             ]); 
        //         }
        //         $localCash='cashClear';
        //     }else{
        //         $localCash='cashSave';
        //     }
        // }else{
        //     $localCash='cashSave';
        // }
        // if(count(Auth::user()->carts)){
        //     $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
        //     if(count(Auth::user()->carts)){
        //         foreach ($user->carts as $cart) {
        //             foreach ($cart->product->medias as $media) {
        //                 if($media->is_main==1){
        //                     $cart->product->path=$media->path;
        //                 }
        //                 if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
        //                     $campare = $cart->product->price - $cart->product->discunt;
        //                     $x = $campare / $cart->product->price;
        //                     $cart->product->percent = intval($x * 100);
        //                 }
        //             }
        //         }
        //     }
        //     $is_mainpicture='';
        //     $galleryPicture=[];
        // }
        // $products=product::all();
        return redirect('/');
    }
    public function createUser(Request $request){

        $validation=$request->validate(
            [
                'name'=>['required','max:255'],
                'family'=>['required','max:255'],
                'phoneNumber'=>['required','max:11'],
                // 'email'=>['required','max:255'],
                'password'=>['required','max:255'],
            ],[
                'name.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'name.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
                'family.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'family.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
                'phoneNumber.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'phoneNumber.max'=>'تعداد کاراکتر های مجاز 11 تا میباشد',
                // 'email.required'=>'لطفا فیلد مورد نظر را پر فرمایید',
                // 'email.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
                'password.requi$'=>'لطفا فیلد مورد نظر را پر فرمایید',
                'password.max'=>'تعداد کاراکتر های مجاز 255 تا میباشد',
            ]
        );

        $user=User::where('phoneNumber',$validation['phoneNumber'])->first();
        if($user){
            return 'کاربری با همین مشخصات از قبل ثبت شده';   
        }
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code= substr(str_shuffle(str_repeat($chars, 5)), 0,6);
        $createdUser=User::create([
            "name"=>$validation['name'],
            "family"=>$validation['family'],
            "phoneNumber"=>$validation['phoneNumber'],
            "email"=>$request['email'],
            "password"=>$validation['password'],
            "referral_code"=>$code,
        ]);
        if(isset($request->roles)){
            foreach ($request->roles as $role_id) {
                role_user::create([
                    'user_id'=>$createdUser->id,
                    'role_id'=>$role_id,
                ]);
            }
        }else{
            $role=role::where('ea_title','user')->first();
            role_user::create([
                'user_id'=>$createdUser->id,
                'role_id'=>$role->id,
            ]);
        }
        return to_route('user.list');
    }
    public function login(Request $request){
        // dd($request->all());
        $products=json_decode($request->products[0], true);
        // dd($x);
        // dd($request->all());

        $user=User::where('phoneNumber',$request->phoneNumber)->first();
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'رمز عبور اشتباه است');
        }
        Auth::login($user);

        // $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
        // dd($products);
        // if($products!=null){
        //     if(count($products)>0){
        //         if(count($user->carts)>0){
        //             $cartProductsId=[];
        //             foreach ($user->carts as $cart) {
        //                 $cartProductsId[]=$cart['product_id'];
        //             }
        //             if(count($user->carts)<1){
        //                 foreach ($products as $product) {
        //                     cart::create([
        //                         'user_id'=>$user->id,
        //                         'product_id'=>$product['id'],
        //                         'order_id'=>null,
        //                         'quantity'=>$product['quantity'],
        //                     ]);
        //                 }
        //             }else{
        //                 foreach ($products as $product) {
        //                     if(in_array($product['id'] , $cartProductsId)){
        //                         foreach ($user->carts as $cart) {
        //                             if($cart->product_id == $product['id']){
        //                                 $cart->quantity=$cart->quantity+$product['quantity'];
        //                                 $cart->save();
        //                             }
        //                         }
        //                     }else{
        //                         cart::create([
        //                             'user_id'=>$user->id,
        //                             'product_id'=>$product['id'],
        //                             'order_id'=>null,
        //                             'quantity'=>$product['quantity'],
        //                         ]); 
        //                     }
        //                 }
        //             }
        //         }else{
        //             foreach ($products as $product) {
        //                 cart::create([
        //                     'user_id'=>$user->id,
        //                     'product_id'=>$product['id'],
        //                     'order_id'=>null,
        //                     'quantity'=>$product['quantity'],
        //                 ]); 
        //             }
        //         }
        //         $localCash='cashClear';
        //     }else{
        //         $localCash='cashSave';
        //     }
        // }else{
        //     $localCash='cashSave';
        // }
        // $products=product::all();

        // $flag=false;
        // $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
        // if(count($user->carts)>0){
        //     foreach ($user->carts as $cart) {
        //         foreach ($cart->product->medias as $media) {
        //             if($media->is_main==1){
        //                 $cart->product->path=$media->path;
        //             }
        //             if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
        //                 $campare = $cart->product->price - $cart->product->discunt;
        //                 $x = $campare / $cart->product->price;
        //                 $cart->product->percent = intval($x * 100);
        //             }
        //         }
                
                
        //     }
        // }
        // $is_mainpicture='';
        // $galleryPicture=[];
        return redirect('/');
    }
    public function list(){
        $users=User::all();
        return view('admin.user.list',['users'=>$users]);
    }
    public function single(User $user){
        return view('admin.user.single',['user'=>$user]);
    }
    public function edit(User $user){
        $user->roles;
        $roles=role::all();
        return view('admin.user.edit',['user'=>$user , 'roles'=>$roles]);
    }
    public function update(Request $request , User $user){
        // dd($request->all());
        $user->name=$request->name;
        $user->family=$request->family;
        $user->phoneNumber=$request->phoneNumber;
        $user->email=$request->email;
        if($request->password!=null){
            $user->password=Hash::make($request->password);
        }
        $user->save();
        $user->roles;
        foreach ($user->roles as $role) {
            $role->pivot->delete();
        }
        if(isset($request->roles)){
            foreach ($request->roles as $role_id) {
                role_user::create([
                    'user_id'=>$user->id,
                    'role_id'=>$role_id,
                ]);
            }
        }else{
            $role=role::where('ea_title','user')->first();
            role_user::create([
                'user_id'=>$user->id,
                'role_id'=>$role->id,
            ]);
        }
        return to_route('user.list');
    }
    //اینپوت ها با ajax
    // public function editProfile(Request $request){
    //     $user=Auth::user();
    //     if($request['name']!='path'){
    //         $user[$request['name']]=$request->value;
    //         $user->save();
    //     }else{
    //         if($user->path!=null){
    //             storage::disk('public')->delete("user_images/".$request['value']);
    //         }else{
    //             $format=$request['value']->getClientOriginalExtension();
    //             $fullName=time().$request['value']->getClientOriginalName();
    //             $request['value']->storeAs("user_images","$fullName","public");
    //         }
    //     }
    //     return response()->json($request->value);
    // }

    public function editProfile(Request $request , User $user){
        if($request->name!=null){
            $user->name=$request->name;
        }
        if($request->family!=null){
            $user->family=$request->family;
        }
        if($request->phoneNumber!=null){
            $user->phoneNumber=$request->phoneNumber;
        }
        if($request->email!=null){
            $user->email=$request->email;
        }
        $user->save();
        return response()->json($user);
    }
    public function changeAvatar(Request $request , User $user){
        // dd($request->all());
        Log::info($request->all());
        $file=$request->file('avatar');
        $fullName=Str::uuid().$file->getClientOriginalName();
        $extension=$file->getClientOriginalExtension();
        Log::info($fullName);
        Log::info($extension);
        if($user->path!=null){
            storage::disk('public')->delete("user_medias/".$user->path);
            $user->path=null;
        }
        if($user->path==null){
            $file->storeAs("user_medias","$fullName","public");
            $user->path=$fullName;
        }
        $user->save();
        return response()->json([
            'success' => true,
            'avatar_url' => asset('storage/user_medias/' . $user->path)
        ]);
        // return response()->json('moz');
    }
    public function changePassword(Request $request , User $user){
        Log::info($request->password);
        $user->password=Hash::make($request->password);
        $user->save();
        return response()->json(true);
    }
    public function delete(User $user){
        
        foreach ($user->roles as $role) {
            $role->pivot->delete();
        }
        $user->delete();
        return to_route('user.list');
    }
    public function loginPage(){
        // dd('loginPage');
        return view('loginpage');
    }
    public function logOut(){
        Auth::logout();
        return redirect('/');
        // dd('logOut');
    }
    public function dashboard(){
        return view('dashboard');
    }
    public function profile(){
        return view('profile');
    }
    // public function firstPage($localCash='cashSave'){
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






        
    //     return view('firstPage',[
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


    public function firstPage($localCash = 'cashSave')
    {
        $comments = staticUser::all();
        $support_informations = support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | آماده سازی اطلاعات محصول
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | اطلاعات سبد خرید کاربر
        |--------------------------------------------------------------------------
        */

        if ($user) {

            $user->load([
                'carts' => function ($query) {
                    $query->whereNull('order_id')
                        ->with('product.medias');
                }
            ]);

            foreach ($user->carts as $cart) {

                if (!$cart->product) {
                    continue;
                }

                $prepareProduct($cart->product);

                $cart->product_features =
                    $cart->product->product_features;

                $cart->default_value_ids =
                    $cart->product->default_value_ids;

                $cart->product_price =
                    $cart->product->price;

                $cart->product_discunt =
                    $cart->product->discunt;

                $cart->product_stock =
                    $cart->product->stock;

                $cart->product_percent =
                    $cart->product->percent;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | دسته بندی ها
        |--------------------------------------------------------------------------
        */

        $parentCategories = category::where('parent_id', 0)->get();

        $subCats = $this->recursiveCategory1();

        $brands = brand::where('show_in_home', 1)->get();


        /*
        |--------------------------------------------------------------------------
        | دسته بندی های دارای محصول
        |--------------------------------------------------------------------------
        */

        $categories = category::has('products')
            ->with('products.medias')
            ->get();

        $category_products = [];

        if ($categories->isNotEmpty()) {

            foreach ($categories[0]->products as $product) {

                $prepareProduct($product);

                $category_products[] = $product;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | تمام محصولات
        |--------------------------------------------------------------------------
        */

        $products = product::with('medias')->get();

        foreach ($products as $product) {
            $prepareProduct($product);
        }


        /*
        |--------------------------------------------------------------------------
        | محصولات جدید
        |--------------------------------------------------------------------------
        */

        $newProducts = product::with('medias')
            ->latest('created_at')
            ->take(8)
            ->get();

        foreach ($newProducts as $product) {
            $prepareProduct($product);
        }


        /*
        |--------------------------------------------------------------------------
        | ارسال اطلاعات به صفحه اصلی
        |--------------------------------------------------------------------------
        */

        return view('firstPage', [
            'user' => $user,
            'logo' => $logo,
            'hero' => $hero,
            'SI' => $support_informations,
            'advertisement' => $advertisement,
            'product_label' => $product_label,
            'comments' => $comments,
            'banner' => $banner,

            'products' => $products,
            'newProducts' => $newProducts,

            'localCash' => $localCash,
            'parentCategories' => $parentCategories,
            'categories' => $categories,
            'category_products' => $category_products,
            'subCats' => $subCats,
            'brands' => $brands,
        ]);
    }

    public function setting(){
        $comments=staticUser::all();
        $products=product::all();
        $support_informations=support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();
        // $product=product::find(8);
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
            // foreach ($user->carts as $cart) {
            //     // dd($product);
            //     if($cart->product->id==$product->id){
            //         $flag=true;
            //     }
            // }
            $is_mainpicture='';
            $galleryPicture=[];
        }
        return view('firstPage2',[
            'user'=>$user,
            'logo'=>$logo ,
            'hero'=>$hero ,
            'SI'=>$support_informations ,
            'advertisement'=>$advertisement,
            'product_label'=>$product_label,
            'comments'=>$comments,
            'banner'=>$banner,
            'products'=>$products,
        ]);
    }
    public function send_code_signup(Request $request){
        $flag = true;
        $user = User::where('phoneNumber', $request->phoneNumber)->first();
        if ($user) {
            $flag = 'cashSave';
        }
        Log::info($flag);
        if ($flag) {
            $code = rand(1000, 10000);
            phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
            // $apiKey = 'YTBhZjhlNDAtZGI1Zi00ZWQ1LTkwNmYtZWU2MWFhYTkzY2M0NTcxZGQ3ZjY2Yzk1MmNjZmFiM2M2ZjVmNjBhMDg2MTQ=';
            // $client = new \IPPanel\Client($apiKey);
            // $patternValues = [
            //     'activation_code' => $code,
            // ];
            // $bulkID = $client->sendPattern(
            //     '7fvdx77gveizxqn',  // pattern code
            //     '+983000505',  // originator
            //     $request->phoneNumber,  // recipient
            //     $patternValues,  // pattern values
            // );
            ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
                'Content-Type: application/json'
            ]);
            $payload = [
                'code' => '7fvdx77gveizxqn',
                'attributes' => [
                    'activation_code' => $code,
                ],
                'recipient' => $request->phoneNumber,
                'line_number' => '50002178584000',
                'number_format' => 'english'
            ];
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            $response = curl_exec($ch);

        }
        return response()->json($flag);
    }
    public function send_code_login(Request $request){
        $flag = false;
        $user = User::where('phoneNumber', $request->phoneNumber)->first();
        if ($user) {
            $flag = true;
        }
        Log::info($user);
        if ($flag) {
            $code = rand(1000, 10000);
            phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
            // $apiKey = 'YTBhZjhlNDAtZGI1Zi00ZWQ1LTkwNmYtZWU2MWFhYTkzY2M0NTcxZGQ3ZjY2Yzk1MmNjZmFiM2M2ZjVmNjBhMDg2MTQ=';
            // $client = new \IPPanel\Client($apiKey);
            // $patternValues = [
            //     'activation_code' => $code,
            // ];
            // $bulkID = $client->sendPattern(
            //     '7fvdx77gveizxqn',  // pattern code
            //     '+983000505',  // originator
            //     $request->phoneNumber,  // recipient
            //     $patternValues,  // pattern values
            // );
            ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
                'Content-Type: application/json'
            ]);
            $payload = [
                'code' => '7fvdx77gveizxqn',
                'attributes' => [
                    'activation_code' => $code,
                ],
                'recipient' =>  $request->phoneNumber,
                'line_number' => '50002178584000',
                'number_format' => 'english'
            ];
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            $response = curl_exec($ch);
        }
        return response()->json($flag);
    }
    public function removeActivationCode(Request $request){
        $row = phone_code::where('phoneNumber', $request->phoneNumber)->first();
        if ($row) {
            $row->delete();
        }
        return response()->json($row);
    }
    // public function signup_signin(Request $request){

    //     if($request['state']=='signin'){
    //         return $this->signup($request);
    //     }
    //     if($request['state']=='signup'){
    //         return $this->signin($request);
    //     }
    //     // dd($request->all());
    // }
    public function signup_with_ajax(Request $request){
        // $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        // $code= substr(str_shuffle(str_repeat($chars, 5)), 0,6);
        // $createdUser=User::create([
        //     "name"=>$request['name'],
        //     "family"=>$request['family'],
        //     "phoneNumber"=>$request['phoneNumber'],
        //     "email"=>null,
        //     "password"=>$request['password'],
        //     "referral_code"=>$code,
        //     "invitation_code"=>$request['invitation_code'],
        // ]);

        // $role=role::where('ea_title','user')->first();
        // role_user::create([
        //     'user_id'=>$createdUser->id,
        //     'role_id'=>$role->id,
        // ]);
        // Auth::login($createdUser);
        // return redirect()->back();
        // dd($request->all());
    }
    public function signin_with_ajax(Request $request){
        // $user=User::where('phoneNumber',$request->phoneNumber)->first();
        // Auth::login($user);
        // return redirect()->back();
        // dd($request->all());

    }
    public function checkUser(Request $request){
        $exists=false;
        $confirmation=false;
        $confirmation=false;
        $user= User::where('phoneNumber',$request['phoneNumber'])->first();

        if($user){
            $exists=true;
        }
        
        if($request->state=='signin'){
            if($request->password_format=='password'){
                if(Hash::check($request->password_or_code,$user->password)){
                    $confirmation=true;
                }
            }else{
                $phone_code=phone_code::where('phoneNumber',$request->phoneNumber)->first();
                if($phone_code){
                    if($phone_code->code == $request->password_or_code && $request->phoneNumber == $phone_code->phoneNumber){
                        $confirmation=true;
                    }
                }
            }
        }
        if($request->state=='signup'){
            $phone_code=phone_code::where('phoneNumber',$request->phoneNumber)->first();
            if($phone_code){
                if($phone_code->code == $request->password_or_code && $request->phoneNumber == $phone_code->phoneNumber){
                    $confirmation=true;
                }
            }
        }
        return response()->json(
            [
                'exists'=>$exists,
                'state'=>$request->state ,
                'confirmation'=>$confirmation,
                'format'=>$request->password_format,
             ]
            // $request->all()
            );
    }
    public function cartInformation(Request $request){
        // dd($request->all());
        $products=json_decode($request->products[0], true);
        // dd($products);
        $flag=false;
        //  باپکیچ ورتا زمان و تاریخ شمسی را میگیریم
        $dateAndTime=explode(' ',verta());
        $date=implode('/',explode('-',$dateAndTime[0]));
        $time=$dateAndTime[1];
        $receipt=null;
        $password='';
        // dd($request->all());
        if(Auth::check()){
            $user=Auth::user();
        }else{
            if(isset($request['password'])){
                $password=$request->password;
            }else{
                $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                $password= substr(str_shuffle(str_repeat($chars, 5)), 0,6);
            }
            if(User::where('phoneNumber',$request->phoneNumber)->first()){
                $flag=true;
            }
            $user=User::updateOrCreate(    
            ['phoneNumber'=>$request->phoneNumber],
            [
                'name'     => $request->name,
                'family'   => $request->family,
                'password' => $password,
            ],
            );
            if($flag==false){
                $role=role::where('ea_title','user')->first();
                role_user::create([
                    'user_id'=>$user->id,
                    'role_id'=>$role->id,
                ]);                
            }
            Auth::login($user);
        }
        // dd($user);
        
        $address=address::firstOrCreate([
            "user_id" => $user->id,
            "province_id" => $request->province_id,
            "city_id" => $request->city_id,
            "location" => $request->location,
            "phoneNumber" => $request->phoneNumber,
            "postalCode" => $request->postalCode,
        ]);

        if(isset($receipt['receipt'])){
            $file=$request->file('receipt');
            $fullName=Str::uuid().$file->getClientOriginalName();
            $receipt=$request->file("receipt")->storeAs("receipts",$fullName,"public");
        }
        $code = rand(1000, 100000000);

        $user=Auth::user();
        $code = rand(1000, 100000000);
        $cost=$request->finalAmount;
        if(isset($request->discuntCode)){
            $discuntCode=discunt_code::find($request->discuntCode);
            if($discuntCode->free_shipping==0){
                $cost=$request->finalAmount+150000;
            }
        }

        $order=order::create([
            'address_id'=>$address->id,
            'user_id'=>$user->id,
            'order_status_id'=>1,
            'description'=>$request->order_description,
            'order_code'=>$code,
            'receipt'=>$receipt,
            'onlinePayment'=>1,
            'date'=>$date,
            'time'=>$time,
            'cost'=>$cost,
        ]);
        if($products!=null){
            if(count($products)>0){
                foreach ($products as $product) {
                    $cart=cart::create([
                        'user_id'=>$user->id,
                        'product_id'=>$product['id'],
                        'order_id'=>$order->id,
                        'quantity'=>$product['quantity'],
                        'pack_id'=>null,
                    ]);
                }
            }
        }
        $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
        if(count($user->carts)>0){
            foreach ($user->carts as $cart) {
                $cart->order_id=$order->id;
                $cart->save();
            }
        }
        return view('client.cart.receipt',['code'=>$code ,'date'=>$date ,'time'=>$time , 'user'=>$user]);
    }
    public function innerDashboard(){
        return view('innerDashboard');
    }
    public function recursiveCategory1(){
        $cat=category::where('parent_id',0)->first();
        $cats=category::where('parent_id',$cat->id)->with('children')->get();
        $result=$this->recursiveCategory2($cats->all());
        return $result;
    }
    public function getHeaderSubCats($category){
        $cats=category::where('parent_id',$category)->with('children')->get();
        $result=$this->recursiveCategory2($cats->all());
        return response()->json($result);
    }

// public function recursiveCategory2($categories)
// {
//     $result = '';

//     if ($categories instanceof \Illuminate\Support\Collection) {
//         $categories = $categories->all();
//     }

//     if (!is_iterable($categories)) {
//         return '';
//     }

//     foreach ($categories as $category) {

//         if (!$category || $category->is_active != 1) {
//             continue;
//         }

//         $children = $category->children ?? [];

//         // رد شدن از دسته بندی اصلی
//         if ($category->id == 1) {
//             $result .= $this->recursiveCategory2($children);
//             continue;
//         }

//         // شروع ستون دسته بندی
//         $result .= "
//             <div class='flex flex-col gap-5'>

//                 <!-- عنوان دسته بندی -->
//                 <a href='{$category->id}'
//                    class='flex items-center gap-2 text-[15px] font-bold text-gray-800 whitespace-nowrap hover:text-blue-600 transition'>

//                     <span class='text-gray-500 text-xl'>‹</span>

//                     <span>{$category->title}</span>

//                     <span class='w-[2px] h-[17px] bg-red-500 mr-auto'></span>

//                 </a>

//                 <!-- زیر دسته بندی ها -->
//                 <div class='flex flex-col gap-5 pr-6 text-sm text-gray-400'>
//         ";

//         foreach ($children as $child) {

//             if (!$child || $child->is_active != 1) {
//                 continue;
//             }

//             $result .= "
//                 <a href='{$child->id}'
//                    class='hover:text-blue-600 transition duration-200'>
//                     {$child->title}
//                 </a>
//             ";
//         }

//         $result .= "
//                 </div>
//             </div>
//         ";

//         // بررسی زیرمجموعه های عمیق تر
//         foreach ($children as $child) {

//             if (
//                 $child->is_active == 1 &&
//                 $child->children &&
//                 $child->children->isNotEmpty()
//             ) {
//                 $result .= $this->recursiveCategory2($child->children);
//             }
//         }
//     }

//     return $result;
// }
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
    // public function recursiveCategory2($categories){
    //     $result="<ul class='pr-5'>";
    //     if(!is_array($categories)){
    //         if($categories->is_active==1){
    //             if($categories->parent_id!=0){
    //                 if($categories->id!=1){
    //                     $result.="<a class='flex items-center text-center gap-1 mr-5 text-blue-300'>$categories->title</a>";
    //                 }
    //             }
    //             if($categories["children"]){
    //                 // dd($categories["children"]);
    //                 foreach ($categories["children"]->all() as $children) {
    //                     if($children->is_active==1){

    //                         $result.= "<ul class='pr-5'>";
    //                         $result.="<a class='flex items-center text-center gap-1 mr-5'><input type='radio' name='parent_id' value='$children->id'>$children->title</a>";
    //                         $result.= "</ul>";
    //                         if($children["children"]){
    //                             $result.=$this->recursiveCategory2($children['children']->all());
    //                         }
    //                     }
    //                 }
    //             }
    //         }else{
    //             $result='';
    //         }
    //         return $result;
    //     }
    //     foreach ($categories as $category) {
    //         // $result.='<ul>';
    //         $result.=$this->recursiveCategory2($category);
    //         $result.='</ul>';
    //     }
    //     $result.='</ul>';
    //     return $result;
    // }
    public function aboutMy(){
        $localCash='cashSave';
        $comments=staticUser::all();
        $support_informations=support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();
        // $product=product::find(8);
        $user=Auth::user();
        $flag=false;
        if($localCash=='cashSave'){
            if($user){
                $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
                if(count($user->carts)>0){
                    foreach ($user->carts as $cart) {
                        if($cart->product->medias){
                            foreach ($cart->product->medias as $media) {
                                if($media->is_main==1){
                                    $cart->product->path=$media->path;
                                }
                            }
                        }
                        if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
                            $campare = $cart->product->price - $cart->product->discunt;
                            $x = $campare / $cart->product->price;
                            $cart->product->percent = intval($x * 100);
                        }
                        
                        
                    }
                }
                $is_mainpicture='';
                $galleryPicture=[];
            }
        }
        $parentCategories=category::where('parent_id',0)->get();
        $subCats=$this->recursiveCategory1();
        $brands=brand::where('show_in_home',1)->get();

        $categories = category::has('products')->get();
        $category_products=[];
        foreach ($categories[0]->products as $product) {
            foreach($product->medias as $media){
                if($media->is_main!=1){
                    $product->is_main_image=$media->path;
                }else{
                    $product->is_main_image=$media->path;
                }
            }
            $category_products[]=$product;
        }
        $products=product::all();
        foreach ($products as $product) {
            foreach ($product->medias as $media) {
                if($media->is_main!=1){
                    $product->is_main_image=$media->path;
                }else{
                    $product->is_main_image=$media->path;
                }
            }
        }






        
        return view('aboutMy',[
            'user'=>$user,
            'logo'=>$logo ,
            'hero'=>$hero ,
            'SI'=>$support_informations ,
            'advertisement'=>$advertisement,
            'product_label'=>$product_label,
            'comments'=>$comments,
            'banner'=>$banner,
            'products'=>$products,
            'localCash'=>'cashSave',
            'parentCategories'=>$parentCategories,
            'categories'=>$categories,
            'category_products'=>$category_products,
            'subCats'=>$subCats,
            'brands'=>$brands,
        ]);
    }

    public function contactUs(){
        $localCash='cashSave';
        $comments=staticUser::all();
        $support_informations=support_information::all();
        $logo = headerSetting::first();
        $banner = banner::first();
        $hero = hero::first();
        $product_label = product_labels::first();
        $advertisement = advertisement::first();
        // $product=product::find(8);
        $user=Auth::user();
        $flag=false;
        if($localCash=='cashSave'){
            if($user){
                $user->load(['carts'=>function($query){$query->where('order_id',null)->get();}]);
                if(count($user->carts)>0){
                    foreach ($user->carts as $cart) {
                        if($cart->product->medias){
                            foreach ($cart->product->medias as $media) {
                                if($media->is_main==1){
                                    $cart->product->path=$media->path;
                                }
                            }
                        }
                        if ($cart->product->discunt!=null ||$cart->product->discunt>0 ) {
                            $campare = $cart->product->price - $cart->product->discunt;
                            $x = $campare / $cart->product->price;
                            $cart->product->percent = intval($x * 100);
                        }
                        
                        
                    }
                }
                $is_mainpicture='';
                $galleryPicture=[];
            }
        }
        $parentCategories=category::where('parent_id',0)->get();
        $subCats=$this->recursiveCategory1();
        $brands=brand::where('show_in_home',1)->get();

        $categories = category::has('products')->get();
        $category_products=[];
        foreach ($categories[0]->products as $product) {
            foreach($product->medias as $media){
                if($media->is_main!=1){
                    $product->is_main_image=$media->path;
                }else{
                    $product->is_main_image=$media->path;
                }
            }
            $category_products[]=$product;
        }
        $products=product::all();
        foreach ($products as $product) {
            foreach ($product->medias as $media) {
                if($media->is_main!=1){
                    $product->is_main_image=$media->path;
                }else{
                    $product->is_main_image=$media->path;
                }
            }
        }

        return view('contactUs',[
            'user'=>$user,
            'logo'=>$logo ,
            'hero'=>$hero ,
            'SI'=>$support_informations ,
            'advertisement'=>$advertisement,
            'product_label'=>$product_label,
            'comments'=>$comments,
            'banner'=>$banner,
            'products'=>$products,
            'localCash'=>$localCash,
            'parentCategories'=>$parentCategories,
            'categories'=>$categories,
            'category_products'=>$category_products,
            'subCats'=>$subCats,
            'brands'=>$brands,
        ]);
    }




    public function check(Request $request)
    {
        if ($request->code) {
            $validated = $request->validate([
                'phoneNumber' => ['required'],
                'code' => ['required'],
            ], [
                'phoneNumber.required' => 'وارد کردن شماره تلفن الزامی میباشد',
                'code.required' => 'وارد کردن کد یکبارمصرف الزامی میباشد',
            ]);
        }
        if ($request->password) {
            $validated = $request->validate([
                'phoneNumber' => ['required'],
                'password' => ['required'],
            ], [
                'phoneNumber.required' => 'وارد کردن شماره تلفن الزامی میباشد',
                'password.required' => 'وارد کردن گذرواژه الزامی میباشد',
            ]);
        }

        $user = User::where('phoneNumber', $request->phoneNumber)->whereNotNull('password')->first();

        if ($user) {
            if (isset($request->password)) {
                $checkHash = Hash::check($request->password, $user->password);
                if ($checkHash) {
                    $user->role;
                    Auth::login($user);
                    return to_route('home');
                }
            }
            if (isset($request->code)) {
                $phoneCode = phone_code::where('phoneNumber', $request->phoneNumber)->first();
                if ($phoneCode) {
                    if ($phoneCode->code == $request->code) {
                        $user->role;
                        Auth::login($user);
                        return to_route('home');
                    }
                }
            }
            return to_route('login')->with('error', 'لطفا اطلاعات خود را مجددا بررسی کنید');
        }
        return to_route('signup');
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


    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($features->isEmpty()) {
            return [];
        }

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

}


// // فقط دسته‌بندی‌هایی که محصول دارن
// $categories = Category::has('products')->get();

// // فقط دسته‌بندی‌هایی که محصول ندارن
// $categories = Category::doesntHave('products')->get();