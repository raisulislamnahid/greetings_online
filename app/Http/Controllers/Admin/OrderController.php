<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderDetail;
use App\Models\ProductSerial;
use App\Models\Product;
use App\Models\User;
use App\Models\SiteSetting;
use Auth;
use App\Traits\AdminActionLogger;

class OrderController extends Controller
{
    use AdminActionLogger;

    public function __construct()
    {

        $this->middleware('permission:order-view,admin', ['only' => ['all_orders']]);
        $this->middleware('permission:order-status,admin', ['only' => ['orderStatus']]);
        $this->middleware('permission:order-print,admin', ['only' => ['orderInvoice']]);
        $this->middleware('permission:order-details,admin', ['only' => ['orderDetails']]);
    }
    

    public function all_orders(Request $request){
        $orders = Order::orderBy('id','desc');

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        if(!empty($request->status)){
            $orders = Order::orderBy('id','desc')->where('status',$request->status ?? null);
        }
        if(!empty($startDate && $startDate)){
            $orders = Order::orderBy('id','desc')->whereBetween('created_at', [
                $request->start_date,
                $request->end_date,
            ]);
        }
        
        $data['orders'] = $orders->get();

        return view('backend.orders.all_orders',$data);
    }
    public function pendding_orders(){
        $orders = Order::orderBy('id','desc')->get();
        return view('backend.orders.all_orders',compact('orders'));
    }
    

    public function orderDetails($invoice){
        $order = Order::where('invoice_id',$invoice)->first();
        $user = User::where('id', $order->customer_id)->first();
        $status = OrderStatus::where('order_id' , $order->id)->get();
        return view('backend.orders.orderDetails',compact('order','user','status'));
    }

    public function orderStatus(Request $request , $id){
        if ($request->isMethod('post')) {
            $request->validate([
                'status' => 'required',
                'comment' => 'required'
            ], [
                'status.required' => 'The status field is required.',
                'comment.required' => 'Please provide a comment.'
            ]);
            
            $data = $request->all();

            $status = new OrderStatus;

            $status->admin_id = Auth::guard('admin')->user()->id;
            $status->order_id = $id;
            $status->status = $data['status'];
            $status->comment = $data['comment'];
            $status->status_time = now();
            // Order::where('id' , $id)->update([
            //     'status'    => $data['status']
            // ]);
            
            $order = Order::findOrFail($id);
            $orderDetails = OrderDetail::where('order_id' ,$order->id)->get(); 
            foreach ($orderDetails as $orderDetail) {
                $product = Product::where('id' , $orderDetail->product_id)->first();
                if($data['status'] == 'Canceled' || $data['status'] == 'Returned'){ 
                    $product->increment('stock', $orderDetail->qty);
                }
            }

            // if ($data['status'] == 'Canceled') {
            //     $order->restoreStock();
            //     $order->update(['status' => 'Canceled']);
            // }else{
            //     $order->update(['status' => $data['status']]);
            // }

            // if($data['status'] == 'Canceled' || $data['status'] == 'Returned'){ {
            //     $orderDetails->product->increment('stock', $orderDetails->qty);
            // }
    
            $status->save();

            $action = 'Order Status';
            $details = Auth::guard('admin')->user()->first_name . ' Order Status at ' . now();
            $this->logAdminAction($action, $details);

            toast('Order status changed successfully!','success');
            return back();
        };
    }


    public function orderInvoice($id){
        $order = Order::where('invoice_id',$id)->first();
        $user = User::where('id', $order->customer_id)->first();
        $siteinfo = SiteSetting::where('id' , 1)->first();
        return view('backend.orders.invoice',compact('order','siteinfo','user'));
    }


    public function assignProduct(Request $request,$order_id,$product_id){
        $request->validate([
            'product_serial' => 'required|array',
            'product_serial.*' => 'string', 
        ]);
        $assign = OrderDetail::where('product_id',$product_id)->where('order_id',$order_id)->first();
        $assign->product_serial = implode(',', $request->product_serial);
        $assign->save();
        ProductSerial::whereIn('serial_number', $request->product_serial)->update(['status' => 6]);
        $action = 'Order Status';
        $details = Auth::guard('admin')->user()->first_name . ' Order Status at ' . now();
        $this->logAdminAction($action, $details);
        toast('Product assigned successfully!','success');
        return back();

    }























































































}
