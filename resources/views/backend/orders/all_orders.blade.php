@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Orders'])
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Orders</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('orders.home') }}">Orders</a></li>
              <li class="breadcrumb-item active">All Orders</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <form  action="{{ route('orders.home') }}" method="get">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                          <label for="statusFilter">Status</label>
                          <select class="form-control form-control-sm" name="status" id="statusFilter">
                              <option value="" selected disabled>Select Status</option>
                              <option value="1" {{ (Request::get('status') == 'Processing') ? 'selected' : ''}}>Processing</option>
                              <option value="2" {{ (Request::get('status') == 'Completed') ? 'selected' : ''}}>Completed</option>
                              <option value="2" {{ (Request::get('status') == 'Delivered') ? 'selected' : ''}}>Delivered</option>
                              <option value="0" {{ (Request::get('status') == 'Canceled') ? 'selected' : ''}}>Canceled</option>
                          </select>
                      </div>
                  </div>
                  
                    <!-- Start Date -->
                    <div class="col-md-3">
                      <div class="form-group form-group-sm">
                        <label for="startDate">Start Date:</label>
                        <div class="input-group date" id="startDatePicker" data-target-input="nearest">
                          <input type="date" id="startDate" class="form-control form-control-sm datetimepicker-input" value="{{ Request::get('start_date')}}" name="start_date" placeholder="Select start date" data-target="#startDatePicker"/>

                        </div>
                      </div>
                    </div>
                    <!-- End Date -->
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="endDate">End Date:</label>
                          <input type="date" id="endDate" class="form-control form-control-sm" value="{{ Request::get('end_date')}}" name="end_date" placeholder="Select end date" />
                      </div>
                    </div>
                    <!-- Submit Button -->
                    <div class="col-md-2">
                      <div class="form-group ">
                        <label>&nbsp;</label>
                        <button type="submit" class="form-control form-control-sm btn-sm btn-primary btn-block"><i class="fas fa-search"></i> Filter</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Sl.</th>
                    <th>Invoice ID</th>
                    <th>Customer Information</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <!--<th>Discount</th>-->
                    <!--<th>S.Charge</th>-->
                    <th>Delivery Charge </th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                      $i = 1;
                    @endphp
                  @foreach ($orders as $order)
                  <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $order->invoice_id }}</td>
                    <td>
                      @php
                        $customer = App\Models\User::where('id',$order->customer_id)->first()
                      @endphp
                      {{ $customer->name }}
                      {{ $customer->phone }}

                    
                    </td>                    
                    <td>{{ $order->total_qty }}</td>
                    <td>{{ $order->total_cost }}</td>
                    <td>{{ $order->delivery_charge }} </td>
                    <td>
                        @if ($order->payment_method == 1)
                            Cash On Delivery
                        @endif

                    </td>
                    <td>{{ $order->created_at }} </td>
                    <td>
                      @if ($order->status == 'Processing')
                      <p class="badge badge-warning">{{ $order->status }}</p>
                      @elseif($order->status == 'Completed')
                      <p class="badge badge-info">{{ $order->status }}</p>
                      @elseif($order->status == 'Delivered')
                       <p class="badge badge-success">{{ $order->status }}</p> 
                      @elseif($order->status == 'Canceled')
                      <p class="badge badge-danger">{{ $order->status }}</p>
                      @else
                      <p class="badge badge-secondary">{{ $order->status }}</p>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group">
                        <button type="button" class="btn btn-default"> <i class="fas fa-edit"></i> </button>
                        <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                          <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <div class="dropdown-menu" role="menu" style="">
                          <a class="dropdown-item" href="{{ route('orders.orderDetails',$order->invoice_id) }}" target="_blank">View</a>
                          <a class="dropdown-item" href="#">Edit</a>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @endforeach  
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>Sl.</th>
                    <th>Invoice ID</th>
                    <th>Customer Information</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <!--<th>Discount</th>-->
                    <!--<th>S.Charge</th>-->
                    <th>Delivery Type </th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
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

