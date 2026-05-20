<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verify OTP | Dhaka Fiber Net Ltd.</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome --> 
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/admin/css/adminlte.min.css') }}">
  <style>
    #otp-container {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  width: 100%;
}

.otp-input {
  text-align: center;
  width: 40px;
  height: 40px;
  font-size: 18px;
  border-radius: 5px;
}

  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="{{ url('/') }}"><b>Dhaka Fiber</b>Net</a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
        @if (session('email'))
          <p class="login-box-msg">A email with a 6-digit verification code was just sent to {{ session('email') }}</p>
        @elseif(session('phone'))
          <p class="login-box-msg">A text message with a 6-digit verification code was just sent to {{ session('phone') }}</p>
        @endif

      {{-- <p class="login-box-msg">Please Enter OTP .</p> --}}

      <form id="otpForms" novalidate="novalidate" action="{{ route('2fa.2faconfirmOtp') }}" method="post">@csrf
        <div class="form-group">
          @if (session('error'))
              <div class="alert alert-danger">
                  {{ session('error') }}
              </div>
          @endif
        </div>

        <div class="form-group">
          <label for="otp">Enter OTP:</label>
          <div id="otp-container">
            <input type="text" class="form-control otp-input" maxlength="1" id="otp-1" name="otp1" />
            <input type="text" class="form-control otp-input" maxlength="1" id="otp-2" name="otp2" />
            <input type="text" class="form-control otp-input" maxlength="1" id="otp-3" name="otp3" />
            <input type="text" class="form-control otp-input" maxlength="1" id="otp-4" name="otp4" />
            <input type="text" class="form-control otp-input" maxlength="1" id="otp-5" name="otp5" />
            <input type="text" class="form-control otp-input" maxlength="1" id="otp-6" name="otp6" />
          </div>
        </div>
         <span> <i>Time remaining:</i>  <span id="timer">01:00</span></span>
        
        <div class="row">
          <div class="col-12">
            <button type="submit" id="submitButton" class="btn btn-primary btn-block">Submit OTP</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
<hr>

    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{ asset('assets/admin/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- jquery-validation -->
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script>


    $(document).ready(function() {

    $('.otp-input').on('keyup', function() {
      if ($(this).val().length == 1) {
        // Move to the next input
        var nextInput = $(this).next('.otp-input');
        if (nextInput.length) {
          nextInput.focus();
        }
      }
    });

    $('.otp-input').on('keydown', function(e) {

      if (
        (e.keyCode < 48 || e.keyCode > 57) &&  // Not a number (0-9)
        (e.keyCode < 96 || e.keyCode > 105) && // Not a number on the numpad (Numpad 0-9)
        e.keyCode !== 8 &&                    // Not backspace
        e.keyCode !== 46 &&                   // Not delete
        e.keyCode !== 37 &&                   // Not left arrow
        e.keyCode !== 39 &&                   // Not right arrow
        e.keyCode !== 9                       // Not tab
      ) {
        e.preventDefault(); // Prevent the default action for other keys
      }
    });


    $('.otp-input').on('keydown', function(e) {
      if (e.keyCode === 8 && $(this).val().length == 0) {
        var prevInput = $(this).prev('.otp-input');
        if (prevInput.length) {
          prevInput.focus();
        }
      }
    });
  });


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
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#quickForm').validate({
        rules: {
          password: {
            required: true,
            minlength : 8
          },
          retypepass: {
            required: true,
          },
        },
        messages: {
          password: {
            required: "Please enter a strong",
          },
          retypepass: {
            required: "Please type same as password",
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
    <script>
      $(document).ready(function() {
          var timer = 60; 
          var interval = setInterval(function() {
              var minutes = Math.floor(timer / 60);
              var seconds = timer % 60;
              $('#timer').text(padZero(minutes) + ':' + padZero(seconds));
              timer--;

              if (timer < 0) {
                  clearInterval(interval);
                  window.location.href = "{{ route('admin.login') }}"; 
              }
          }, 1000);

          function padZero(num) {
              return num < 10 ? '0' + num : num;
          }
          $('#otpForm').submit(function(e) {
              e.preventDefault();
              var otp = $('#otp').val();
              clearInterval(interval); 
              alert('OTP submitted successfully!');
          });
      });
  </script>
<!-- AdminLTE App -->
<script>
  document.querySelector('form').addEventListener('submit', function() {
      document.getElementById('submitButton').disabled = true;
  });
</script>
<script src="{{ asset('assets/admin/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
