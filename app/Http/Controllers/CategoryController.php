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
    public function edit(category $category){
        if($category->id!=1){
            $categoriessss = $this->recursiveCategory1('edit' , $category);
            $category->attributes;
            return view('category.edit',['category'=>$category  , 'categoriessss'=>$categoriessss]);
        }
        return view('category.edit',['category'=>$category]);

        dd("edit");
    }
    public function update(Request $request,category $category){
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
        if(isset($request->image_path)){
            storage::disk('public')->delete("category_medias/".$category->image_path);
            $fullName=Str::uuid().$request->image_path->getClientOriginalName();
            $format=$request->image_path->getClientOriginalExtension();
            $request->image_path->storeAs("category_medias","$fullName","public");
            $category->image_path=$fullName;
            $category->save();
        }
        $category->title=$validation['title'];
        $category->description=$request['description'];
        $category->summary=$request['summary'];
        if(isset($request['show_in_home'])){
            $category->show_in_home=$request->show_in_home;
            }else{
            $category->show_in_home=0;
        }
        if(isset($request['is_active'])){
            $category->is_active=$request->is_active;
            }else{
            $category->is_active=0;
        }
        $category->slug=$request->slug;
        if(isset($request->parent_id)){
            if($request->parent_id==$category->id){
                $category->parent_id=0;
            }else{
                $category->parent_id=$request->parent_id;
            }
        }
        $category->save();
        

        if(isset($request['subCategories'])){
            foreach ($request['subCategories'] as $subCategory) {
                // $subCategoryFullName=null;
                // $permision=true;
                // if($subCategory["title"]==null){
                //     $permision=false;
                // }
                // if($permision){
                //     if(isset($subCategory['image'])){
                //         $subCategoryFullName=Str::uuid().$subCategory['image']->getClientOriginalName();
                //         $subCategory['image']->storeAs("category_images","$subCategoryFullName","public");
                    // }
                    if(isset($subCategory['show_in_home'])){
                        $show_in_home=$subCategory->show_in_home;
                    }else{
                        $show_in_home=0;
                    }
                    if(isset($subCategory['is_active'])){
                        $is_active=$subCategory->is_active;
                    }else{
                        $is_active=0;
                    }
                    Category::create([
                        "title"=>$subCategory["title"],
                        "description"=>$subCategory["description"],
                        "summary"=>$subCategory["summary"],
                        "show_in_home"=>$show_in_home,
                        "is_active"=>$is_active,
                        "parent_id"=>$category->id,
                    ]);
                // }
            }
        }
        if(isset($request['attributes'])){
            foreach ($request['attributes'] as $attribute) {
                $permision=true;
                if($attribute==null){
                    $permision=false;
                }
                if($permision){
                    $attribute=attribute::create([
                        "title"=>$attribute,
                        "category_id"=>$category->id,
                    ]);
                }
            }
        }
        if(isset($request['deletedattributes'])){
            foreach ($request['deletedattributes'] as $attribute) {
                attribute::find($attribute)->delete();
            }
        }
        if(isset($request['editedAttributes'])){
            foreach ($request['editedAttributes'] as $id => $title) {
                if($title==null){
                    attribute::find($id)->delete();
                }else{
                    $attribute=attribute::find($id);
                    $attribute->title=$title;
                    $attribute->save();
                }
            }
        }
        if(isset($request->deletedSubCategories)){
            foreach ($request->deletedSubCategories as $subCategory) {
                // dd($subCategory);
                $this->delete(Category::find($subCategory));
            }
        }

        return to_route('category.list');
        dd("update");
    }
    public function delete(category $category){
        
        
        
        

        foreach ($category->children as $subCategory) {

            foreach ($subCategory->products as $product) {

                foreach ($product->packages as $package) {

                    foreach ($package->attributes as $attribute) {

                        $attribute->pivot->delete();

                    }

                }

                foreach ($product->attributes as $attribute) {

                    $attribute->pivot->delete();

                }

                $product->categories[0]->pivot->category_id=1;
                $product->categories[0]->pivot->save();

            }

            foreach ($subCategory->attributes as $attribute) {

                $attribute->delete();

            }
            $subCategory->parent_id=0;
            $subCategory->save();

        }

        foreach ($category->products as $product) {

            foreach ($product->packages as $package) {

                foreach ($package->attributes as $attribute) {

                    $attribute->pivot->delete();

                }

            }

            foreach ($product->attributes as $attribute) {

                $attribute->pivot->delete();

            }

            $product->categories[0]->pivot->category_id=1;
            $product->categories[0]->pivot->save();

        }
        foreach ($category->attributes as $attribute) {

            $attribute->delete();

        }

        Storage::disk('public')->delete("category_medias/".$category->image_path);
        $category->delete();

        return to_route('category.list');
        dd("delete");
    }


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
    
}
