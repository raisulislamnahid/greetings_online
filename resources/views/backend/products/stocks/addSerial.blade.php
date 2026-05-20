@extends('layouts.admin.master',['title'=>'Product Stock Add Serial'])
@section('style')
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')

<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Serial</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('products.home') }}">Products</a></li>
              <li class="breadcrumb-item"><a href="{{ route('product.category.home') }}">Stock</a></li>
              <li class="breadcrumb-item active">Add Serial</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Product Name: {{ $product->title }}</h3>
            </div>
            <form action="{{ route('product.serial.save',$stock->id) }}" method="POST">
                @csrf
                <div class="card-body row" style="display: block;">
                    <div class="row">

                        <div class="col-12">


                            <div id="serialFields">
                                <div class="input-group mb-2">
                                    <input type="text" name="serial_number[]" class="form-control" placeholder="Scan or enter serial number" required>
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-danger remove-field"><i class="fa fa-minus"></i></button>
                                    </div>
                                </div>
                            </div>

                            
                            <button type="button" id="addSerial" class="btn btn-success mb-3"><i class="fa fa-plus"></i> Add Serial</button>
                        </div>
                        <div class="col-12">
                            <a href="{{ url('admin/product/stock-manage/'.$product->id) }}" class="btn btn-secondary">Cancel</a>
                            <input type="submit" value="ADD SERIAL NUMBERS" class="btn btn-success float-right">
                        </div>

                    </div>
                </div>
                
            </form>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-2"></div>
      </div>

    </section>
    <!-- /.content -->
  </div>

@endsection
@section('scripts')
<script>
    $(document).ready(function () {
        $("#addSerial").click(function () {
            $("#serialFields").append(`
                <div class="input-group mb-2">
                    <input type="text" name="serial_number[]" class="form-control" placeholder="Scan or enter serial number" required>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger remove-field"><i class="fa fa-minus"></i></button>
                    </div>
                </div>
            `);
        });

        $(document).on("click", ".remove-field", function () {
            $(this).closest(".input-group").remove();
        });
    });
</script>
@endsection