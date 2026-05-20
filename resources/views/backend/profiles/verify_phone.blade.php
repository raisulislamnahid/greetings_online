@extends('layouts.admin.master',['title' => 'Confirm your Number'])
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
                <strong><i class="fas fa-star mr-1"></i> Social Links</strong>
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
                  
                  <li class="nav-item"><a class="nav-link" href="{{ route('admin.profile',$admin->id) }}" >Settings</a></li>
                  <li class="nav-item"><a class="nav-link active" href="{{ route('admin.profilesecurity',$admin->id) }}" >Security</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">

                  <!-- /.tab-pane -->
                    <div class="tab-pane active" id="Password">
                    <h4>Phone Code Verification</h4>  
                    <form id="quickForm" class="form-horizontal" method="POST" action="{{ route('admin.confirmVerifyCode') }}">@csrf
                      <div class="form-group row">
                        <label for="code" class="col-sm-6 col-form-label">Phone Verified OTP</label>

                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="code" name="code" placeholder="Valid OTP">
                        </div>
                        <div class="col-sm-4">
                          <span id="countdown"></span>
                          <p id="resendCodeButton" class="btn btn-info" style="display:none;">Resend OTP</p>
                        </div>
                        
                      </div>
                      <div class="form-group row">
                        <div class=" col-sm-10">
                          <button type="submit" class="btn btn-primary">Verify</button>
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
$(document).ready(function () {

    function startCountdown() {
        let countdownTime = 120; 
        
        const countdownDisplay = $("#countdown");
        const resendButton = $("#resendCodeButton");

        resendButton.hide();
        countdownDisplay.show();

        const timer = setInterval(function () {
            const minutes = Math.floor(countdownTime / 60);
            const seconds = countdownTime % 60;
            countdownDisplay.text(`${minutes}:${seconds < 10 ? "0" : ""}${seconds}`);

            if (countdownTime === 0) {
                clearInterval(timer);
                countdownDisplay.hide(); 
                resendButton.show(); 
            }

            countdownTime--; 
        }, 1000);
    }

    startCountdown();

    $("#resendCodeButton").click(function () {

        $.ajax({
            url: "{{ route('admin.sendCode') }}", 
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content') 
            },
            success: function (response) {
                alert(response.message || "OTP sent successfully!");
                startCountdown(); 
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message || "Failed to send OTP. Please try again."); 
            }
        });
    });
});


  
</script>



<script>
    $(function () {

      $('#quickForm').validate({
        rules: {
          code: {
            required: true,
            number: true,
            minlength: 6,
            maxlength: 6

          },
        },
        messages: {
          code: {
            required: "Please Enter valid code",
          }          

          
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
