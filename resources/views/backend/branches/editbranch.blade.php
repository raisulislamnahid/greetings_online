@section('style')
  <!-- daterange picker -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Edit Branch'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Branch</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('branches.index') }}">Branch</a></li>
              <li class="breadcrumb-item active">Edit Branch</li>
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
              <h3 class="card-title">Edit Branch</h3>
            </div>
            <form id="branchForm" novalidate="novalidate" action="{{ URL::to('admin/branches/'.$branch->id) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="name">Branch Name(From ERP) </label>
                    <input type="text" id="name" name="name" value="{{ $branch->name }}" class="form-control" disabled>
                    <span style="color: red;font-size:11px;"><b>Note:</b>  ERP Branch Information not Editable</span>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="name">Branch Name</label>
                    <input type="text" id="name" name="name" value="{{ $branch->name }}" class="form-control">
                    
                  </div>

                  <div class="form-group col-md-12">
                    <label for="phone">Branch Phone Numbers</label>
                    <input type="text" id="phone" name="phone" value="{{ $branch->phone }}" class="form-control" disabled>
                    <span style="color: red;font-size:11px;"><b>Note:</b>  ERP Branch Information not Editable</span>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ $branch->email }}" class="form-control" disabled>
                    <span style="color: red;font-size:11px;"><b>Note:</b>  ERP Branch Information not Editable</span>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="coverage">Coverage Areas</label>
                    <textarea id="coverage" class="form-control" name="coverage" cols="30" rows="3">{{ $branch->coverage }}</textarea>
                  </div> 
                  <div class="form-group col-md-12">
                    <label for="address">Branch Address</label>
                    <textarea id="address" class="form-control" name="address"  cols="30" rows="3" disabled>{{  $branch->address}}</textarea>
                    <span style="color: red;font-size:11px;"><b>Note:</b>  ERP Branch Information not Editable</span>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="giolink">Google Map Link</label>
                    <input type="url" id="giolink" name="giolink" value="{{ $branch->google_map }}" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="image">Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="image" id="image">
                        <input type="hidden" class="custom-file-input" name="c_image" value="{{ $branch->image }}" id="image">
                        <label class="custom-file-label" for="image">Choose file</label>
                      </div>
                    </div>
                  </div>
                  @if (!empty($branch->image))
                  <div class="form-group col-md-12">
                    <img src="{{ asset('assets/images/branches/'.$branch->image) }}" height="220px" width="450px" alt="">
                  </div>  
                  @endif

                </div>

                <div class="row">
                  <div class="col-12">
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Update Branch" class="btn btn-success float-right">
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
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
  $(function () {
    bsCustomFileInput.init();
    
  });
  
</script>  
<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#branchForm').validate({
        rules: {
          name: {
            required: true,
          },
          email: {
            required: true,
            email: true,
          },
          phone: {
            required: true,
          },          
          address: {
            required: true,
          },
          
        },
        messages: {
          name: {
            required: "Please enter a Branch Name",
          },          
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter phone number",
          },
          address: {
            required: "Please enter  Branch office address",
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
