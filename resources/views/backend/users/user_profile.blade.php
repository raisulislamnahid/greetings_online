@extends('layouts.admin.master',['title' => 'All Users'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')
<div class="content-wrapper" style="min-height: 2646.44px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Profile: {{ $user->name }}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Users</a></li>
              <li class="breadcrumb-item active">{{ $user->name }}</li>
              <li class="breadcrumb-item active"><a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle" src="{{ asset('assets/images/user.png') }} " alt="User profile picture">
                </div>

                <h3 class="profile-username text-center">
                    @if(!empty($user->name))
                    {{ $user->name }}
                    @else
                    N/A
                    @endif
                    
                </h3>


                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>Phone</b> <a class="float-right">{{ $user->phone }}</a>
                  </li>
                  <li class="list-group-item">
                    <b>Email</b> 
                    @if(!empty($user->email))
                    <a class="float-right">{{ $user->email }}</a>
                    @else
                    N/A
                    @endif
                    
                </li>
                <li class="list-group-item">
                  <b>District</b> 
                  @if(!empty($user->district))
                  <a class="float-right">{{ Devfaysal\BangladeshGeocode\Models\District::where('id' , $user->district)->first()->name }}</a>
                  @else
                  N/A
                  @endif
                </li>
                <li class="list-group-item">
                <b>Thana</b> 
                @if(!empty($user->upazila))
                <a class="float-right">{{ Devfaysal\BangladeshGeocode\Models\Upazila::where('id' , $user->upazila)->first()->name }}</a>
                @else
                N/A
                @endif
                </li>
                <li class="list-group-item">
                <b>Address</b> 
                @if(!empty($user->address))
                <a class="float-right">{{ $user->address }}</a>
                @else
                N/A
                @endif
                </li>
                
                </ul>


              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Orders</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                    <div class="invoice p-3 mb-3">
                      <!-- title row -->
                      <div class="row">
                        <div class="col-12">
                          <h4>
                            <i class="fas fa-shopping-cart"></i> Order Details
                          </h4>
                        </div>
                        <!-- /.col -->
                      </div>
        
        
                      <!-- Table row -->
                      <div class="row">
                        <div class="col-12 table-responsive">
                          <table class="table table-striped">
                            <thead>
                            <tr>
                              <th>Sl</th>
                              <th>Invoice</th>
                              <th>Order Date</th>
                              <th>Qty</th>
                              <th>Total</th>
                              <th>Payment Status</th>
                              <th>Delivery Status</th>
                            </tr>
                            </thead>
                            <tbody>
                              @php
                                $i = 1;
                              @endphp
                              @if (!empty($orders))
                              @foreach ($orders as $order)
                              <tr>
                                <td>{{ $i++ }}</td>
                                <td>
                                  <a href="{{ url('admin/orders/details/'.$order->invoice_id) }}">{{ $order->invoice_id }}</a>
                                  
                                </td>
                                <td>{{ $order->created_at }}</td>
                                <td>{{ $order->total_qty }}</td>
                                <td>{{ $order->total_cost }}</td> 
                                <td>
                                  @if ($order->payment_method == 1)
                                      Cash On Delivery
                                  @endif
          
                                </td>
                                <td>
                                  @if ($order->status == 1)
                                    <span class="badge badge-success">Active</span>
                                  @elseif ($order->status == 0)  
                                    <span class="badge badge-danger">Deactive</span>
                                  @else
                                    <span class="badge badge-secondary">Panding</span>
                                  @endif
            
                                </td>
                                </tr>
                              @endforeach
                              @else
                                <tr>
                                <td colspan="7"><h4 >Order Not found!</h4></td>  
                                </tr> 
                              @endif
                              
                                
                              
        
        
                            </tbody>
                          </table>
                        </div>
                        <!-- /.col -->
                      </div>
                      <!-- /.row -->
        

        
        
                    </div>
                  </div>

                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div> 
@endsection

    @section('scripts')
    <!-- DataTables  & Plugins -->
    
    <script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    
    <script>
        $(function () {
          $("#example1").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": [ "print", "colvis"]
          }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
          $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
          });
        });
      </script>
    @endsection    