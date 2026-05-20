@extends('layouts.admin.master',['title' => 'Edit Number'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Number</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('user.users') }}">Users</a></li>
              <li class="breadcrumb-item active">Edit Number</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Create New User</h3>
            </div>
            @if ($errors->any())

            <div class="alert alert-danger">

                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif
            <form id="quickForm" novalidate="novalidate" action="{{ route('contact-numbers.update',$number->id) }}" method="POST">
              @csrf
              @method('PATCH')
              <div class="card-body row" style="display: block;">
                <div class="form-group">
                    <label for="category_id">Select Package Page</label>
                    <select id="category_id" name="category_id" class="form-control custom-select">
                      <option selected="" disabled="">Select Category</option>
                      @foreach ($package_cats as $cat)
                        <option value="{{ $cat->id }}" @if($cat->id == $number->category_id) selected @endif>{{ $cat->name }}</option>  
                      @endforeach  
                      

                    </select>
                </div> 
                <div class="row">
                     
                  <div class="form-group col-md-12">
                    <label for="name">Person Name</label>
                    <input type="text" id="name" name="name" value="{{ $number->name }}" class="form-control">
                  </div>
                  
                  <div class="form-group col-md-12">
                    <label for="phone">Phone</label>
                    <input type="number" id="phone" name="phone" value="{{ $number->phone }}" class="form-control">
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <a href="{{ route('contact-numbers.index') }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Edit Number" class="btn btn-success float-right">
                  </div>
                </div>
                
              </div>
            </form>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-3"></div>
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
          category_id: {
            required: true,
          },
          name: {
            required: true,
          },
          email: {
            required: true,
            email: true,
          },
          phone: {
            required: true,
            maxlength: 11,
            minlength: 11,
          },
          
          role: {
            required: true,
          },
        },
        messages: {
          category_id: {
            required: "This field is required",
          },
          phone: {
            required: "Please enter a phone number",
          },
          
          name: {
            required: "Please Support Person name",
          }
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
