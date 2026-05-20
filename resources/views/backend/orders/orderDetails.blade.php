@section('style')
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Order Details'])
@section('content')

<div class="content-wrapper" style="min-height: 2646.44px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Order Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('orders.home') }}">Orders</a></li>
              <li class="breadcrumb-item active">Order Details</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-8">
            <div class="row">
              <div class="col-12">

                <div class="callout">

                  <h4>
                    ORDER #{{ $order->invoice_id }}
                    <small class="float-right"><a href="{{ route('orders.orderInvoice' , $order->invoice_id ) }}" class="float-sm-right"><i class="fas fa-download"></i> Invoice</a></small>
                  </h4>

                </div>
              </div>
            </div>
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4>
                    <i class="fas fa-globe"></i> Products Details
                  </h4>
                </div>
                <!-- /.col -->
              </div>


              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    @php
                      $details = App\Models\OrderDetail::where('order_id' ,$order->id )->get();
                    @endphp
                    <thead>
                    <tr>
                      <th>Sl</th>
                      <th>Image</th>
                      <th>Product</th>
                      <th>Qty</th>
                      <th>Price</th>
                      <th>Subtotal</th>
                      <th>Assign</th>
                    </tr>
                    </thead>
                    <tbody>
                      @php
                        $i = 1;
                      @endphp
                    @foreach ($details as $detail)
                    {{ $detail->order_id }}
                      @php
                        $product = App\Models\Product::where('id' , $detail->product_id)->first();
                        $serials = App\Models\ProductSerial::where('product_id' , $detail->product_id)->where('status' , 1)->get();
                      @endphp
                      <tr>
                        <td>{{ $i++ }}</td>
                        <td>
                          <img src="{{ asset('assets/images/products/'.$product->feature_image) }}" height="50px" width="50px" alt="{{ $product->title }}">
                        </td>
                        <td>{{ $product->title }}
                          <p>{{ $detail->product_serial }}</p>
                        </td>
                        <td>{{ $detail->qty }}</td>
                        <td>{{ $detail->product_price }} Taka</td> 
                        <td>{{ $detail->qty_total_amount }} Taka</td> 
                        <td>
                          <button type="button" class="btn btn-default" data-toggle="modal" data-target="#assign{{ $detail->product_id }}">
                            <i class="fas fa-plus"></i>
                          </button>
                        </td>
                      </tr>

                      <div class="modal fade" id="assign{{ $detail->product_id }}" style="display: none;" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Assign Product for : {{ $product->title }}</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                              </button>
                            </div>
                            <span>
                            </span>
                            <form action="{{ route('orders.assignProduct', ['order_id' => $detail->order_id, 'product_id' => $detail->product_id]) }}" method="POST">
                            <div class="modal-body">

                                @csrf
                                <div class="form-group">
                                    <label>Select assign products ({{ App\Models\ProductSerial::where('product_id' , $detail->product_id)->where('status' , 1)->count(); }}) </label>
                                    <select class="select2bs4" name="product_serial[]" multiple="multiple" data-placeholder="Select Product Serial" style="width: 100%;">
                                        @foreach ($serials as $serial)
                                          <option value="{{ $serial->serial_number  }}">{{ $serial->serial_number  }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                          </form>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                      </div>
                    @endforeach  


                    </tbody>
                  </table>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <div class="row">
                <!-- accepted payments column -->
                <div class="col-6">

                </div>
                <!-- /.col -->
                <div class="col-6">

                  <div class="table-responsive">
                    <table class="table">
                      <tbody>
                      <tr>
                        <th>Discount</th>
                        <td>{{ $order->discount }} Taka</td>
                      </tr>
                      <tr>
                        <th>Delivery:</th>
                        <td>{{ $order->delivery_charge }} Taka</td>
                      </tr>
                      <tr>
                        <th>Total:</th>
                        <td>{{ $order->total_cost }} Taka</td>
                      </tr>
                    </tbody>
                    </table>
                  </div>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->


            </div>
            <div class="card">
              <div class="col-12">
                <h4 class="pt-3">
                  Order Status
                </h4>
                <div class="timeline">
                  <!-- timeline time label -->
                  <div class="time-label">
                    <span class="bg-green">{{ $order->created_at->format('d-m-Y H-i-s A') }}
                    </span>
                  </div>
                  <!-- timeline item -->

                  <div>
                    <i class="fas fa-truck bg-green"></i>
                    <div class="timeline-item">
                      <span class="time"><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($order->created_at)->diffForHumans() }}
</span>
                      <h3 class="timeline-header no-border"><a href="#">Order Placed</a> An order has been placed at {{ $order->created_at->format('d-m-Y H-i-s A') }}
                      </h3>
                    </div>
                  </div>
                  <!-- END timeline item -->
                  @if (!empty($status))
                    @foreach ($status as $data)
                    <div>
                      <i class="fas fa-check bg-blue"></i>
                      <div class="timeline-item">
                        <span class="time"><i class="fas fa-clock"></i> {{ $data->status_time }}</span>
                        <h3 class="timeline-header"><a href="#">{{ $data->status }}</a> status updated by @php
                          $admin = App\Models\Admin::where('id' , $data->admin_id)->first();
                        @endphp {{  $admin->first_name . $admin->last_name }} </h3>
      
                        <div class="timeline-body">
                          {{ $data->comment }}
                        </div>
                      </div>
                    </div>
                    @endforeach
                  @endif  



                </div>
              </div>
            </div>
          </div><!-- /.col -->

          <div class="col-4">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-text-width"></i>
                    Customer Details
                  </h3>
                </div>

                <div class="card-body">
                  <dl>
                    <dt><strong>Name : </strong>{{ $user->name }}</dt>
                    <dt><strong>Phone: </strong>{{ $user->phone }}</dt>
                    <dt><strong>Email: </strong>{{ $user->email }}</dt>
                    
                  </dl>
                </div>

              </div>
            </div>

            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-text-width"></i>
                    Shipping Address
                  </h3>
                </div>

                <div class="card-body">
                  <dl>
                    <dt>District : {{ Devfaysal\BangladeshGeocode\Models\District::where('id' , $user->district)->first()->name  }}</dt>
                    <dt>Upazila : {{ Devfaysal\BangladeshGeocode\Models\Upazila::where('id' , $user->upazila)->first()->name  }}</dt>
                    <dt>Address :  {{ $user->address }}</dt>
                    
                  </dl>
                </div>

              </div>
            </div>            
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-text-width"></i>
                    Order Status
                  </h3>
                </div>

                <div class="card-body">
                  <form method="POST" action="{{ route('orders.status',$order->id) }}">@csrf
                    <div class="card-body">
                      <div class="form-group">
                        <label>Select Status</label>
                        <select class="form-control" name="status" required="">
                          <option value="0" selected disabled >Change Status</option>
                          <option value="Processing">Processing</option>
                          <option value="Shipped">Shipped</option>
                          <option value="Delivered">Delivered</option>
                          <option value="Canceled">Canceled</option>
                        </select>
                        @error('status')
                            <div class="text-red-500 text-sm" style="color: red">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Comment</label>
                        <textarea name="comment" class="form-control" id="" cols="30" rows="3" required></textarea>
                        @error('comment')
                            <div class="text-red-500 text-sm" style="color: red">{{ $message }}</div>
                        @enderror
                      </div>


                    </div>
                    <!-- /.card-body -->
    
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                  </form>
                </div>

              </div>
            </div>

            
          </div>
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>

  </div>
@endsection

@section('scripts')
    <!-- Bootstrap 4 -->
    <script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js') }}"></script>
    
    <script>
        $(function () {
            // Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4',
                allowClear: true,
                minimumResultsForSearch: Infinity
            });

            // Re-initialize Select2 when modal is shown
            $('.modal').on('show.bs.modal', function () {
                $(this).find('.select2bs4').each(function () {
                    $(this).select2({
                        theme: 'bootstrap4',
                        dropdownParent: $(this).closest('.modal')
                    });
                });
            });
        });
    </script>
@endsection