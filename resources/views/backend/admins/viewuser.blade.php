@extends('layouts.admin.master',['title' => 'Admin Profile'])
@section('content')
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{ $user->first_name }}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('user.users') }}">Admins</a></li>
              <li class="breadcrumb-item active"> <a href="{{ URL::previous() }}" class="btn-sm btn-success"> <i class="fa fa-arrow-left"></i> Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <!-- Widget: user widget style 1 -->
            <div class="card card-widget widget-user shadow">
              <!-- Add the bg color to the header using any of the bg-* classes -->
              <div class="widget-user-header bg-info">
                <h3 class="widget-user-username">{{ $user->first_name ." " . $user->last_name }}</h3>
                <h5 class="widget-user-desc">{{ $user->designation }}</h5>
              </div>
              <div class="widget-user-image">
                <img class="img-circle elevation-2" src="{{ asset('assets/images/adminimage/'.$user->image) }}" alt="User Avatar">
              </div>
              <div class="card-footer">
                <div class="row">
                  <div class="col-sm-4 border-right">
                    <div class="description-block">
                      <h5 class="description-header"><i class="fas fa-envelope"></i></h5>
                      <span class="description-text">{{ $user->email }}</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                  <!-- /.col -->
                  <div class="col-sm-4">
                    <div class="description-block">
                      <h5 class="description-header"><i class="fa fa-sign-in"></i>Username</h5>
                      <span class="">{{ $user->username }}</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                  <!-- /.col -->
                  <div class="col-sm-4 border-right">
                    <div class="description-block">
                      <h5 class="description-header"><i class="fas fa-phone"></i></h5>
                      <span class="description-text">{{ $user->phone }}</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
            </div>
            <!-- /.widget-user -->
          </div>

          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Update User for use this panel</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" novalidate="novalidate" action="{{ route('user.save') }}" method="POST">@csrf
                <div class="card-body">

                <div class="row">
                    <div class="col-sm-6">
                        <!-- text input -->
                        <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control" value="{{ $user->first_name }}" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="{{ $user->last_name }}" placeholder="Enter ...">
                        </div>
                    </div>                    
                    <div class="col-sm-6">
                        <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" placeholder="Enter ...">
                        </div>
                    </div>                    
                    <div class="col-sm-6">
                        <div class="form-group">
                        <label>Email</label>
                        <input type="text" class="form-control" name="email" value="{{ $user->email }}" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                        <label>Joining Date</label>
                        <input type="Date" class="form-control" name="join_date" value="{{ $user->join_date }}" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                        <label>Designation</label>
                        <input type="text" class="form-control" name="designation" value="{{ $user->designation }}"  placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="form-group">
                        <label>Adress</label>
                        <input type="text" class="form-control" name="address" value="{{ $user->address }}" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                        <label>Ciry</label>
                        <input type="text" class="form-control" name="city" value="{{ $user->city }}" placeholder="Enter ...">
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                        <label>Zip</label>
                        <input type="text" class="form-control" name="zip" value="{{ $user->zip }}" placeholder="Enter ...">
                        </div>
                    </div>

                </div>

                  {{-- <div class="form-group">
                    <label for="exampleInputEmail1">Email address</label>
                    <input type="email" name="email" class="form-control is-invalid" id="exampleInputEmail1" placeholder="Enter email" aria-describedby="exampleInputEmail1-error" aria-invalid="true">
                  <span id="exampleInputEmail1-error" class="error invalid-feedback">Please enter a email address</span></div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control is-invalid" id="exampleInputPassword1" placeholder="Password" aria-describedby="exampleInputPassword1-error">
                  <span id="exampleInputPassword1-error" class="error invalid-feedback">Please provide a password</span></div>

                  <div class="form-group mb-0">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" name="terms" class="custom-control-input is-invalid" id="exampleCheck1" aria-describedby="terms-error">
                      <label class="custom-control-label" for="exampleCheck1">I agree to the <a href="#">terms of service</a>.</label>
                    </div>
                  <span id="terms-error" class="error invalid-feedback" style="display: inline;">Please accept our terms</span></div> --}}

                </div>
                <!-- /.card-body -->
                {{-- <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div> --}}
              </form>
            </div>
            <!-- /.card -->
            </div>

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
<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#quickForm').validate({
        rules: {
          email: {
            required: true,
            email: true,
          },
          password: {
            required: true,
            minlength: 5
          },
          terms: {
            required: true
          },
        },
        messages: {
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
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
