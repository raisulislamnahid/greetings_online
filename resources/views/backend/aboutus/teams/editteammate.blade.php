@extends('layouts.admin.master',['title' => 'Edit Team member
'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Team Member</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('about.ourteam') }}">Our Team</a></li>
              <li class="breadcrumb-item active">Edit Team Member</li>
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
              <h3 class="card-title">Edit New Member</h3>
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
            <form id="quickForm" novalidate="novalidate" action="{{ route('about.saveteammemeber') }}" method="POST" enctype="multipart/form-data">@csrf
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="name">Department</label>
                    <select name="department_id" id="" class="form-control">
                      <option value="" selected disabled>Select a Department</option>
                      @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @if($department->id == $member->department_id) selected @endif>{{ $department->name }}</option> 
                      @endforeach
                    </select>
                  </div>                   
                  <div class="form-group col-md-12">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ $member->name }}" class="form-control">
                  </div>                    
                  <div class="form-group col-md-12">
                    <label for="designation">Designation</label>
                    <input type="text" id="designation" name="designation" value="{{ $member->designation }}" class="form-control">
                  </div>               
                  <div class="form-group col-md-12">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ $member->phone }}" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ $member->email }}" class="form-control">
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
                    <input type="text" id="facebook" name="facebook" value="{{ $member->facebook }}" class="form-control">
                  </div>                
                  <div class="form-group col-md-12">
                    <label for="linkedin">Linkedin</label>
                    <input type="text" id="linkedin" name="linkedin" value="{{ $member->linkedin }}" class="form-control">
                  </div>                  
                  <div class="form-group col-md-12">
                    <label for="twitter">Twitter</label>
                    <input type="text" id="twitter" name="twitter" value="{{ $member->twitter  }}" class="form-control">
                  </div>    
                </div>

                <div class="row">
                  <div class="col-12">
                    <a href="{{ route('about.ourteam') }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Update Member" class="btn btn-success float-right">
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
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#quickForm').validate({
        rules: {
          department_id: {
            required: true,
          },          
          name: {
            required: true,
          },
          phone: {
            maxlength: 11,
            minlength: 11,
          },
          email: {
            required: true,
            email: true,
          },

          role: {
            required: true,
          },
        },
        messages: {
          department_id: {
            required: "Please select a Department",
          },          
          name: {
            required: "Please enter Full Name",
          },          
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter a phone number",
            phone: "Please enter a valid phone number"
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
