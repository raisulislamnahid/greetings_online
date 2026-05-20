@extends('layouts.admin.master',['title' => 'Profile'])
@section('content')
<div class="content-wrapper" style="min-height: 1604.44px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Profile</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active">{{ $admin->first_name . ' ' . $admin->last_name }}</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle" src="{{ asset('assets/images/adminimage/'.$admin->image) }}" alt="User profile picture">
                </div>

                <h3 class="profile-username text-center">{{ $admin->first_name . ' ' . $admin->last_name }}</h3>

                <p class="text-muted text-center">{{ $admin->designation }}</p>

              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- About Me Box -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">About Me</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <strong><i class="fas fa-envelope mr-1"></i>
                  Email : <span class="text-muted">{{ $admin->email }}</span></strong>

                <hr>                
                <strong><i class="fas fa-phone mr-1"></i> Phone : <span class="text-muted">{{ $admin->phone }}</span></strong>

                
                {{-- <strong><i class="fas fa-book mr-1"></i> Joining Date: <span class="text-muted">{{ $admin->join_date }}</span></strong> --}}

                <hr>
                @if (!empty($admin->address))
                  <strong><i class="fas fa-map-marker-alt mr-1"></i> Address</strong>

                  <p class="text-muted">{{ $admin->address .','. $admin->city . ',' . $admin->zip }}</p>
                  <hr>
                  
                @endif
                @if (!empty($admin->facebook))
                <strong><i class="fas fa-map-marker-alt mr-1"></i> Social Links</strong>
                <p class="text-muted">
                  <a href="{{ $admin->facebook }}"><i class="fab fa-facebook-f"></i></a>  | <a href="{{ $admin->twitter }}"><i class="fab fa-twitter"></i></a>  | <a href="{{ $admin->linkedin }}"><i class="fab fa-linkedin-in"></i></a> 
                </p>
                @endif


              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  
                  <li class="nav-item"><a class="nav-link active" href="#settings" data-toggle="tab">Settings</a></li>
                  <li class="nav-item"><a class="nav-link " href="{{ route('admin.profilesecurity',$admin->id) }}">Security</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">



                  <div class="tab-pane active" id="settings">
                    <form class="form-horizontal" method="POST" action="{{ route('admin.updateprofile',$admin->id) }}" enctype="multipart/form-data">@csrf
                      <div class="form-group row">
                        <label for="first_name" class="col-sm-2 col-form-label">First Name</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $admin->first_name }}" placeholder="First Name">
                        </div>
                      </div>
                        <div class="form-group row">
                        <label for="last_name" class="col-sm-2 col-form-label">Last Name</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $admin->last_name }}" placeholder="Last Name">
                        </div>
                      </div>
                      
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="inputEmail" value="{{ $admin->username }}" placeholder="Email" disabled>
                        </div>
                      </div>                      
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="inputEmail" value="{{ $admin->email }}" placeholder="Email" disabled>
                        </div>
                      </div>
                        @if ($admin->phone_verify == 0)


                          <div class="form-group row">
                            <label for="phone" class="col-sm-2 col-form-label">Phone</label>
                            <div class="col-sm-10">
                              <input type="text" class="form-control" id="phone" name="phone" value="{{ $admin->phone }}" placeholder="Phone" >
                            </div>
                          </div>

                        @elseif ($admin->phone_verify == 1)  
                        <div class="form-group row">
                          <label for="phone" class="col-sm-2 col-form-label">Phone</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="phone" value="{{ $admin->phone }}" disabled >
                          </div>
                        </div>
                        @endif

                      <div class="form-group row">
                        <label for="inputExperience" class="col-sm-2 col-form-label">Address</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="inputExperience" name="address" placeholder="Address">{{ $admin->address }}</textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="facebook" class="col-sm-2 col-form-label">Facebook</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="facebook" name="facebook" value="@if(!empty($admin->facebook)) {{ $admin->facebook }} @endif" placeholder="Facebook" >
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="linkedin" class="col-sm-2 col-form-label">Linkedin</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="linkedin" name="linkedin" value="@if(!empty($admin->linkedin)) {{ $admin->linkedin }} @endif" placeholder="Linkedin" >
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="twiteer" class="col-sm-2 col-form-label">Twitter</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="twiteer" name="twiteer" value="@if(!empty($admin->twiteer)) {{ $admin->twiteer }} @endif" placeholder="Twitter" >
                        </div>
                      </div>
                      {{-- <div class="form-group row">
                        <label for="description" class="col-sm-2 col-form-label">Description</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="description" name="description" placeholder="Description"></textarea>
                        </div>
                      </div> --}}
                      <div class="form-group row">
                        <label for="inputSkills" class="col-sm-2 col-form-label">Image Upload</label>
                        <div class="col-sm-10">
                          <div class="custom-file">
                            <input type="hidden" name="current_image" value="{{ $admin->image }}">
                            <input type="file" class="custom-file-input" name="image" id="image">
                            <label class="custom-file-label" for="image">Choose file</label>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-danger">Update</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->
                    <div class="tab-pane" id="Password">
                    <h4>Phone Number Verification</h4>  
                    <form class="form-horizontal">
                      <div class="form-group row">
                        <label for="inputName" class="col-sm-2 col-form-label">Phone Number</label>
                        <div class="col-sm-2">
                          <select name="" class="form-control" id="">
                            <option value="+88">Code</option>
                            <option value="+88" selected>+88</option>
                          </select>
                        </div>
                        <div class="col-sm-8">
                          <input type="number" class="form-control" id="current_password" placeholder="Valid Phone Number">
                        </div>
                        
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-primary">Verify</button>
                        </div>
                      </div>
                    </form>
                    <hr>
                    <h4>Password Reset</h4>  
                    <form id="password" class="form-horizontal" method="POST" action="{{ route('admin.changepass') }}" >
                      @csrf
                      <div class="form-group row">
                        <label for="inputName" class="col-sm-2 col-form-label">Current Password</label>
                        <div class="col-sm-10">
                          <input type="hidden" value="{{ Auth::guard('admin')->user()->id }}" name="id">
                          <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Current Password">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                          <p style="margin-top: 7px;margin-bottom: 7px;" id="#msg-old"></p>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="pass" class="col-sm-2 col-form-label">New Password</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="pass" name="password" placeholder="New Password">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="pass2" class="col-sm-2 col-form-label">Retype Password</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="pass2" name="retype" placeholder="Retype Password">
                        </div>
                        
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                          <p style="margin-top: 7px;margin-bottom: 7px;" id="CheckPasswordMatch"></p>
                        </div>
                      </div> 

                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-danger">Change Password</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->
                  
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection

@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script> 
<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script>

  $(document).ready(function(){
    $('#pass2').focusout(function(){
        var pass = $('#pass').val();
        var pass2 = $('#pass2').val();
        if(pass != pass2){
          $("#CheckPasswordMatch").html("Password does not match !").css("color","red");
        }else{
          $("#CheckPasswordMatch").html("Password match !").css("color","green");
        }

    });
  });
    $(document).ready(function(){
      
      let c_pass = $('#current_password').val();
      let id = $('#id').val();
          $.ajax({
              method: 'get',
              url: "{{ url('/admin/check-password') }}/"+id,
              dataType:"json",
              success : function(data) {
                    if(data.password == c_pass){
                      $("#msg-old").show();
                      $("#msg-old").html("Password is correct!");
                      $("#pwd").val("");
                      $("#pwd").focus();
                  }
                  else
                  {
                    $("#msg-old").hide();
                    $("#msg-old").html("");
                  }
                }
          })

  });
  
</script>



<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });

      $('#password').validate({
        rules: {
          current_password: {
            required: true,
          },
          password: {
            required: true,
            minlength: 8,
          },
          retype: {
            required: true,
          },
          
        },
        messages: {
          current_password: {
            required: "Please enter your current password",
          },          
          password: {
            required: "Please enter a new password",
          },
          retype: {
            required: "Re type same as password",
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
      $('#quickForm').validate({
        rules: {
          name: {
            required: true,
          },
          email: {
            required: true,
            email: true,
          },
          phone: {
            required: true,
          },          
          address: {
            required: true,
          },
          
        },
        messages: {
          name: {
            required: "Please enter a Branch Name",
          },          
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter phone number",
          },
          address: {
            required: "Please enter  Branch office address",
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
