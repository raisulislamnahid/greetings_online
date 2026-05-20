@extends('layouts.admin.master',['title' => 'Edit banner'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Update Banner</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('banner.index') }}">Banners</a></li>
              <li class="breadcrumb-item active">Update Banner</li>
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
                <h3 class="card-title">Update Home page Banner</small></h3>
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
              <form id="bannerform" novalidate="novalidate" action="{{ URL::to('admin/banner/'.$data->id) }}" method="POST" enctype="multipart/form-data">@csrf
                @method('PATCH')
                <div class="card-body">

                <div class="row">
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Banner Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $data->title }}" placeholder="Enter Banner title...">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Sub title as price</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ $data->subtitle }}" placeholder="Enter Subtitle ...">
                        </div>
                    </div>                    
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Price</label>
                        <input type="text" name="price" class="form-control" value="{{ $data->price }}" placeholder="Enter Price ...">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Redirect Link</label>
                        <input type="text" name="link" class="form-control" value="{{ $data->link }}" placeholder="Enter a redirect link...">
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Image</label>
                        <div class="input-group">
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" name="image" id="exampleInputFile">
                              <input type="hidden" class="custom-file-input" name="c_image" value="{{ $data->image }}">
                              <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <img src="{{ asset('assets/images/banners/'.$data->image) }}" alt="" height="120px">
                    </div>
                    <div class="col-sm-12">
                      <!-- text input -->
                      <div class="form-group">
                      <label>Status</label>
                      <select name="status" id="" class="form-control">
                        <option value="1" @if($data->status == 1) selected @endif>Active</option>
                        <option value="0" @if($data->status == 0) selected @endif >Deactive</option>
                      </select>
                      </div>
                  </div>
                </div>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <a href="{{ route('banner.index') }}" class="btn btn-secondary">Cancel</a>

                  <input type="submit" value="Update Banner" class="btn btn-success float-right">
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
    $(function () {
      bsCustomFileInput.init();
      
    });
    
  </script> 
  <!-- jquery-validation -->
  <script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
  <script>
    $(function () {

        $('#bannerform').validate({
          rules: {
            title: {
              required: true,
              maxlength: 40
            },
            subtitle: {
                maxlength: 40
            },
            link: {
              required: true,
            },
            
          },
          messages: {
            title: {
              required: "Please enter a Question",
            },
            link: {
              required: "Link is required",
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
