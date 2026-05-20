@extends('layouts.admin.master',['title' => 'Dashboard'])
@section('content')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1> 
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dahboard</a></li>
              <li class="breadcrumb-item active">Home</li> 

              
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
        
        <div class="row">
        <div class="col-lg-3 col-6">
        
        <div class="small-box bg-info">
        <div class="inner">
        <h3>{{ $package_count }}</h3>
        <p>Total Packages</p>
        </div>
        <div class="icon">
        <i class="ion ion-bag"></i>
        </div>
        <a href="{{ url('/admin/package/home-internet') }}" class="small-box-footer">View Packages <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        
        <div class="col-lg-3 col-6">
        
        <div class="small-box bg-success">
        <div class="inner">
        <h3>{{ App\Models\Branch::count() }}</h3>
        <p>Active Branches</p>
        </div>
        <div class="icon">
        <i class="ion ion-stats-bars"></i>
        </div>
        <a href="{{ url('admin/branches') }}" class="small-box-footer">View Branches <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        

        
        <div class="col-lg-3 col-6">
        
        <div class="small-box bg-danger">
        <div class="inner">
        <h3>{{ App\Models\Faq::count() }}</h3>
        <p>Total FAQ</p>
        </div>
        <div class="icon">
        <i class="ion ion-pie-graph"></i>
        </div>
        <a href="{{ url('admin/faq') }}" class="small-box-footer">View FAQ <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>

        <div class="col-lg-3 col-6">
        
          <div class="small-box bg-warning">
          <div class="inner">
          <h3>{{ App\Models\Admin::count() }}</h3>
          <p>Admin Users</p>
          </div>
          <div class="icon">
          <i class="ion ion-person-add"></i>
          </div>
          <a href="{{ url('admin/admin-users') }}" class="small-box-footer">View Admin Users <i class="fas fa-arrow-circle-right"></i></a>
          </div>
          </div>
        
        </div>

        
        </div>
        </section>


        <div class="content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-12">
    
                <div class="card">
                  <div class="card-header border-0">
                    <h3 class="card-title">Connection Requests ({{ App\Models\ConnectionRequest::where('view' , 0)->count() }}) </h3>
                    <div class="card-tools">
                      <a href="#" class="btn btn-tool btn-sm">
                        <i class="fas fa-bars"></i>
                      </a>
                    </div>
                  </div>
                  @if (!empty($pack_requests))
                  <div class="card-body table-responsive p-0">

                    <table class="table table-striped table-valign-middle">
                      <thead>
                      <tr>
                        <th>Customer Details</th>
                        <th>Location</th>
                        <th>Packages</th>
                        
                      </tr>
                      </thead>
                      <tbody>

                      @foreach ($pack_requests as $request)
                      <tr>

                        <td>
                          <b>Name:</b> {{ $request->name }} <br>
                        </td>
                        <td>
                           {{ $request->district }} ,
                          {{ $request->thana }} ,
                           {{ $request->address }} 
                        </td>
                        <td>
                        @php
                          $package = App\Models\Package::where('id',$request->package_id)->first();
                        @endphp

                        <b>Package : </b> {{ $package->name }} ,
                        <b>Speed : </b> {{ $package->speed }}MBPS ,
                        <b>Price : </b> {{ $request->package_price }} Taka

                        </td>
                        @if (Auth::guard('admin')->user()->hasPermissionTo('view-homepack-messages')) 
                        <td>
                          <a href="{{ route('admin.packagereq.details',$request->id) }}" class="text-muted">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                        @endif
                      </tr>
                      @endforeach 

  
 
                      </tbody>
                    </table>

                  </div>
                  @else
                    <h4 >Package Request is empty</h4>
                  @endif
                </div>
                <!-- /.card -->
              </div>              
              <div class="col-lg-6">
    
                <div class="card">
                  <div class="card-header border-0">
                    <h3 class="card-title">Latest Products</h3>
                    <div class="card-tools">
                      <a href="#" class="btn btn-tool btn-sm">
                        <i class="fas fa-bars"></i>
                      </a>
                    </div>
                  </div>
                  <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                      <thead>
                      <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>View</th>
                      </tr>
                      </thead>
                      <tbody>
                      @foreach ($products as $product)
                      <tr>
                        <td>
                          <img src="{{ asset('assets/images/products/'.$product->feature_image) }}" alt="Product 1" class="img-circle img-size-32 mr-2">
                          {{ $product->title }}
                        </td>
                        <td>{{$product->selling_price }}</td>
                        <td>
                          {{ $product->stock }} 
                        </td>
                        <td>
                          <a href="{{ route('gadget.details',$product->slug) }}" target="_blank" class="text-muted">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      @endforeach  

                      </tbody>
                    </table>
                  </div>
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col-md-6 -->
              <div class="col-lg-6">

    
                <div class="card">
                  <div class="card-header border-0">
                    <h3 class="card-title">Orders</h3>
                    <div class="card-tools">

                      <a href="#" class="btn btn-tool btn-sm">
                        <i class="fas fa-bars"></i>
                      </a>
                    </div>
                  </div>
                  <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                      <thead>
                      <tr>
                        <th>Invoice ID</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                        <th>View</th>
                      </tr>
                      </thead>
                      <tbody>
                      @foreach ($orders as $order)
                      <tr>
                        <td>
                         
                          {{ $order->invoice_id }}
                        </td>
                        <td>{{ $order->total_qty }}</td>
                        <td>{{ $order->total_cost }}</td>
                        <td>
                          <a href="{{ route('orders.orderDetails',$order->invoice_id) }}" target="_blank" class="text-muted">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      @endforeach  

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <!-- /.col-md-6 -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.container-fluid -->
        </div>

    <!-- /.content -->
  </div>
@endsection  