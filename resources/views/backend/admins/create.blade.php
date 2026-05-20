@extends('layouts.admin.master',['title' => 'Create New Admin'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create User</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('user.users') }}">Users</a></li>
              <li class="breadcrumb-item active">Create User</li>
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
            <form id="quickForm" novalidate="novalidate" action="{{ route('user.save') }}" method="POST">@csrf
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="form-control">
                  </div>
                  <div class="form-group col-md-2">
                    <label for="calling_code">Code</label>
                    <select name="calling_code" class="form-control" id="calling_code">
                      <option value="+88" selected>+88</option>
                    </select>
                  </div>                  
                  <div class="form-group col-md-10">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <div class="row">
                      <div class="form-group  col-md-4">
                        <label for="Gender">Gender</label>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="male" value="1" name="gender">
                          <label for="male" class="custom-control-label">Male</label>
                        </div>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="female" value="0" name="gender" >
                          <label for="female" class="custom-control-label">Female</label>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>


                <div class="mb-3">
                  <label for="">Roles</label>
                  <select name="roles" class="form-control" >
                      <option value="">Select Role</option>
                      @foreach ($roles as $role)
                      <option value="{{ $role }}">{{ $role }}</option>
                      @endforeach
                  </select>
                </div>
                {{-- <div class="row">
                  <div class="form-group col-md-6">
                    <label for="inputName">Joining Date</label>
                    <input type="text" id="inputName" class="form-control">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="inputName">Designation</label>
                    <input type="email" id="inputName" class="form-control">
                  </div>
                </div> --}}
                <div class="row">
                  <div class="col-12">
                    <a href="{{ route('user.users') }}" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Create new User" id="submitButton" class="btn btn-success float-right">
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
          first_name: {
            required: true,
          },
          last_name: {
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
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter a phone number",
            email: "Please enter a valid phone number"
          },
          
          password: {
            required: "Please provide a password",
            minlength: "Your password must be at least 5 characters long"
          },
          terms: "Please accept our terms"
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
    <script>
      $(document).ready(function() {
          $('form').on('submit', function() {
              $('#submitButton').prop('disabled', true);
              $('#loadingMessage').show();
          });
      });
  </script>
@endsection
