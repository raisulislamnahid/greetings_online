<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use Gloudemans\Shoppingcart\Contracts\Buyable;
use Gloudemans\Shoppingcart\Facades\Cart;
use Session;
Use Alert;
use Auth;

class ProductController extends Controller
{

    public function products(){

        $products = Product::orderBy('id','desc')->where('status' , 1)->paginate(8);
        $cats = ProductCategory::where('parent_id' ,'=' , null)->get();

        $routers = Product::orderBy('id','desc')->where('category_id',1)->paginate(4);
        $onus = Product::orderBy('id','desc')->where('category_id',2)->paginate(4);
        $networkswitchs = Product::orderBy('id','desc')->where('category_id',3)->paginate(4);

        return view('fontend.products.products',compact('cats','products','routers','onus','networkswitchs'));
    }

    public function productDetails($slug){

        $details = Product::with('get_images')->where('slug',$slug)->first();
        $details->update([
            'views'  => $details->views + 1
        ]);
        $related_products = Product::latest()->take(3)->get();
        return view('fontend.products.product_details',compact('details','related_products'));
    }

    public function catproducts($slug){
        $cats           = ProductCategory::where('slug' ,'=' , $slug)->first();
        $sub_cats       = ProductCategory::where('parent_id',$cats->id)->get();
        $cat_products   = Product::where('category_id',$cats->id)->where('status' , 1)->paginate(4);
        $categories     = ProductCategory::where('parent_id' ,'=' , null)->paginate(11);

        return view('fontend.products.catproducts.catproducts',compact('cats','cat_products','sub_cats','categories'));
    }

    public function subcatproducts($catslug =null , $slug){
        $cats       = ProductCategory::where('slug', $slug)->first();
        $maincat    = ProductCategory::where('slug', $catslug)->first();
        

        $sub_cats   = ProductCategory::where('parent_id',$cats->id)->get();

        $cat_products = Product::where(['subcategory_id' => $cats->id])->where('category_id',$maincat->id)->get();



        return view('fontend.products.catproducts.subproducts',compact('cats','cat_products','sub_cats'));
    }

public function addToCart(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product Not Found'
        ]);
    }

    // Get quantity (default 1)
    $quantity = $request->quantity ? (int)$request->quantity : 1;

    if ($quantity < 1) {
        $quantity = 1;
    }

    // Stock check
    if ($product->stock <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Out of stock!'
        ]);
    }

    if ($quantity > $product->stock) {
        return response()->json([
            'success' => false,
            'message' => 'Only '.$product->stock.' items available!'
        ]);
    }

    // Check if product already in cart
    $cartItem = Cart::content()->where('id', $id)->first();

    if ($cartItem) {

        $newQty = $cartItem->qty + $quantity;

        if ($newQty > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Stock limit exceeded!'
            ]);
        }

        Cart::update($cartItem->rowId, $newQty);

    } else {

        Cart::add([
            'id' => $product->id,
            'name' => $product->title,
            'qty' => $quantity,
            'price' => $product->discount > 0 
                        ? $product->discount 
                        : $product->selling_price,
            'options' => [
                'image' => $product->feature_image
            ]
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart!',
        'cartCount' => Cart::count(),                 // Total quantity
        'cartSingleCount' => Cart::content()->count() // Total products
    ]);
}

    public function addSingleCart(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product Not Found'
        ]);
    }

    // Get quantity from request (default 1)
    $quantity = $request->quantity ? (int)$request->quantity : 1;

    if ($quantity < 1) {
        $quantity = 1;
    }

    // Stock check
    if ($product->stock <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Out of stock!'
        ]);
    }

    if ($quantity > $product->stock) {
        return response()->json([
            'success' => false,
            'message' => 'Only '.$product->stock.' items available!'
        ]);
    }

    // Check if already in cart
    $cartItem = Cart::content()->where('id', $id)->first();

    if ($cartItem) {

        $newQty = $cartItem->qty + $quantity;

        if ($newQty > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Stock limit exceeded!'
            ]);
        }

        Cart::update($cartItem->rowId, $newQty);

    } else {

        Cart::add([
            'id' => $product->id,
            'name' => $product->title,
            'qty' => $quantity, // ✅ Using selected quantity
            'price' => $product->discount > 0 
                        ? $product->discount 
                        : $product->selling_price,
            'options' => [
                'image' => $product->feature_image
            ]
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart!',
        'cartCount' => Cart::count(),
        'cartSingleCount' => Cart::content()->count(),
    ]);
}

    // public function getCartCount()
    // {
    //     try {
    //         $userId = auth()->id(); 
    //         if (!$userId) {
    //             $cartCount = Cart::count();
    //             return response()->json(['cartCount' => $cartCount]);
    //         }
            
    //         $count = Cart::where('user_id', $userId)->count();
    //         return response()->json(['cartCount' => $count]);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Failed to fetch cart count'], 500);
    //     }
        
        
    // }
    public function getCartCount()
    {
        try {
            if (auth()->check()) {
                $count = Cart::count();
            } else {
                // For guests, use session-based cart
                $cart = session()->get('cart', []);
                $count = count($cart);
            }

            return response()->json(['cartCount' => $count]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch cart count'], 500);
        }
    }

    public function shopcartUpdate(Request $request){
        $rowId = $request->rowId;
        $qty = $request->qty;
        if(!empty($rowId)){
            Cart::update($rowId,$qty);
            toast('Product has updated successfully ','success');
            $output = array(
                'status' => 'success',
                'message' => 'Product Out of stock'
            );
            return response()->json($output);
        }else{
            return redirect()->route('home.index');
        }

    }

    public function shopcartDelete(Request $request){
        $rowId = $request->rowId;
        if(!empty($rowId)){
            Cart::remove($rowId);
            $sub_total = (float) str_replace(',', '', Cart::subtotal());
            $total_item = Cart::content()->count();

            toast('Product removed','warning');
            
            $output = array(
                'status' => 'success',
                'message' => 'Product Out of stock'
            );
            return response()->json($output);
        }else{
            return redirect('/');
        }

        // $contents = Cart::content();

        // return view('frontend.cart.cart_item', compact('contents', 'sub_total'));

    }

    public function shopcart(){

        $cartCount = Cart::content();
        $data['cartCount'] = $cartCount;

        return view('fontend.carts.cart',$data);
    }
    public function checkout(){
        $cartCount = Cart::content();
        $data['cartCount'] = $cartCount;

        $contents = Cart::content();
        $sub_total = (float) str_replace(',', '', Cart::subtotal());
        $total_item = Cart::content()->count();

        $discount = Session::get('discount');
        $coupon_percentage = Session::get('coupon_percentage');
        $districts  = District::orderBy('name')->get();
        $upazilas  = Upazila::orderBy('name')->get();
        if ($discount) {
            $convert_total = ($sub_total) - $discount;
            $total = (float) str_replace(',', '', $convert_total);
        } else {
            $convert_total = $sub_total;
            $total = (float) str_replace(',', '', $convert_total);
        }


        $phone = Session::get('phone');
        $user = null;
        if(!empty($phone)){
            $user = User::where('phone', $phone)->first() ?? null;
        }
        

        if (count($contents) > 0) {
            return view('fontend.checkout.checkout', $data,  compact('contents','districts', 'upazilas', 'sub_total', 'total_item','discount', 'coupon_percentage', 'total','user' ));
        } else {
            return redirect()->back();
        }
    }
    // public function confirmOrder(Request $request)
    // {
    //     // dd($request->all());
    //     $validatedData = $request->validate(
    //         [
    //             'name' => 'required',
    //             'phone' => 'required',
    //             'district' => 'required',
    //             'upazila' => 'required',
    //             'address' => 'required',
    //             'delivery_charge' => 'required',
    //             'payment_method' => 'required',
    //         ],
    //         [
    //             'name.required' => 'Name is required',
    //             'phone.required' => 'Phone number is required',
    //             'district.required' => 'district number is required',
    //             'upazila.required' => 'upazila number is required',
    //             'address.required' => 'address number is required',
    //             'delivery_charge.required' => 'delivery_charge number is required',
    //             'payment_method.required' => 'payment_method  is required'

    //         ]
    //     );



    //     $contents = Cart::content();

    //     $total_price = 0;

    //     foreach ($contents as $content) {
    //         $total_price += $content->price * $content->qty;
    //     }
    //     if (count($contents) > 0) {

    //         $payment_method = $request->payment_method;

            

    //         $user_id = Session::get('user_id');
    //         $coupone_code = Session::get('coupone_code');
    //         $discount = Session::get('discount');
    //         $coupon_percentage = Session::get('coupon_percentage');

    //         $invoice_id =  rand(10000, 100000);
    //         $total_qty = Cart::count();
    //         $sub_total = Cart::subtotal();
    //         $total_cost = (float) str_replace(',', '', $sub_total);

    //         $user = User::where('phone', $request->phone)->first();

    //         if (!$user) {
    //             $user = new User();
    //             $user->name = $request->name;
    //             $user->email = $request->email;
    //             $user->phone = $request->phone;
    //             $user->address = $request->address;
    //             $user->district = $request->district;
    //             $user->upazila = $request->upazila;
    //             $user->password = Hash::make('12345678');
    //             $user->save();
       
    //             if(Auth::loginUsingId($user->id)){
    //                 Session::put('user_id', $user->id);
    //             }

                
    //         } else {
                
    //             Auth::login($user); 
    //             Session::put('user_id', $user->id);

    //             $user->update([
    //                 'name' => $request->name,
    //                 'email' => $request->email,
    //                 'address' => $request->address,
    //                 'district' => $request->district,
    //                 'upazila' => $request->upazila,
    //             ]);

    //         }
    //         $transaction_id = null;
    //         if ($payment_method === 'bkash') {

    //             $uid = rand(111111, 999999);
    //             $client_id = $user->id;

    //             // 1️⃣ Get Bearer Token
    //             $tokenCurl = curl_init();
    //             curl_setopt_array($tokenCurl, [
    //                 CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
    //                 CURLOPT_RETURNTRANSFER => true,
    //                 CURLOPT_POST => true,
    //                 CURLOPT_HTTPHEADER => [
    //                     'username: DHAKAFIBERNET',
    //                     'password: D@1ha9KfB5eRm3',
    //                 ],
    //                 CURLOPT_POSTFIELDS => [
    //                     'app_key'    => '2je9aum2gscng80lpur07me6v2',
    //                     'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
    //                     'com_id'     => '1',
    //                     'uid'        => $uid,
    //                 ],
    //             ]);

    //             $tokenResponse = curl_exec($tokenCurl);

    //             if (curl_errno($tokenCurl)) {
    //                 return back()->with('error', 'Failed to connect to token API.');
    //             }

    //             curl_close($tokenCurl);

    //             $tokenData = json_decode($tokenResponse, true);
    //             $bearerToken = $tokenData['data']['token'] ?? null;

    //             if (!$bearerToken) {
    //                 return back()->with('error', 'Invalid Bearer Token response.');
    //             }

    //             // 2️⃣ Call bKash Payment API
    //             $paymentCurl = curl_init();
    //             curl_setopt_array($paymentCurl, [
    //                 CURLOPT_URL => 'https://erp.dfnbd.net/API/bkash_pay',
    //                 CURLOPT_RETURNTRANSFER => true,
    //                 CURLOPT_POST => true,
    //                 CURLOPT_HTTPHEADER => [
    //                     'Authorization: Bearer ' . $bearerToken,
    //                 ],
    //                 CURLOPT_POSTFIELDS => [
    //                     'uid'       => $uid,
    //                     'flag'      => 3,
    //                     'client_id' => $client_id,
    //                 ],
    //             ]);

    //             $paymentResponse = curl_exec($paymentCurl);

    //             if (curl_errno($paymentCurl)) {
    //                 return back()->with('error', 'Failed to process bKash payment.');
    //             }

    //             curl_close($paymentCurl);

    //             $paymentData = json_decode($paymentResponse, true);

                

    //             $transaction_id = $paymentData['data']['transaction_id'] ?? null;
    //         }


    //         $order = new Order();
    //         $order->customer_id = $user->id ?? $user_id;
    //         $order->invoice_id = $invoice_id;
    //         $order->billing_address_id = 0;
    //         $order->total_qty = $total_qty;

    //         $order->discount = $discount ?? 0;
    //         $order->coupone_code = $coupone_code ?? '';



    //         $order->total_cost = ($total_cost - $discount) + $request->delivery_charge ;
    //         $order->delivery_charge = $request->delivery_charge;
    //         $order->payment_method = $request->payment_method;
    //         // $order->note = $request->note ;
    //         $order->transaction_id = $request->transaction_id ?? '';

    //         $order->status = 'Processing';

    //         $order->save();

    //         $order_id = $order->id;
    //         foreach ($contents as $content) {
                
    //              $product = ProductCategory::where('id', $content->id)->first();
    //              $productcategry = $productxcat->category_id ?? '';
                 
                
    //             $orderDetails = new OrderDetail();
    //             $orderDetails->order_id = $order_id;
    //             $orderDetails->product_id = $content->id;
    //             $orderDetails->product_price = $content->price;
    //             $orderDetails->qty_total_amount = $content->price * $content->qty;
    //             $orderDetails->qty = $content->qty;
    //             // $orderDetails->category_id = $productcategry;
                
    //             $producty = Product::where('id', $content->id)->first();
    //             $product_stock =  $producty->stock;

    //             $producty->decrement('stock', $content->qty);

                
    //             $orderDetails->save();
    //         }


    //         Cart::destroy();

    //         Session::put('user_id', $user->id);


    //         Session::forget('coupone_code');
    //         Session::forget('discount');
    //         Session::forget('coupon_percentage');




    //         session()->flash('notif', "Your order submit successfully !!");


    //         return redirect()->route('user.orderInvoice', $order->invoice_id);

    //     } else {
    //         return redirect('/');
    //     }
    // }

    public function confirmOrder(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required',
        'phone' => 'required',
        'district' => 'required',
        'upazila' => 'required',
        'address' => 'required',
        'delivery_charge' => 'required',
        'payment_method' => 'required',
    ]);

    $payment_method = strtolower($request->payment_method);

    // Create or update user
    $user = User::updateOrCreate(
        ['phone' => $request->phone],
        [
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'district' => $request->district,
            'upazila' => $request->upazila,
            'password' => Hash::make('12345678'),
        ]
    );
    Auth::login($user);
    Session::put('user_id', $user->id);

    // Store order info in session
    Session::put('checkout_data', $request->all());
    Session::put('total_qty', Cart::count());
    Session::put('total_cost', (float) str_replace(',', '', Cart::subtotal()));
    Session::put('invoice_id', rand(10000, 100000));

    // If bKash, redirect to payment page
    if ($payment_method === 'bkash') {
        return redirect()->route('bkash.paymentPage');
    }

    // Otherwise, process order immediately (COD/Nagad)
    return redirect()->route('shop.finalizeOrder');
}

public function bkashPage()
{
    return view('fontend.checkout.bkash_payment');
}

    public function finalizeBkashPayment(Request $request)
{
    $uid = $request->uid;
    $client_id = $request->client_id;

    // 1️⃣ Get Bearer Token
    $tokenCurl = curl_init();
    curl_setopt_array($tokenCurl, [
        CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'username: ' . env('DFN_USERNAME'),
            'password: ' . env('DFN_PASSWORD'),
        ],
        CURLOPT_POSTFIELDS => [
            'app_key' => env('DFN_APP_KEY'),
            'app_secret' => env('DFN_APP_SECRET'),
            'com_id' => '1',
            'uid' => $uid,
        ],
    ]);
    $tokenResponse = curl_exec($tokenCurl);
    curl_close($tokenCurl);

    $tokenData = json_decode($tokenResponse, true);
    $bearerToken = $tokenData['data']['token'] ?? null;
    if (!$bearerToken) return back()->with('error','Invalid Bearer Token');

    // 2️⃣ Call bKash Payment API
    $paymentCurl = curl_init();
    curl_setopt_array($paymentCurl, [
        CURLOPT_URL => 'https://erp.dfnbd.net/API/bkash_pay',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $bearerToken],
        CURLOPT_POSTFIELDS => [
            'uid' => $uid,
            'flag' => 3,
            'client_id' => $client_id,
        ],
    ]);
    $paymentResponse = curl_exec($paymentCurl);
    curl_close($paymentCurl);

    $paymentData = json_decode($paymentResponse, true);
    if (!isset($paymentData['status']) || $paymentData['status'] != 'success') {
        return back()->with('error','bKash Payment Failed');
    }

    $transaction_id = $paymentData['data']['transaction_id'] ?? null;

    // 3️⃣ Create Order from session data
    $checkout = Session::get('checkout_data');
    $order = new Order();
    $order->customer_id = $client_id;
    $order->invoice_id = Session::get('invoice_id');
    $order->total_qty = Session::get('total_qty');
    $order->total_cost = Session::get('total_cost') + $checkout['delivery_charge'];
    $order->delivery_charge = $checkout['delivery_charge'];
    $order->payment_method = 'bkash';
    $order->transaction_id = $transaction_id;
    $order->status = 'Processing';
    $order->save();

    // Save order details
    foreach (Cart::content() as $content) {
        $orderDetails = new OrderDetail();
        $orderDetails->order_id = $order->id;
        $orderDetails->product_id = $content->id;
        $orderDetails->product_price = $content->price;
        $orderDetails->qty = $content->qty;
        $orderDetails->qty_total_amount = $content->qty * $content->price;
        $orderDetails->save();

        $product = Product::find($content->id);
        if ($product) $product->decrement('stock', $content->qty);
    }

    Cart::destroy();
    Session::forget(['checkout_data','total_qty','total_cost','invoice_id']);

    session()->flash('notif','Your order was successfully submitted!');
    return redirect()->route('user.orderInvoice', $order->invoice_id);
}

    public function order_tracking(){

        return view('fontend.order.tracking');
    }

    public function order_tracking_info(Request $request){
        $search = $request->input('order_id');
        $result = Order::with('status')->where('invoice_id', $search)->first();

        return view('fontend.order.trakingDetails', ['result' => $result]);
    }



    public function productsearch(Request $request){
        $cats = ProductCategory::where('parent_id' ,'=' , null)->get();
        $query = $request->get('search');
        $products = Product::where('title', 'like', "%{$query}%")
                          ->orWhere('description', 'like', "%{$query}%")
                          ->paginate(8);
        return view('fontend.products.searchproducts' , compact('products','cats'));
    }
























}
