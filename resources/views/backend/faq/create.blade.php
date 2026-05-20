@extends('layouts.admin.master')
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Question</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('faq.index') }}">FAQ</a></li>
              <li class="breadcrumb-item active">Create FAQ</li>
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
                <h3 class="card-title">Create Question and Answer Here</small></h3>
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
              <form id="faqForm" novalidate="novalidate" action="{{ route('faq.store') }}" method="POST" enctype="multipart/form-data">@csrf
                <div class="card-body">

                <div class="row">
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                          <label>Question</label>
                          <input type="text" name="question" class="form-control" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                          <label>প্রশ্ন</label>
                          <input type="text" name="bn_question" class="form-control" placeholder="Enter ...">
                        </div>
                    </div>
                    
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control" placeholder="Enter ...">
                        </div>
                    </div>
                    
                    <div class="col-sm-12">
                        <!-- text input -->
                        <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" id="">
                          <option value="1" selected disabled>Select One</option>
                          @foreach ($cats as $cat)
                          <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                          @endforeach
                          
                        </select>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                          <label>Answer</label>
                          <textarea name="answer" id="summernote" cols="30" rows="10" class="form-control" placeholder="Enter ..."></textarea>
                        </div>
                    </div>                   
                    <div class="col-sm-12">
                        <div class="form-group">
                          <label>উত্তর</label>
                          <textarea name="bn_answer" id="banglanote" cols="30" rows="10" class="form-control" placeholder="Enter ..."></textarea>
                        </div>
                    </div>                   

                </div>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <a href="{{ route('faq.index') }}" class="btn btn-secondary">Cancel</a>
                  <button id="resetBtn" class="btn btn-danger ">Reset</button>
                  <input type="submit" value="Publish" class="btn btn-success float-right">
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
      $('#banglanote').summernote();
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
