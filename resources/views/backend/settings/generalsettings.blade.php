@extends('layouts.admin.master',['title' => 'General Settings'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>General Setting</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active">General Setting</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                
              </div>
              <!-- /.card-header -->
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
              <!-- form start -->
              <form id="faqForm" novalidate="novalidate" action="{{ route('settings.generalupdate') }}" method="POST" enctype="multipart/form-data">@csrf
                <div class="card-body">

                <div class="row">
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Site Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter ..." value="{{ $data->name }}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter ..." value="{{ $data->phone }}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter ..." value="{{ $data->mobile }}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>IP Phone</label>
                        <input type="text" name="ip_phone" class="form-control" placeholder="Enter ..." value="{{ $data->ip_phone }}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Phone Number for Header section</label>
                        <input type="text" name="header_number" class="form-control" placeholder="Enter ..." value="{{ $data->ip_phone }}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Phone Number for Header section</label>
                        <input type="text" name="footer_number" class="form-control" placeholder="Enter ..." value="{{ $data->ip_phone }}">
                        </div>
                    </div>
                    
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" placeholder="Enter ..." value="{{ $data->email }}">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                        <label>Address </label>
                        <textarea name="addess"  cols="30" rows="5" class="form-control" placeholder="Enter ...">{{ $data->addess }}</textarea>
                        
                        </div>
                    </div>                   
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Logo</label>
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="logo" id="exampleInputFile">
                            <input type="hidden"  name="old_image" value="{{ $data->logo }}" >
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                          </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Current Logo</label> <br>
                          <img src="{{ asset('assets/images/logo/'.$data->logo) }}" alt="" height="60px" width="70px">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Favicon</label>
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="fav" id="exampleInputFile">
                            <input type="hidden"  name="old_fav" value="{{ $data->fav }}" >
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                          </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Current Favicon</label> <br>
                          <img src="{{ asset('assets/images/logo/'.$data->fav) }}" alt="" height="60px" width="70px">
                        </div>
                    </div>
                    
                </div>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <input type="submit" value="Update" class="btn btn-success float-right">
                </div>
              </form>
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection
@section('scripts')


<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
  $(document).ready(function () {
      $("#resetBtn").click(function (e) {
          //$("#d").trigger("reset"); 
          //$("#d").get(0).reset(); 
          e.preventDefault();
          $("#faqForm")[0].reset()
      });
  }); 
</script>
<script>
  $(document).ready(function() {
  $('#summernote').summernote();
  });
</script>
<script>
  $(function () {
    bsCustomFileInput.init();
    
  });
  
</script>  
  <!-- jquery-validation -->
  <script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
  <script>
    $(function () {

        $('#faqForm').validate({
          rules: {
            question: {
              required: true,
            },
            answer: {
              required: true,
            },            
            category_id: {
              required: true,
            },
          },
          messages: {
            question: {
              required: "Please enter a Question",
            },
            answer: {
              required: "Please write a answer",
            },            
            category_id: {
              required: "Select a category",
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
