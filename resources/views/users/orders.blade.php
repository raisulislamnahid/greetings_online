@extends('layouts.web.master')
@section('title' , 'Customer Orders')
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Orders</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                @if($orders && $orders->count() > 0)
                <div class="col-12 col-lg-9">
                    <h3>Your Order</h3>
                    <hr>
                    <div class="blog-posts">
                        
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                      <th scope="col">#</th>
                                      <th scope="col">Invoice</th>
                                      <th scope="col">Date</th>
                                      <th scope="col">Quantity</th>
                                      <th scope="col">Total</th>
                                      <th scope="col">Status</th>               
                                      <th scope="col">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach ($orders as $order)
                                    <tr>
                                        <th scope="row">{{ $i++ }}</th>
                                        <td>{{ $order->invoice_id }}</td>
                                        <td>{{ $order->created_at }}</td>
                                        <td>{{ $order->total_qty }}</td>
                                        <td>{{ $order->total_cost }}</td>
                                        <td>
                                            @if ($order->status == 'Processing')
                                                Processing
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('user.orderDetails',$order->invoice_id) }}" class=""><i class="fas fa-eye"></i></a> |
                                            <a href="{{ route('user.orderInvoice',$order->invoice_id) }}" class=""><i class="fas fa-file"></i></a> 
                                        </td>
                                      </tr>
                                    @endforeach

 
                                  </tbody>
                            </table>
                          </div>

                    </div>
                </div>
                @else 
                    <div class="col-12 col-lg-9 d-flex flex-column align-items-center text-center ">
                        <h3 class="mb-4 text-muted">Your Order is empty!</h3>
                        <img src="{{ asset('assets/896665.png') }}" alt="Empty Cart" class="img-fluid mb-4" style="max-width: 300px;">
                        <a href="{{ url('/shop') }}" class="btn btn-primary">Shop Now</a>
                    </div>


                @endif
            </div>
        </div>
    </div>
</section>

@endsection