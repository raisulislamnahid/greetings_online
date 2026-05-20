@extends('layouts.web.master')
@section('title','Invoice')
@section('metatag')
@endsection
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Order</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>My Order Details</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<section class="invoice-section mb-4 mt-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="invoice-wrapper boxshado-single">
                    <div class="text-center mb-4">
                        <img src="{{ asset('assets/images/logo/566323%20(1).png') }}" alt="Company Logo" height="80">
                        <h2>Dhaka Fiber Net Ltd.</h2>
                        <p>89/2, West Panthapath, Haque Chamber,Suit # 10-B & C, Dhaka-1215 </p>
                        <p>Email: support@dfnbd.net | Phone: 09611688988</p>
                    </div>
                    <h2 class="text-center">Invoice</h2>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h4>Billing Information</h4>
                            <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                            <p><strong>Phone:</strong> {{ Auth::user()->phone }}</p>
                            <p><strong>Address:</strong> {{ Auth::user()->address }}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h4>Invoice Details</h4>
                            <p><strong>Invoice No:</strong> INV-{{ rand(1000,9999) }}</p>
                            <p><strong>Date:</strong> {{ date('d M, Y') }}</p>
                        </div>
                    </div>
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartItems as $item)
                                @php
                                    $product = App\Models\Product::where('id' , $item->product_id)->first();
                                @endphp
                                <tr>
                                    <td><img src="{{ asset('assets/images/products/'.$product->feature_image) }}" height="50" width="50"></td>
                                    <td>{{ $product->title }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>৳{{ $item->product_price }}</td>
                                    <td>৳{{ $item->qty * $item->product_price }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-6"></div>
                        <div class="col-md-6 text-end">
                            <h4>Summary</h4>
                            <p><strong>Subtotal:</strong> ৳{{ $order->total_cost - 60 }}</p>
                            <p><strong>Discount:</strong> ৳0</p>
                            <p><strong>Delivery Fee:</strong> ৳60</p>
                            <p><strong>Total:</strong> ৳{{ $order->total_cost }}</p>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        

                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Go to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function printInvoice() {
        var content = document.querySelector('.invoice-wrapper').innerHTML;
        var myWindow = window.open('', '', 'width=1800,height=800');
        myWindow.document.write('<html><head><title>Invoice</title></head><body>');
        myWindow.document.write(content);
        myWindow.document.write('</body></html>');
        myWindow.document.close();
        myWindow.print();
    }
</script>
@endsection
