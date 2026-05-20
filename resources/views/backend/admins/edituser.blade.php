@extends('layouts.admin.master',['title' => 'Update Admin'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Update User</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('user.update',$user->id) }}">Users</a></li>
              <li class="breadcrumb-item active">Update User</li>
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
              <h3 class="card-title">Update User</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="{{ route('user.update',$user->id) }}" method="POST">@csrf
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="{{ $user->first_name }}" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ $user->last_name }}" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}" class="form-control">
                  </div>
                  
                  <div class="form-group col-md-2">
                    <label for="calling_code">Code</label>
                    <select name="calling_code" class="form-control"  id="calling_code">
                      <option value="+88" selected>+88</option>
                    </select>
                  </div>                  
                  <div class="form-group col-md-10">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ $user->phone }}" class="form-control">
                  </div>
                  {{-- <div class="form-group col-md-12">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}" class="form-control">
                  </div> --}}
                  {{-- <div class="form-group col-md-12">
                    <div class="row">
                      <div class="form-group  col-md-4">
                        <label for="Gender">Gender</label>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="male" value="1" @if($user->gender == 1) checked="" @endif name="gender">
                          <label for="male" class="custom-control-label">Male</label>
                        </div>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="female" value="0" @if($user->gender == 0) checked="" @endif name="gender" >
                          <label for="female" class="custom-control-label">Female</label>
                        </div>
                      </div>
                    </div>
                  </div> --}}

                </div>

                <div class="mb-3">
                  <label for="">Roles</label>
                  <select name="roles" class="form-control">
                      <option value="">Select Role</option>
                      @foreach ($roles as $roleName => $roleLabel)
                          <option value="{{ $roleName }}" {{ $roleName == $userRoles ? 'selected' : '' }}  >
                              {{ $roleLabel }}
                          </option>
                      @endforeach
                  </select>
                  @error('roles') 
                      <span class="text-danger">{{ $message }}</span> 
                  @enderror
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
                    <input type="submit" value="Update User" class="btn btn-success float-right">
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
@endsection
