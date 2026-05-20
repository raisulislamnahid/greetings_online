@extends('layouts.admin.master',['title' => 'Edit Service page'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Service Page</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Services</a></li>
              <li class="breadcrumb-item active">Edit Page</li>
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
                <h3 class="card-title">Edit Page Here</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" novalidate="novalidate" action="{{ route('services.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="card-body">

                <div class="row">
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Page Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $data->title }}" placeholder="Enter ...">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="summernote" cols="30" rows="10" class="form-control" placeholder="Enter ...">{!! $data->description !!}</textarea>
                        
                        </div>
                    </div>                    
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Page Image</label>
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="image" id="exampleInputFile">
                            <input  name="current_image" value="{{ $data->image }}">
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                          </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Meta Tile</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ $data->meta_title }}" placeholder="Enter ...">
                        </div>
                    </div>                    
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ $data->slug }}" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Meta Keywords</label>
                        <textarea name="meta_keywords" id="" class="form-control" cols="30" rows="4">{{ $data->meta_keywords }}</textarea>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Meta Description</label>
                        <textarea name="meta_description" id="" class="form-control" cols="30" rows="4">{{ $data->meta_description }}</textarea>
                        </div>
                    </div>
                    

                </div>


                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
                  <input type="submit" value="Update Page" class="btn btn-success float-right">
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
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>

<script>
  $(document).ready(function() {
    $('#summernote').summernote({
      height: 450, //set editable area's height
      codemirror: { // codemirror options
      theme: 'monokai'
}
    });
  });
</script>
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
      $('#quickForm').validate({
        rules: {
          title: {
            required: true,
          },
          description: {
            required: true,
          },
          meta_title: {
            required: true
          },
          meta_keywords: {
            required: true
          },          
          meta_description: {
            required: true
          },
          
        },
        messages: {
          title: {
            required: "Please set a page title",
          },
          description: {
            required: "Please set a description",
          },
          meta_title: {
            required: "Please Insert Meta title",
          },
          meta_keywords: {
            required: "Please Insert Meta keywords",
          },
          meta_description: {
            required: "Please Insert Meta description",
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
