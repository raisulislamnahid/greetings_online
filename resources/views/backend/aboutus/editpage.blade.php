@section('style')
  <!-- daterange picker -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Crate New About us page'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit page</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('about.list') }}">About Us</a></li>
              <li class="breadcrumb-item active">Edit Page</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn-sm btn-success"><i class="fas fa-arrow-left"></i> Back</a>  </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form id="quickForm" novalidate="novalidate" action="{{ route('about.updatepage',$data->id) }}" method="POST" enctype="multipart/form-data">@csrf
        <div class="container-fluid pb-20">
        <div class="row">
        <div class="col-md-8">
          <div class="card card-primary">

            <div class="card-body">
              <div class="form-group">
                <label for="title">Page Title <span class="text text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ $data->title }}" placeholder="Page Title here">
              </div>
              <div class="form-group">
                <label for="summernote">Page Description <span class="text text-danger">*</span></label>
                <textarea id="summernote" name="description"  class="form-control" rows="4" placeholder="Page Description here">{!! $data->description !!}</textarea>
              </div>


              <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ $data->slug }}" class="form-control" placeholder="please set a slug">
              </div>              
              <div class="form-group">
                <label for="meta_title">Meta Title <span class="text text-danger">*</span></label>
                <input type="text" id="meta_title" name="meta_title" value="{{ $data->meta_title }}" class="form-control" placeholder="Meta Title here">
              </div>
              <div class="form-group">
                <label for="meta_keywords">Meta Keywords <span class="text text-danger">*</span></label>
                <input type="text" id="meta_keywords" name="meta_keywords" value="{{ $data->meta_keywords }}" class="form-control" placeholder="Meta Keywords here">
              </div>
              <div class="form-group">
                <label for="meta_description">Meta Description <span class="text text-danger">*</span></label>
                <textarea name="meta_description" class="form-control" id="meta_description" cols="30" rows="4" placeholder="Meta Description here">{{ $data->meta_description }}</textarea>
              </div>
              
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-4">
          <div class="card card-secondary">

            <div class="card-body">
              {{-- <div class="form-group">
                <label for="publish">Status <span class="text text-danger">*</span></label>
                <select id="publish" name="status" class="form-control custom-select">
                  <option selected="" disabled="">Select one</option>
                  <option value="1" id="Published" selected >Published</option>
                </select>
              </div> --}}
              <div class="form-group">
                <label for="exampleInputFile">Feature Image </label>
                <div class="input-group">
                  <div class="custom-file">
                    <input  name="current_image" value="{{ $data->image }}" >
                    <input type="file" class="custom-file-input" name="image" id="exampleInputFile">
                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                  </div>
                </div>
              </div>              
              <div class="form-group">
                <label for="exampleInputFile">Current Image <span class="text text-danger">*</span></label>
                <img src="{{ asset('assets/images/aboutus/'.$data->image) }}" alt="" height="150px" width="320px">
              </div>

            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

        </div>
        <div class="col-12">
          <a href="{{ route('about.list') }}" class="btn btn-secondary">Cancel</a>
          <input type="submit" value="Update" class="btn btn-success float-right">
        </div>
      </div>
      </div>

    </form>
    </section>
    <!-- /.content -->
  </div>
@endsection

@section('scripts')



<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<!-- date-range-picker -->
<script src="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>

    

<script>
  $(document).ready(function() {

      $("#scheduled").click(function () {
          if ($(this).is(":checked")) {
              $("#dateandtime").show();
          } else {
              $("#dateandtime").hide();
          }
      });
  });
</script>

  <script>
    $(document).ready(function() {
      $('#summernote').summernote({
        height: 350, //set editable area's height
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
        $(document).ready(function () {
            $("#resetBtn").click(function (e) {
                //$("#d").trigger("reset"); 
                //$("#d").get(0).reset(); 
                e.preventDefault();
                $("#quickForm")[0].reset()
            });
        }); 
    </script>
  <script>
    $(function () {
          $("#chkPassport").click(function () {
              if ($(this).is(":checked")) {
                  $("#dvPassport").show();
                  $("#AddPassport").hide();
              } else {
                  $("#dvPassport").hide();
                  $("#AddPassport").show();
              }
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
      $('#quickForm').validate({
        rules: {
          title: {
            required: true,

          },          
          description: {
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
          title: {
            required: "Please enter a Page title",
          },
          description: {
            required: "Please enter a Page description",
          },
          meta_title: {
            required: "Please enter a meta title",
          },
          meta_keywords: {
            required: "Please enter some meta keywords",
          },
          meta_description: {
            required: "Please enter some meta description",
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
