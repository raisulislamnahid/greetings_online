@extends('layouts.admin.master',['title' => 'Add Board of Director
'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Director</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('user.users') }}">Users</a></li>
              <li class="breadcrumb-item active">Create Director</li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn-sm btn-success"><i class="fas fa-arrow-left"></i> Back</a>  </li>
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
              <h3 class="card-title">Create New Director</h3>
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
            <form id="quickForm" novalidate="novalidate" action="{{ route('about.savedirector') }}" method="POST" enctype="multipart/form-data">@csrf
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="name">Director Name</label>
                    <input type="text" id="name" name="name" class="form-control">
                  </div>
                   <div class="form-group col-md-12">
                    <label for="designation">Designation</label>
                    <input type="text" id="designation" name="designation" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="qualification">Qualification</label>
                    <textarea name="qualification" id="qualification" cols="30" rows="5" class="form-control"></textarea>
                  </div>                  
                  <div class="form-group col-md-12">
                    <label for="awards">Awards</label>
                    <textarea name="awards" id="awards" cols="30" rows="5" class="form-control"></textarea>
                  </div>
                   <div class="form-group col-md-12">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" cols="30" rows="5" class="form-control"></textarea>
                  </div>
                                         
                  {{-- <div class="form-group col-md-12">
                    <label for="qualification">Descripption</label>
                    <textarea name="qualification" id="qualification" cols="30" rows="5" class="form-control"></textarea>
                  </div> --}}
                                 
                  <div class="form-group col-md-12">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="image">Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="image" id="image">
                        <label class="custom-file-label" for="image">Choose file</label>
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-12">
                    <label for="facebook">Facebook</label>
                    <input type="text" id="facebook" name="facebook" class="form-control">
                  </div>               
                  <div class="form-group col-md-12">
                    <label for="linkedin">Linkedin</label>
                    <input type="text" id="linkedin" name="linkedin" class="form-control">
                  </div>                  
                  <div class="form-group col-md-12">
                    <label for="twitter">Twitter</label>
                    <input type="text" id="twitter" name="twitter" class="form-control">
                  </div>  

                  <h4>Message :</h4> 
                  <div class="form-group col-md-12">
                    <label for="qimage">Image For Message</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="qimage" id="image">
                        <label class="custom-file-label" for="qimage">Choose file</label>
                      </div>
                    </div>
                  </div>           
                  <div class="form-group col-md-12">
                    <label for="summernote">Message</label>
                    <textarea name="quote" id="summernote" cols="30" rows="5" class="form-control"></textarea>
                    
                  </div>

                </div>


                <div class="row">
                  <div class="col-12">
                    <a href="{{ route('about.director') }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="ADD DIRECTOR" class="btn btn-success float-right">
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
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script>
  $(function () {
    bsCustomFileInput.init();
    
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
          qualification: {
            required: true,
          },          
          designation: {
            required: true,
          },          
          short_desc: {
            required: true,
            maxlength: 1890,
            minlength: 600,
          },
          image: {
            required: true,
          },
          email: {
            required: true,
            email: true,
          },
          phone: {

            maxlength: 11,
            minlength: 11,
          },
          
          role: {
            required: true,
          },
        },
        messages: {
          name: {
            required: "Please enter a name",
          },          
          qualification: {
            required: "Please enter a qualification",
          },
          designation: {
            required: "Please enter a name",
          },          
          short_desc: {
            required: "Please Write Short Description",
          },
          image: {
            required: "Image is required",
          },
          email: {
            required: "Please enter a phone number",
            email: "Please enter a valid phone number"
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
