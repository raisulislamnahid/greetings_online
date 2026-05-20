<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\AdminActionLogger;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductStock;
use App\Models\ProductSerial;
use Illuminate\Support\Str;
use App\Traits\CreateSlug;
use Brian2694\Toastr\Facades\Toastr;
use Intervention\Image\Laravel\Facades\Image;
use Auth;
use DB;


class ProductController extends Controller
{
    use CreateSlug;
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:product-view,admin', ['only' => ['products']]);
        $this->middleware('permission:product-create,admin', ['only' => ['createproduct']]);
        $this->middleware('permission:product-edit,admin', ['only' => ['editproduct']]);
        $this->middleware('permission:product-delete,admin', ['only' => ['destroyproduct']]);

        $this->middleware('permission:product-category-view,admin', ['only' => ['productcats']]);
        $this->middleware('permission:product-category-create,admin', ['only' => ['createcat']]);
        $this->middleware('permission:product-category-edit,admin', ['only' => ['editcategory']]);
        $this->middleware('permission:product-category-delete,admin', ['only' => ['destroycat']]); 

        $this->middleware('permission:product-subcategory-view,admin', ['only' => ['productsubcats']]);
        $this->middleware('permission:product-subcategory-create,admin', ['only' => ['createsubcat']]);
        $this->middleware('permission:product-subcategory-edit,admin', ['only' => ['editsubcategory']]);
        $this->middleware('permission:product-subcategory-delete,admin', ['only' => ['destroysubcat']]);
        
    }


    public function products(){
        $products = Product::orderBy('id','desc')->get();
        return view('backend.products.products',compact('products'));
    }

    public function createproduct(){
        $main_cats = ProductCategory::where('parent_id' ,'=' , null)->get();
        return view('backend.products.create')->with(compact('main_cats'));
    }
    public function editproduct($id){
        $data = Product::where('id',$id)->first();
        $main_cats = ProductCategory::where('parent_id' ,'=' , null)->get();
        // categroy id make array for query
        $category_id = [];
        if($data->category_id) {
            $category_id[] = $data->category_id;
        }if($data->subcategory_id) {
            $category_id[] = $data->subcategory_id;
        }
        $sub_cats = ProductCategory::where('parent_id' ,'!=' , null)->get();

        return view('backend.products.editproduct')->with(compact('main_cats','data','sub_cats'));
    }
    

    public function storeproduct(Request $request){
        if($request->isMethod('post')){
            $data = $request->all();


            $product = new Product;

            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(200, 200, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/products/' . $filename));
                $product->feature_image = $filename;
            }

            $product->title             = $data['title'];
            $product->slug              = $this->createSlug('products', $data['title']);   
            $product->category_id       = $data['category_id'];
            $product->subcategory_id    = $data['subcategory_id'];
            $product->purchase_price    = $data['purchase_price'];
            $product->selling_price     = $data['selling_price'];
            $product->discount          = ($data['discount_price']) ? $data['discount_price'] : 0;
            $product->summery           = $data['summery'];
            $product->specification     = $data['specification'];
            $product->description       = $data['description'];
            $product->stock             = ($data['stock']) ? ($data['stock']) : null;
            $product->sku               = ($data['sku']) ? ($data['sku']) : null;
            $product->meta_title        = $data['meta_title'];
            $product->meta_keywords     = $data['meta_keywords'];
            $product->meta_description  = $data['meta_description'];
            $product->cash_on_delivery  = 1;
            $product->status            = $data['status'];
            $product->save();

            // if(!empty($data['gallery'])){

            //     foreach($data['gallery'] as $img){
            //         $img = new ProductImage;
            //         $img->product_id  = $product->id ;

            //         $image = $request->file('image');
            //         $filename = time() . '.' . $image->getClientOriginalExtension();
            //         $image = Image::read($image);
            //         // Resize image
            //         $image->resize(470, 470, function ($constraint) {
            //             $constraint->aspectRatio();
            //         })->save(public_path('assets/images/products/gallery/' . $filename));
            //         $img->image = $filename;

            //         $img->save();
            //     }
            // }


            // gallery Image upload
            if ($request->hasFile('gallery')) {
                $gallery_image = $request->file('gallery');
                foreach ($gallery_image as $image) {
                    $new_image_name = uniqid().'.'.$image->getClientOriginalExtension();
                    $image_path = public_path('assets/images/products/gallery/' . $new_image_name);
                    $image_resize = Image::read($image);
                    $image_resize->resize(200, 200);
                    $image_resize->save($image_path);
                    $image->move(public_path('assets/images/products/gallery/'), $new_image_name);

                    ProductImage::insert([
                        'product_id' => $product->id,
                        'image' => $new_image_name
                    ]);
                }
            }


            if($data['stock'] > 0){
                ProductStock::insert([
                    'product_id'    => $product->id,
                    'created_by'    => Auth::guard('admin')->user()->id,
                    'purchase_price'    => $data['purchase_price'],
                    'selling_price'    => $data['selling_price'],
                    'stock'    => $data['stock'],
                    'date'    => now()->format('Y-m-d')
                ]);
            }
            
            $action = 'Product Created';
            $details = Auth::guard('admin')->user()->first_name . ' Product Created at ' . now();
            $this->logAdminAction($action, $details);

            toast('Product added successfully.','success');
            return back();

        };
    }

    public function updateproduct(Request $request,$id){
        $data = $request->all();
        if(!empty($data['image'])){
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(540, 640, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/products/' . $filename));
            $image = $filename;
        }else{
            $image = $data['c_image'];
        }

        Product::where('id',$id)->update([
            'title'                 => $data['title'],
            'category_id'           => $data['category_id'],
            'subcategory_id'        => $data['subcategory_id'],
            'discount'              => ($data['discount_price']) ? $data['discount_price'] : 0,
            'summery'               => $data['summery'],
            'specification'         => $data['specification'],
            'description'           => $data['description'],
            'meta_title'            => $data['meta_title'],
            'meta_keywords'         => $data['meta_keywords'],
            'meta_description'      => $data['meta_description'],
            'feature_image'         => $image,
        ]);

        $action = 'Product Updated';
        $details = Auth::guard('admin')->user()->first_name . ' Product Updated at ' . now();
        $this->logAdminAction($action, $details);
        toast('Product Updated successfully.','success');
        return back();
    }

    public function productcats(){
        $cats = ProductCategory::where('parent_id' ,'=' , null)->get();
        return view('backend.products.category.categories',compact('cats'));
    }
    public function createcat(){

        return view('backend.products.category.createcat');
    }

    public function savecategory(Request $request){
        $request->validate([
            'name' => 'required',
        ]);

        $data = new ProductCategory;
        $data->name = $request->name;

        if(!empty($request->slug)){
            $slug = Str::slug($request->slug);
        }else{
            $slug = Str::slug($request->name);
        }
        $data->slug = $slug;
        // $data->meta_title = ($request->meta_title) ? $request->meta_title : null;
        // $data->meta_keywords = ($request->meta_keywords) ? $request->meta_keywords : null;
        // $data->meta_description = ($request->meta_description) ? $request->meta_description : null;

        $store = $data->save();
        if($store){
            toast('Category Create Successfully.','success');
        }else{

            toast('Category Cannot Create.!','warning');
        }

        $action = 'Product category Created';
        $details = Auth::guard('admin')->user()->first_name . ' Product category Created at ' . now();
        $this->logAdminAction($action, $details);

        toast('Product Category added successfully.','success');
        return redirect()->route('product.category.home');
    }

    public function editcategory($id){
        $data = ProductCategory::where('id',$id)->first();
        return view('backend.products.category.editcat',compact('data'));
    }

    public function updatecategory(Request $request,$id){
        $request->validate([
            'name' => 'required',
        ]);

        $store = ProductCategory::where('id',$id)->update([
            'name'      => $request->name,
            'slug'      => Str::slug($request->slug),
        ]);
        if($store){
            toast('Category Create Successfully.','success');
        }else{

            toast('Category Cannot Create.!','warning');
        }

        $action = 'Product category updated';
        $details = Auth::guard('admin')->user()->first_name . ' Product category updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Product Category Updated successfully.','success');
        return redirect()->route('product.category.home');
    }

    public function productsubcats(){
        $cats = ProductCategory::where('parent_id' ,'!=' , null)->get();
        return view('backend.products.subcategory.categories',compact('cats'));
    }

    public function createsubcat(){
        $categories = ProductCategory::where('parent_id' ,'=' , null)->get();
        return view('backend.products.subcategory.createcat',compact('categories'));
    }

    public function savesubcategory(Request $request){
        $request->validate([
            'name' => 'required',
        ]);

        $data = new ProductCategory();
        $data->name = $request->name;
        $data->parent_id = $request->parent_id;
        $mainCatName = ProductCategory::where('id',$request->parent_id)->first()->name;
        if(!empty($request->slug)){
            $slug = Str::slug($request->slug);
        }else{
            $slug = Str::slug($request->name .'-'.$mainCatName);
        }
        $data->slug = $slug;

        $store = $data->save();
        if($store){
            toast('Sub Category Create Successfully.','success');
        }else{
            toast('Sub Category Cannot Create.!','warning');
        }

        $action = 'Product sub-category created';
        $details = Auth::guard('admin')->user()->first_name . ' Product sub-category created at ' . now();
        $this->logAdminAction($action, $details);
        toast('Product Sub Category Updated successfully.','success');
        return redirect()->route('product.subcat.home');
    }

    public function editsubcategory($id){
        $categories = ProductCategory::where('parent_id' ,'=' , null)->get();
        $data = ProductCategory::where('id',$id)->first();
        return view('backend.products.subcategory.editcat',compact('data','categories'));
    }


    public function updatesubcategory(Request $request , $id){
        ProductCategory::where('id',$id)->update([
            'name'      => $request->name,
            'parent_id'      => $request->parent_id,
            'slug'      => Str::slug($request->slug),
            'status'      => $request->status,
        ]);
        $action = 'Product sub-category updated';
        $details = Auth::guard('admin')->user()->first_name . ' Product sub-category updated at ' . now();
        $this->logAdminAction($action, $details);
        toast('Product Sub Category Updated successfully.','success');
        return redirect()->route('product.subcat.home');
    }

    public function deletecategory($id){

        ProductCategory::where('id',$id)->delete();

        $action = 'Product category deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Product category deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Category deleted successfully.','success');
        return redirect()->back();
    }

    public function getsubcats($id){
        $cats = ProductCategory::where('parent_id' , $id)->get();
        return response()->json([
            'status' => 'success',
            'cats' => $cats,
        ]);
    }


    public function productstocks($id){
        $products = ProductStock::where('product_id',$id)->orderBy('id','desc')->get();
        $product = Product::where('id',$id)->first();
        return view('backend.products.stocks.stockhome',compact('products','product'));
    }

    public function addstocks(Request $request,$id){
        if($request->isMethod('post')){
            $data = $request->all();

            $stock = new ProductStock;

            $stock->product_id = $id;
            $stock->created_by = Auth::guard('admin')->user()->id;
            $stock->purchase_price = $data['purchase_price'];
            $stock->selling_price = $data['selling_price'];
            $stock->stock = $data['stock'];
            $stock->date = $data['date'];
            $stock->save();
            $countstock = ProductStock::where('product_id',$id)->sum('stock');



            $stock = Product::where('id',$id)->first();
            Product::where('id',$id)->update([
                'purchase_price'    => $data['purchase_price'],
                'selling_price'     => $data['selling_price'],
                'stock'             => $data['stock'] + $stock->stock,
            ]);

            $action = 'Product stock created';
            $details = Auth::guard('admin')->user()->first_name . ' Product stock created at ' . now();
            $this->logAdminAction($action, $details);

            toast('This product stock added successfully.','success');
            return back();


        }    
    }


    public function productgellary($id){
        $images = ProductImage::where('product_id',$id)->orderBy('id','desc')->get();
        $product = Product::where('id',$id)->first();
        return view('backend.products.gellary.gellaryhome',compact('images','product'));
    }

    public function addgellary(Request $request,$id){

        $data = $request->all();

        $img = new ProductImage;
        $img->product_id  = $id;


            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(540, 640, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/products/gallery/' . $filename));
            $img->image = $filename;



        $img->save();
        
        $action = 'Product Gellary created';
        $details = Auth::guard('admin')->user()->first_name . ' Product Gellary created at ' . now();
        $this->logAdminAction($action, $details);
        toast('Image added successfully.','success');
        return back();

    }

    public function destroyproduct($id){
        Product::where('id',$id)->delete();
        ProductImage::where('product_id',$id)->delete();
        ProductStock::where('product_id',$id)->delete();
        $action = 'Product deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Product deleted at ' . now();
        $this->logAdminAction($action, $details);
        toast('Product deleted successfully.','success');
        return redirect()->back();
    }



    public function addSerial($stock_id){
        $stock = ProductStock::where('id', $stock_id)->first();
        $product = Product::where('id',$stock->product_id)->first();
        return view('backend.products.stocks.addSerial',compact('product','stock'));
        

    }

    public function saveSerial(Request $request, $id)
    {
        if ($request->isMethod('post')) {

            $request->validate([
                'serial_number' => 'required|array',
                'serial_number.*' => 'required|string|unique:product_serials,serial_number',
            ]);

            $stock = ProductStock::where('id', $id)->first();
            // dd($stock);
            if (!$stock) {
                return back()->withErrors(['error' => 'Stock not found for this product.']);
            }

            $product = Product::where('id', $stock->product_id)->first();
            if (!$product) {
                return back()->withErrors(['error' => 'Product not found.']);
            }

            foreach ($request->serial_number as $serial) {
                ProductSerial::create([
                    'serial_number' => $serial,
                    'product_id'    => $product->id,
                    'stock_id'      => $stock->id,
                    'purchased_at'  => $stock->date
                ]);
            }

            $admin = Auth::guard('admin')->user();
            if ($admin) {
                $action = 'Product Serial added';
                $details = "{$admin->first_name} added Product Serial at " . now();
                $this->logAdminAction($action, $details);
            }

            toast('Serial added successfully.', 'success');
            return back();
        }
    }

    

    public function viewSerial($stock_id)
    {
        $stock = ProductStock::where('id', $stock_id)->first();

        $product = Product::where('id', $stock->product_id)->first();
        $serials = ProductSerial::where('stock_id', $stock->id)->get();

        return view('backend.products.stocks.viewSerial', compact('serials', 'product','stock'));
    }

    public function updateSerial(Request $request, $id){
       

        ProductSerial::where('id', $id)->update([
            'serial_number'     => $request->serial_number,
            'status'            => $request->status,
            'note'              => $request->note,
        ]);

        $admin = Auth::guard('admin')->user();
        if ($admin) {
            $action = 'Product Serial updated';
            $details = "{$admin->first_name} updated Product Serial at " . now();
            $this->logAdminAction($action, $details);
        }

        toast('Serial updated successfully.', 'success');
        return back();
    }



























































}
