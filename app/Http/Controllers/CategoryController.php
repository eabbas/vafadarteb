<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;
use App\Models\attribute;
use App\Models\user;
use App\Models\product_category;
use App\Models\product_media;
use App\Models\product_attribute;
use App\Models\package;
use App\Models\attribute_package;
use App\Models\package_media;
use App\Models\brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function create(){
        $categories = $this->recursiveCategory1('create');
        return view('category.create',['categories'=>$categories]);
        dd("create");
    }
    public function store(Request $request){
        // dd($request->all());
        $validation=$request->validate([
            'title'=>['required','max:255'],
            // 'description'=>['required','max:255'],
            // 'summary'=>['required','max:255'],
        ],[
            'title.required'=>" فیلد مورد نظر خالی است ",
            'title.max'=>" حداکثر کاراکتر 255 میباشد ",
            // 'description.required'=>" فیلد مورد نظر خالی است ",
            // 'description.max'=>" حداکثر کاراکتر 255 میباشد ",
            // 'summary.required'=>" فیلد مورد نظر خالی است ",
            // 'summary.max'=>" حداکثر کاراکتر 255 میباشد ",
        ]);
        if(isset($request['show_in_home'])){
            $show_in_home=$request['show_in_home'];
            }else{
            $show_in_home=0;
        }
        if(isset($request['is_active'])){
            $is_active=$request['is_active'];
            }else{
            $is_active=0;
        }
        $parent_id=0;
        if(isset($request->parent_id)){
            $parent_id=$request->parent_id;
        }
        $created_category=category::create([
            'title'=>$validation['title'],
            'description'=>$request['description'],
            'summary'=>$request['summary'],
            'show_in_home'=>$show_in_home,
            'is_active'=>$is_active,
            'image_path'=>$request['image_path'],
            'slug'=>$request['slug'],
            'parent_id'=>$parent_id,
        ]);
        
        // if(isset($request['attributes'])){
        //     foreach ($request['attributes'] as $attribute) {
        //         $permision=true;
        //         if($attribute==null){
        //             $permision=false;
        //         }
        //         if($permision){
        //             $attribute=attribute::create([
        //                 "title"=>$attribute,
        //                 "category_id"=>$created_category->id,
        //             ]);
        //         }
        //     }
        // }
        $this->syncAttributes($created_category, $request['attributes'] ?? []);

        if(isset($request->image_path)){
            $fullName=Str::uuid().$request->image_path->getClientOriginalName();
            $format=$request->image_path->getClientOriginalExtension();
            $request->image_path->storeAs("category_medias","$fullName","public");
            $created_category->image_path=$fullName;
            $created_category->save();
        }
        // dd($created_category);






        
        // if(!isset($request->parent_id)){
        //     $created_category=category::create([
        //         'title'=>$validation['title'],
        //         'description'=>$validation['description'],
        //         'summary'=>$validation['summary'],
        //         'show_in_home'=>$show_in_home,
        //         'is_active'=>$is_active,
        //         'image_path'=>$request['image_path'],
        //         'slug'=>$request['slug'],
        //         'parent_id'=>0,
        //     ]);
            
        //     if(isset($request['attributes'])){
        //         foreach ($request['attributes'] as $attribute) {
        //             $permision=true;
        //             if($attribute==null){
        //                 $permision=false;
        //             }
        //             if($permision){
        //                 $attribute=attribute::create([
        //                     "title"=>$attribute,
        //                     "category_id"=>$created_category->id,
        //                 ]);
        //             }
        //         }
        //     }
        //     if(isset($request->image_path)){
        //         $fullName=Str::uuid().$request->image_path->getClientOriginalName();
        //         $format=$request->image_path->getClientOriginalExtension();
        //         $request->image_path->storeAs("category_medias","$fullName","public");
        //         $created_category->image_path=$fullName;
        //         $created_category->save();
        //     }
        // }else{
        //     foreach ($request->parent_id as $parent_id) {
        //         $created_category=category::create([
        //             'title'=>$validation['title'],
        //             'description'=>$validation['description'],
        //             'summary'=>$validation['summary'],
        //             'show_in_home'=>$show_in_home,
        //             'is_active'=>$is_active,
        //             'image_path'=>1,
        //             'slug'=>$request['slug'],
        //             'parent_id'=>$parent_id,
        //         ]);    

        //         if(isset($request['attributes'])){
        //             foreach ($request['attributes'] as $attribute) {
        //                 $permision=true;
        //                 if($attribute==null){
        //                     $permision=false;
        //                 }
        //                 if($permision){
        //                     $attribute=attribute::create([
        //                         "title"=>$attribute,
        //                         "category_id"=>$created_category->id,
        //                     ]);
        //                 }

        //             }
        //         }
        //         if(isset($request->image_path)){
        //             $fullName=Str::uuid().$request->image_path->getClientOriginalName();
        //             $format=$request->image_path->getClientOriginalExtension();
        //             $request->image_path->storeAs("category_medias","$fullName","public");
        //             $created_category->image_path=$fullName;
        //             $created_category->save();
        //         }
        //     }
        // }


        return to_route('category.list');
        dd("store");
    }
    public function list(){
        $categories=category::all();
        return view('category.list',['categories'=>$categories]);
        dd("list");
    }
    public function single(category $category){
        if($category->id!=1){
            $category->attributes;
            $subCategories=$this->recursive1($category);
            return view('category.single',['category'=>$category , 'subCategories'=>$subCategories]);
        }
            return view('category.single',['category'=>$category]);
        dd("single");
    }
    // public function edit(category $category){
    //     if($category->id!=1){
    //         $categoriessss = $this->recursiveCategory1('edit' , $category);
    //         $category->attributes;
    //         return view('category.edit',['category'=>$category  , 'categoriessss'=>$categoriessss]);
    //     }
    //     return view('category.edit',['category'=>$category]);

    //     dd("edit");
    // }

    // public function delete(category $category){
        
        
        
        

    //     foreach ($category->children as $subCategory) {

    //         foreach ($subCategory->products as $product) {

    //             foreach ($product->packages as $package) {

    //                 foreach ($package->attributes as $attribute) {

    //                     $attribute->pivot->delete();

    //                 }

    //             }

    //             foreach ($product->attributes as $attribute) {

    //                 $attribute->pivot->delete();

    //             }

    //             $product->categories[0]->pivot->category_id=1;
    //             $product->categories[0]->pivot->save();

    //         }

    //         foreach ($subCategory->attributes as $attribute) {

    //             $attribute->delete();

    //         }
    //         $subCategory->parent_id=0;
    //         $subCategory->save();

    //     }

    //     foreach ($category->products as $product) {

    //         foreach ($product->packages as $package) {

    //             foreach ($package->attributes as $attribute) {

    //                 $attribute->pivot->delete();

    //             }

    //         }

    //         foreach ($product->attributes as $attribute) {

    //             $attribute->pivot->delete();

    //         }

    //         $product->categories[0]->pivot->category_id=1;
    //         $product->categories[0]->pivot->save();

    //     }
    //     foreach ($category->attributes as $attribute) {

    //         $attribute->delete();

    //     }

    //     Storage::disk('public')->delete("category_medias/".$category->image_path);
    //     $category->delete();

    //     return to_route('category.list');
    //     dd("delete");
    // }
    public function recursiveCategory1($state ,$category=null){
        $cats=category::where('parent_id',0)->with('children')->get();
        // dd($cats);
        if($state=='create'){
            $result=$this->recursiveCategory2($cats->all());
        }else{
            // $result=$this->recursiveCategory3($cats->all() ,$category);
            $result=$this->recursiveCategory4($cats->all() ,$category);
        }
        return $result;
    }  
    public function recursiveCategory2($categories , $category=null){
        $result="<ul class='pr-5'>";
        if(!is_array($categories)){
            if($categories->is_active==1){
                if($categories->parent_id==0){
                    $result.="<li class='flex items-center text-center gap-1 -mr-3 text-red-300'><input type='radio' name='parent_id' value='$categories->id'>$categories->title</li>";
                }else{
                    if($categories->id!=1){
                        $result.="<li class='flex items-center text-center gap-1 mr-5 text-blue-300'><input type='radio' name='parent_id' value='$categories->id'>$categories->title</li>";
                    }
                }
                if($categories["children"]){
                    // dd($categories["children"]);
                    foreach ($categories["children"]->all() as $children) {
                        if($children->is_active==1){

                            $result.= "<ul class='pr-5'>";
                            $result.="<li class='flex items-center text-center gap-1 mr-5'><input type='radio' name='parent_id' value='$children->id'>$children->title</li>";
                            $result.= "</ul>";
                            if($children["children"]){
                                $result.=$this->recursiveCategory2($children['children']->all());
                            }
                        }
                    }
                }
            }else{
                $result='';
            }
            return $result;
        }
        foreach ($categories as $category) {
            // $result.='<ul>';
            $result.=$this->recursiveCategory2($category);
            $result.='</ul>';
        }
        $result.='</ul>';
        return $result;
    }
    public function recursiveCategory4($categories , $currentCategory){
        $result="<ul class='pr-5'>";
        // dd($categories);
        if(!is_array($categories)){
            if($categories->is_active==1){
                if($categories->parent_id==0){
                    if($categories->id==$currentCategory->parent_id){
                        $result.="<li class='flex items-center text-center gap-1 -mr-3 text-red-300'><input type='radio' checked name='parent_id' value='$categories->id'>$categories->title</li>";
                    }else{
                        $result.="<li class='flex items-center text-center gap-1 -mr-3 text-red-300'><input type='radio' name='parent_id' value='$categories->id'>$categories->title</li>";
                    }
                }else{
                    if($categories->id!=1){
                        if($categories->id==$currentCategory->parent_id){
                            $result.="<li class='flex items-center text-center gap-1 mr-5 text-blue-300'><input type='radio' checked name='parent_id' value='$categories->id'>$categories->title</li>";
                        }else{
                            $result.="<li class='flex items-center text-center gap-1 mr-5 text-blue-300'><input type='radio' name='parent_id' value='$categories->id'>$categories->title</li>";
                        }
                    }
                }
                if($categories["children"]){
                    // dd($categories["children"]);
                    foreach ($categories["children"]->all() as $children) {
                        if($children->is_active==1){
                            $result.= "<ul class='pr-5'>";
                            if($children->id==$currentCategory->parent_id){
                                $result.="<li class='flex items-center text-center gap-1 mr-5'><input type='radio' checked name='parent_id' value='$children->id'>$children->title</li>";
                            }else{
                                $result.="<li class='flex items-center text-center gap-1 mr-5'><input type='radio' name='parent_id' value='$children->id'>$children->title</li>";
                            }
                            $result.= "</ul>";
                            if($children["children"]){
                                $result.=$this->recursiveCategory4($children['children']->all(),$currentCategory);
                            }
                        }
                    }
                }
            }else{
                $result='';
            }
            return $result;
        }
        foreach ($categories as $category) {
            // $result.='<ul>';
            $result.=$this->recursiveCategory4($category,$currentCategory);
            $result.='</ul>';
        }
        $result.='</ul>';
        return $result;
    }
    public function recursiveCategory3($categories , $category=null){
        $result="<ul class='pr-5'>";
        if(!is_array($categories)){
            if($categories->is_active==1){
                if($categories->parent_id==0){
                    if($category->parent_id!=$categories->parent_id){
                        $result.="<li class='flex items-center text-center gap-1 -mr-3 text-red-300'><input type='radio' name='parent_id' value='$categories->id'>$categories->title</li>";
                    }else{
                        $result.="<li class='flex items-center text-center gap-1 -mr-3 text-red-300'><input type='radio' checked name='parent_id' value='$categories->id'>$categories->title</li>";
                    }
                }else{
                    if($categories->id!=1){
                    if($category->parent_id!=$categories->parent_id){
                        $result.="<li class='flex items-center text-center gap-1 mr-5 text-blue-300'><input type='radio' name='parent_id' value='$categories->id'>$categories->title</li>";
                    }else{
                        $result.="<li class='flex items-center text-center gap-1 mr-5 text-blue-300'><input type='radio' checked name='parent_id' value='$categories->id'>$categories->title</li>";
                    }
    
                    }
                }
                if($categories["children"]){
                    // dd($categories["children"]);
                    foreach ($categories["children"]->all() as $children) {
                        if($children->is_active==1){
                            $result.= "<ul class='pr-5'>";
                            if($category->parent_id!=$categories->parent_id){
                                $result.="<li class='flex items-center text-center gap-1 mr-5'><input type='radio' name='parent_id' value='$children->id'>$children->title</li>";
        
                            }else{
                                $result.="<li class='flex items-center text-center gap-1 mr-5'><input type='radio' checked name='parent_id' value='$children->id'>$children->title</li>";
                            }
                            $result.= "</ul>";
                            if($children["children"]){
                                $result.=$this->recursiveCategory3($children['children']->all());
                            }
                        }
                    }
                }
            }else{
                $result='';
            }
            return $result;
        }
        foreach ($categories as $category) {
            // $result.='<ul>';
            $result.=$this->recursiveCategory3($category);
            $result.='</ul>';
        }
        $result.='</ul>';
        return $result;
    }
    public function recursive1($category){
        return $this->recursive2($category->children->all());
    }
    public function recursive2($categories){
        $result="<ul class='pr-5'>";
        if(!is_array($categories)){
            if($categories->parent_id==0){
                $result.="<li class='flex items-center text-center gap-1 -mr-3'>$categories->title</li>";
            }else{
                if($categories->id!=1){
                    $result.="<li class='flex items-center text-center gap-1 mr-5'>$categories->title</li>";
                }
            }
            if($categories["children"]){
                // dd($categories["children"]);
                foreach ($categories["children"]->all() as $children) {
                    $result.= "<ul class='pr-5'>";
                    $result.="<li class='flex items-center text-center gap-1 mr-5'>$children->title</li>";
                    $result.= "</ul>";
                    if($children["children"]){
                        $result.=$this->recursive2($children['children']->all());
                    }
                }
            }

            return $result;
        }
        foreach ($categories as $category) {
            // $result.='<ul>';
            $result.=$this->recursive2($category);
            $result.='</ul>';
        }
        $result.='</ul>';
        return $result;
    }
    // public function getCategoryProducts(category $category){
    //     foreach ($category->products as $product) {
    //         foreach($product->medias as $media){
    //             if($media->is_main!=1){
    //                 $product->is_main_image=$media->path;
    //             }else{
    //                 $product->is_main_image=$media->path;
    //             }
    //         }
    //     }
    //     return response()->json($category->products);
    // }
    public function getCategoryProducts(category $category)
    {
        // دریافت محصولات دسته‌بندی به همراه تصاویر
        $category->load('products.medias');

        foreach ($category->products as $product) {

            // اعمال اطلاعات محصول متغیر و ویژگی‌های پیش‌فرض
            $this->applyDefaultVariant($product);

            // پیدا کردن تصویر اصلی
            $mainMedia = $product->medias->firstWhere('is_main', 1);
            // $images=product_media::where('product_id',$product->id)->get();
            // foreach ($images as $image) {
            //     if($image->is_main==1){
            //         $mainMedia=$image;
            //     }
            // }
            if (!$mainMedia) {
                $mainMedia = $product->medias->first();
            }

            $product->is_main_image = $mainMedia
                ? $mainMedia->media_path
                : null;
        }
        return response()->json($category->products);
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
    private function syncAttributes(Category $category, array $items): void
    {
        // پاک‌سازی مقادیر ورودی
        $rows = collect($items)
            ->map(fn($item) => trim((string) $item))
            ->filter(fn($item) => $item !== '')
            ->unique()
            ->values();

        // ذخیره ویژگی‌های جدید یا به‌روزرسانی ویژگی‌های موجود
        $keep = [];

        foreach ($rows as $key) {

            $attr = $category->attributes()->updateOrCreate(
                ['key' => $key]
            );

            $keep[] = $attr->id;
        }

        // پیدا کردن ویژگی‌هایی که از لیست حذف شده‌اند
        $removedIds = $category->attributes()
            ->whereNotIn('id', $keep)
            ->pluck('id');

        // حذف ویژگی‌های قدیمی و ارتباطات آن‌ها
        if ($removedIds->isNotEmpty()) {

            package_attribute::whereIn('attribute_id', $removedIds)->delete();

            product_attributes::whereIn('attribute_id', $removedIds)->delete();

            attribute::whereIn('id', $removedIds)->delete();
        }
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




    public function adminShow(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:categories,id',
        ]);

        $category = category::with([
            'parent',
            'children',
            'attributes',
        ])->findOrFail($request->id);

        $subCats = '';

        if ($category->children->isNotEmpty()) {
            $subCats = $this->recursive1($category);
        }

        return response()->json([
            'id' => $category->id,
            'title' => $category->title,
            'description' => $category->description,
            'is_active' => (int) $category->is_active,
            'show_in_home' => (int) $category->show_in_home,
            'image' => $category->image_path
                ? asset('storage/category_medias/' . $category->image_path)
                : null,
            'parent' => $category->parent,
            'subCats' => $subCats,
            'attributes' => $category->attributes->pluck('key')->values(),
        ]);
    }
    public function edit(Request $request, category $category = null)
    {
        // دریافت شناسه از درخواست AJAX
        $id = $request->input('id');

        if (!$id && $category) {
            $id = $category->id;
        }

        $category = category::with('attributes')->findOrFail($id);

        // جلوگیری از انتخاب خود دسته و زیرمجموعه‌های آن به‌عنوان والد
        $excludedIds = $this->getDescendantCategoryIds($category);
        $excludedIds[] = $category->id;

        $cats = category::whereNotIn('id', $excludedIds)
            ->select('id', 'title', 'parent_id')
            ->orderBy('title')
            ->get();

        return response()->json([
            'cat' => [
                'id' => $category->id,
                'title' => $category->title,
                'description' => $category->description,
                'summary' => $category->summary,
                'slug' => $category->slug,
                'is_active' => (int) $category->is_active,
                'show_in_home' => (int) $category->show_in_home,
                'parent_id' => $category->parent_id,
                'image_path' => $category->image_path,
                'image' => $category->image_path,
            ],
            'attributes' => $category->attributes->map(function ($attribute) {
                return [
                    'id' => $attribute->id,
                    'key' => $attribute->key,
                ];
            })->values(),
            'cats' => $cats,
        ]);
    }
    public function update(Request $request)
    {
        $request->validate([
            'cat_id' => 'required|integer|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'parent_id' => 'nullable|integer',
            'attributes' => 'nullable|array',
            'attributes.*.id' => 'nullable|integer',
            'attributes.*.key' => 'nullable|string|max:255',
        ], [
            'title.required' => 'فیلد عنوان دسته‌بندی خالی است.',
            'title.max' => 'حداکثر طول عنوان ۲۵۵ کاراکتر است.',
            'image.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.max' => 'حجم تصویر نباید بیشتر از ۲ مگابایت باشد.',
        ]);

        DB::transaction(function () use ($request) {

            $category = category::findOrFail($request->cat_id);

            // بررسی والد انتخاب‌شده
            $parentId = (int) $request->input('parent_id', 0);

            $excludedIds = $this->getDescendantCategoryIds($category);
            $excludedIds[] = $category->id;

            if ($parentId !== 0) {
                if (in_array($parentId, $excludedIds)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'parent_id' => 'این دسته‌بندی نمی‌تواند والد انتخاب‌شده باشد.',
                    ]);
                }

                if (!category::where('id', $parentId)->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'parent_id' => 'دسته‌بندی والد انتخاب‌شده معتبر نیست.',
                    ]);
                }
            }

            // اطلاعات اصلی
            $category->title = $request->title;
            $category->description = $request->description;
            $category->parent_id = $parentId;
            $category->show_in_home = $request->boolean('show_in_home') ? 1 : 0;
            $category->is_active = $request->boolean('is_active') ? 1 : 0;
            $category->save();

            // حذف تصویر قبلی در صورت درخواست کاربر
            if (
                $request->filled('removedImg') &&
                $request->removedImg === $category->image_path
            ) {
                if ($category->image_path) {
                    Storage::disk('public')->delete(
                        'category_medias/' . $category->image_path
                    );
                }

                $category->image_path = null;
                $category->save();
            }

            // جایگزینی تصویر
            if ($request->hasFile('image')) {

                if ($category->image_path) {
                    Storage::disk('public')->delete(
                        'category_medias/' . $category->image_path
                    );
                }

                $file = $request->file('image');

                $fullName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                $file->storeAs(
                    'category_medias',
                    $fullName,
                    'public'
                );

                $category->image_path = $fullName;
                $category->save();
            }

            // بروزرسانی ویژگی‌ها
            $keepIds = [];

            foreach ($request->input('attributes', []) as $item) {

                $key = trim($item['key'] ?? '');

                if ($key === '') {
                    continue;
                }

                $attribute = null;

                // اگر ویژگی قبلاً وجود داشته، همان را ویرایش کن
                if (!empty($item['id'])) {
                    $attribute = $category->attributes()
                        ->where('id', $item['id'])
                        ->first();
                }

                if ($attribute) {
                    $attribute->key = $key;
                    $attribute->save();
                } else {
                    $attribute = $category->attributes()->create([
                        'key' => $key,
                    ]);
                }

                $keepIds[] = $attribute->id;
            }

            // حذف ویژگی‌هایی که از فرم حذف شده‌اند
            $removedAttributes = $category->attributes()
                ->whereNotIn('id', $keepIds)
                ->get();

            foreach ($removedAttributes as $attribute) {
                $attribute->delete();
            }
        });

        return to_route('category.list')
            ->with('message', 'دسته‌بندی با موفقیت ویرایش شد.');
    }
    public function delete($id)
    {
        $category = category::findOrFail($id);

        if ($category->id == 1) {
            return to_route('category.list')
                ->with('message', 'دسته‌بندی پیش‌فرض قابل حذف نیست.');
        }

        DB::transaction(function () use ($category) {
            $this->deleteCategoryData($category);
        });

        return to_route('category.list')
            ->with('message', 'دسته‌بندی با موفقیت حذف شد.');
    }
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:categories,id',
        ]);

        $ids = collect($request->ids)
            ->map(fn($id) => (int) $id)
            ->reject(fn($id) => $id === 1)
            ->unique()
            ->values();

        DB::transaction(function () use ($ids) {

            foreach ($ids as $id) {

                $category = category::find($id);

                if (!$category) {
                    continue;
                }

                $this->deleteCategoryData($category);
            }
        });

        return to_route('category.list')
            ->with('message', 'دسته‌بندی‌های انتخاب‌شده با موفقیت حذف شدند.');
    }
    private function deleteCategoryData(category $category): void
    {
        $category->load([
            'children.attributes',
            'children.products.packages.attributes',
            'children.products.attributes',
            'children.products.categories',

            'products.packages.attributes',
            'products.attributes',
            'products.categories',

            'attributes',
        ]);

        // انتقال محصولات زیر‌دسته‌ها به دسته پیش‌فرض
        foreach ($category->children as $subCategory) {

            foreach ($subCategory->products as $product) {
                $this->moveProductToDefaultCategory(
                    $product,
                    $subCategory->id
                );
            }

            // حذف ویژگی‌های زیر‌دسته
            foreach ($subCategory->attributes as $attribute) {
                $attribute->delete();
            }

            // زیر‌دسته مستقیم، بدون والد می‌شود
            $subCategory->parent_id = 0;
            $subCategory->save();
        }

        // انتقال محصولات خود دسته به دسته پیش‌فرض
        foreach ($category->products as $product) {
            $this->moveProductToDefaultCategory(
                $product,
                $category->id
            );
        }

        // حذف ویژگی‌های خود دسته
        foreach ($category->attributes as $attribute) {
            $attribute->delete();
        }

        // حذف تصویر دسته
        if ($category->image_path) {
            Storage::disk('public')->delete(
                'category_medias/' . $category->image_path
            );
        }

        $category->delete();
    }
    private function moveProductToDefaultCategory($product, int $categoryId): void
    {
        // حذف ارتباط ویژگی‌های بسته‌ها
        foreach ($product->packages as $package) {
            foreach ($package->attributes as $attribute) {
                $attribute->pivot->delete();
            }
        }

        // حذف ارتباط ویژگی‌های محصول
        foreach ($product->attributes as $attribute) {
            $attribute->pivot->delete();
        }

        // انتقال محصول به دسته پیش‌فرض و حذف ارتباط قبلی
        $product->categories()->syncWithoutDetaching([1]);
        $product->categories()->detach($categoryId);
    }
    private function getDescendantCategoryIds(category $category): array
    {
        $ids = [];
        $parentIds = [$category->id];

        while (!empty($parentIds)) {

            $children = category::whereIn('parent_id', $parentIds)
                ->pluck('id')
                ->toArray();

            if (empty($children)) {
                break;
            }

            $ids = array_merge($ids, $children);
            $parentIds = $children;
        }

        return array_unique($ids);
    }
}