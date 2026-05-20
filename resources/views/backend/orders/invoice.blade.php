@section('style')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Order Invoice'])
@section('content')

<div class="content-wrapper" style="min-height: 1604.44px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Invoice</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Invoice</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <section class="content" id="invoiceSection">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <!-- Main content -->
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4>
                    <img src="{{ asset('assets/images/logo/'.$siteinfo->logo) }}" alt="{{ $siteinfo->name }}" height="60px"> {{ $siteinfo->name }}
                    <small class="float-right">Date: {{ $order->created_at->format('d M Y') }}</small>
                  </h4>
                </div>
                <!-- /.col -->
              </div>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  From
                  <address>
                    <strong>{{ $siteinfo->name }}</strong><br>
                    Address: {{ $siteinfo->addess }}<br>
                    Phone: {{ $siteinfo->ip_phone }}<br>
                    Email: {{ $siteinfo->email }}
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  To
                  <address>
                    <strong>{{ $user->name }}</strong><br>
                    Phone: {{ $user->phone }}<br>
                    Email: {{ $user->email }} <br>
                    District : {{ Devfaysal\BangladeshGeocode\Models\District::where('id' , $user->district)->first()->name  }}<br>
                    Upazila : {{ Devfaysal\BangladeshGeocode\Models\Upazila::where('id' , $user->upazila)->first()->name  }}<br>
                    Address :  {{ $user->address }}
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>Invoice #{{ $order->invoice_id }}</b><br>
                  <br>
                  {{-- <b>Order ID:</b> 4F3S8J<br> --}}
                  <b>Payment :</b> Cash On Delivery<br>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
              @php
                $details = App\Models\OrderDetail::where('order_id' ,$order->id )->get();
              @endphp
              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Sl</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                        @php
                          $i = 1;
                        @endphp
                      @foreach ($details as $detail)
                        @php
                          $product = App\Models\Product::where('id' , $detail->product_id)->first();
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
                          <td>৳{{ $detail->product_price }} </td> 
                          <td>৳{{ $detail->qty_total_amount }} </td> 
                        </tr>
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
                          <td>৳ {{ $order->discount }} </td>
                        </tr>
                        <tr>
                          <th>Delivery:</th>
                          <td>৳ {{ $order->delivery_charge }} </td>
                        </tr>
                        <tr>
                          <th>Total:</th>
                          <td>৳ {{ $order->total_cost }} </td>
                        </tr>
                      </tbody>
                      </table>
                  </div>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <!-- this row will not appear when printing -->
              <div class="row no-print">
                <div class="col-12">
                  <button  rel="noopener" target="_blank" class="btn btn-default" class="button" onclick="printInvoice()"><i class="fas fa-print"></i> Print</button>
                </div>
              </div>
            </div>
            <!-- /.invoice -->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

@endsection

@section('scripts')
<script>
    function printInvoice() {
        const invoiceContent = document.getElementById('invoiceSection').innerHTML;
        const originalContent = document.body.innerHTML;

        document.body.innerHTML = invoiceContent;
        window.print();
        document.body.innerHTML = originalContent;
    }
</script>
@endsection