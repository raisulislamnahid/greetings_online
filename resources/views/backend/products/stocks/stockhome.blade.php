@extends('layouts.admin.master',['title'=>'Product Stock'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product Stock </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('products.home') }}">Products</a></li>
              <li class="breadcrumb-item active">Product Stock </li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn-sm btn-success"><i class="fas fa-arrow-left"></i> Back</a>  </li>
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
              <div class="card-header">
                <h3>Product : {{ $product->title }}</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Stock</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @php
                      $i = 1;
                    @endphp
                  @foreach ($products as $product)
                  <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $product->purchase_price }}</td>                    
                    <td>{{ $product->selling_price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->date }}</td>
                    <td>
                      <div class="btn-group">
                        <button type="button" class="btn btn-default"> <i class="fas fa-edit"></i> </button>
                        <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                          <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <div class="dropdown-menu" role="menu" style="">
                          <a class="dropdown-item" href="{{ route('product.serial.view',$product->id) }}"> <i class="fas fa-eye"></i> View Serial</a>
                          <a class="dropdown-item" href="{{ route('product.serial.add',$product->id) }}"> <i class="fas fa-plus"></i> ADD Serial</a>
                          <a class="dropdown-item" href="#"><i class="fas fa-edit"></i> Edit</a>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @endforeach  
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>SL</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Stock</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <div class="col-12">
              <div class="card card-primary">
                  <div class="card-header">
                      <h3 class="card-title">Add Stock</h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form id="stockform" action="{{ route('product.stock.add',$product->id) }}" method="POST">@csrf
                      <div class="card-body">
                      <div class="row">
                          <div class="col-6">
                              <div class="form-group">
                                  <label for="purchase_price">purchase price</label>
                                  <input type="number" class="form-control" id="purchase_price" name="purchase_price" placeholder="Enter purchase_price">
                              </div>
                          </div>
                          <div class="col-6">
                              <div class="form-group">
                                  <label for="selling_price">selling price</label>
                                  <input type="number" class="form-control" id="selling_price" name="selling_price" placeholder="Enter selling_price">
                              </div>
                          </div>
                          <div class="col-6">
                              <div class="form-group">
                                  <label for="stock">New Stock</label>
                                  <input type="number" class="form-control" id="stock" name="stock" placeholder="Enter new stock">
                              </div>
                          </div>
                          <div class="col-6">
                              <div class="form-group">
                                  <label for="date">Purchase Date</label>
                                  <input type="date" class="form-control" id="date" name="date" placeholder="Enter stock Date">
                              </div>
                          </div>
                              
                      </div>    

                      </div>
                      <!-- /.card-body -->
      
                      <div class="card-footer">
                      <button type="submit" class="btn btn-primary"> <i class="fas fa-plus"></i> Add Stock</button>
                      </div>
                  </form>
                  </div>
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
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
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
  <script>
    $(function () {
      // $.validator.setDefaults({
      //   submitHandler: function () {
      //     alert( "Form successful submitted!" );
      //   }
      // });
      $('#stockform').validate({
        rules: {
          
          purchase_price: {
            required: true,

          },
          selling_price: {
            required: true,

          },
          stock: {
            required: true,

          },          
          date: {
            required: true,

          },
          

        },
        messages: {
          purchase_price: {
            required: "please enter purchase price",
          },
          selling_price: {
            required: "Please enter selling price",
          },
          stock: {
            required: "Please enter stock",
          },
          date: {
            required: "Please enter date",
          },
          
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
        }
      });
    });
    </script>
@endsection