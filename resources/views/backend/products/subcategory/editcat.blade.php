@extends('layouts.admin.master',['title' => 'Edit Sub Category'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Sub Category</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('product.category.home') }}">Categories</a></li>
              <li class="breadcrumb-item"><a href="{{ route('product.subcat.home') }}">Sub Category</a></li>
              <li class="breadcrumb-item active">Edit Sub Category</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn-sm btn-success"><i class="fas fa-arrow-left"></i> Back</a>  </li>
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
              <h3 class="card-title">Edit Category</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="{{ route('product.subcat.update',$data->id) }}" method="POST">@csrf
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="name">Main Category</label>
                    <select name="parent_id" id="" class="form-control form-control-sm">
                      <option value="">Select Category</option>
                      @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @if($category->id == $data->parent_id) selected @endif >{{ $category->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="name">Category Name</label>
                    <input type="text" id="name" name="name" value="{{ $data->name }}" class="form-control form-control-sm">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="slug">Category Slug</label>
                    <input type="text" id="slug" name="slug" value="{{ $data->slug }}" class="form-control form-control-sm">
                  </div>                  
                  {{-- <div class="form-group col-md-12">
                    <label for="slug">Meta Title</label>
                    <input type="text" id="slug" name="meta_title" class="form-control form-control-sm">
                  </div>                  
                  <div class="form-group col-md-6">
                    <label for="slug">Meta Keywords</label>
                    <textarea name="meta_keywords" id="" cols="30"  class="form-control form-control-sm"></textarea>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="slug">Meta Description</label>
                    <textarea name="meta_description" id="" cols="30"  class="form-control form-control-sm"></textarea>
                  </div> --}}
                  <div class="form-group col-md-12">
                    <label for="slug">Status</label>
                    <select name="status" id="" class="form-control form-control-sm">
                      <option value="1" @if($data->status == 1) selected @endif>Active</option>
                      <option value="0" @if($data->status == 0) selected @endif>Deactive</option>
                    </select>
                  </div>


                </div>

                <div class="row">
                  <div class="col-12">
                    <a href="{{ URL::previous() }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Update Category" class="btn btn-success float-right">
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
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#quickForm').validate({
        rules: {
          name: {
            required: true,
          },          
          meta_title: {
            required: true,
          },          
          meta_keywords: {
            required: true,
          },          
          meta_description: {
            required: true,
          },
        },
        messages: {
          name: {
            required: "Please enter category name",
          },
          meta_title: {
            required: "Please enter meta title",
          },
          meta_keywords: {
            required: "Please enter meta keywords",
          },
          meta_description: {
            required: "Please enter meta meta description",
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
