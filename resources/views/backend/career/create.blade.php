@section('style')
  <!-- daterange picker -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/css/dropify.min.css') }}">
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
@endsection
@extends('layouts.admin.master',['title' => 'Crate Job circular '])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create job circular </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('career.index') }}">Jobs</a></li>
              <li class="breadcrumb-item active">Create Job</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form id="productform" novalidate="novalidate" action="{{ route('career.store') }}" method="POST" enctype="multipart/form-data">@csrf
        <div class="container-fluid pb-20">
        <div class="row">
        <div class="col-md-8">
          <div class="card card-primary">

            <div class="card-body">
              <div class="form-group">
                <label for="title">Job Tile <span class="text text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control form-control-sm" placeholder="Job Tile here">
              </div>
              
              <div class="form-group">
                <label for="summery">Short Description<span class="text text-danger">*</span></label>
                <textarea  name="summery"  id="summery" class="form-control form-control-sm" rows="4" placeholder="Product Description here"></textarea>
              </div>
              
              <div class="form-group">
                <label for="summernote">Job Description <span class="text text-danger">*</span></label>
                <textarea id="summernote" name="description"  class="form-control" rows="4" placeholder="Product Description here"></textarea>
              </div>
           
              
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-4">
          <div class="card card-secondary">

            <div class="card-body">
            <div class="form-group">
                <label for="job_type">Status <span class="text text-danger">*</span></label>
                <select id="publish" name="status" class="form-control custom-select" aria-invalid="false">
                  <option selected="" disabled="">Select Status</option>
                  <option value="1" id="Published">Published</option>
                  <option value="3" id="Drafted">Drafted</option>
                </select>
            </div> 
            <div class="form-group">
                <label for="job_type">Job Type <span class="text text-danger">*</span></label>
                <select id="job_type" name="job_type" class="form-control form-control-sm">
                    <option selected="" disabled="">Select Job type</option>
                    <option value="Fulltime" id="Published">Fulltime</option>
                    <option value="Parttime" id="Drafted">Parttime</option>
                </select>
            </div> 
            
            <div class="form-group">
                <label for="location">Location <span class="text text-danger">*</span></label>
                <input type="text" name="location" id="location" class="form-control form-control-sm">
            </div>
            <div class="form-group">
                <label for="experience">Experience <span class="text text-danger">*</span></label>
                <input type="text" name="experience" id="experience" class="form-control form-control-sm">
            </div>
            
            <div class="form-group">
                <label for="deadline">Dadeline <span class="text text-danger">*</span></label>
                <input type="date" name="deadline" id="deadline" class="form-control form-control-sm">
            </div>
            
            <div class="form-group">
            <label for="exampleInputFile">Feature Image <span class="text text-danger">*</span></label>
            <div class="input-group">
                <div class="custom-file">
                <input type="file" class="custom-file-input form-control-sm dropify" name="image" id="exampleInputFile">
                <label class="custom-file-label form-control-sm" for="exampleInputFile">Choose file</label>
                </div>
            </div>
            <span style="font-size: 11px;color:brown;">Image size must be 1200*628 px</span>
            </div>


            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

        </div>
        <div class="col-12">
          <a href="{{ route('blog.index') }}" class="btn btn-secondary">Cancel</a>
          <button id="resetBtn" class="btn btn-danger ">Reset</button>
          <input type="submit" value="Create Circular" class="btn btn-success float-right">
        </div>
      </div>
      </div>

    </form>
    </section>
    <!-- /.content -->
  </div>
@endsection

@section('scripts')


<script src="{{ asset('assets/admin/js/dropify.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>

  

  <script>
    $(document).ready(function() {
      $('#summernote').summernote({
        height: 100, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
      }
      });
      $('#summery').summernote({
        height: 100, //set editable area's height
        codemirror: { // codemirror options
        theme: 'monokai'
      }
      });
      $('#specification').summernote({
        height: 100, //set editable area's height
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
                $("#productform")[0].reset()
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
      $('#productform').validate({
        rules: {
          title: {
            required: true,

          },          
          summery: {
            required: true,

          },
                    
          description: {
            required: true,

          },
          job_type: {
            required: true,

          },
          experience: {
            required: true,

          },
          
          location: {
            required: true,

          },
          deadline: {
            required: true,

          },
          
          image: {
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
            required: "Product title is required",
          },
          description: {
            required: "Please enter a Blog description",
          },          
          description: {
            required: "Please enter a Blog description",
          },          
          job_type: {
            required: "Job type is required",
          },
          experience: {
            required: "experience is required",
          },
          
          location: {
            required: "Location is required",
          },
          dadeline: {
            required: "Dadeline is required",
          },
          
          image: {
            required: "Please enter a feature Image",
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
