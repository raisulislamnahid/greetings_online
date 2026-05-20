@extends('layouts.web.master')
@section('title' , 'Customer Dashboard')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Payment History</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-12 col-lg-9">
                    <h3>Order Details</h3>
                    <hr>
                    <div class="blog-posts">
                        
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                      <th scope="col">#</th>
                                      <th scope="col">Image</th>
                                      <th scope="col">Product Name</th>
                                      <th scope="col">Quantity</th>
                                      <th scope="col">Price</th>
                                      <th scope="col">Total</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach ($orderDetails as $order)
                                    <tr>
                                        <th scope="row">{{ $i++ }}</th>
                                        @php
                                            $product = App\Models\Product::where('id' ,$order->product_id )->first();
                                        @endphp
                                        <td>
                                            <img src="{{ asset('assets/images/products/'.$product->feature_image) }}" height="80px" width="80px" alt="{{ $product->title }}">
                                        </td>
                                        <td>{{ $product->title }}</td>
                                        <td>{{ $order->qty }}</td>
                                        <td>৳{{ $order->product_price }}</td>
                                        <td>৳{{ $order->qty_total_amount }}</td>
                                      </tr>
                                    @endforeach

 
                                  </tbody>
                            </table>
                          </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection