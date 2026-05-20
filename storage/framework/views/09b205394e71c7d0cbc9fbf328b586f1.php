<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select 2fa Option | Dhaka Fiber Net Ltd.</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome --> 
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/fontawesome-free/css/all.min.css')); ?>">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css')); ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/adminlte.min.css')); ?>">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="<?php echo e(url('/')); ?>"><b>Dhaka Fiber</b>Net</a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Choose how you want to sign in:</p>

      <form id="quickForm" novalidate="novalidate" action="<?php echo e(route('2fa.2faOtp')); ?>" method="post"><?php echo csrf_field(); ?>
        <div class="form-group">
          <?php if(session('error')): ?>
              <div class="alert alert-danger">
                  <?php echo e(session('error')); ?>

              </div>
          <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="contactMethod">Preferred Contact Method:</label>
            <br>
            <input type="radio" id="emailOption" name="emailPhone" > Email :  <?php echo e($email); ?>

            <br>
            <input type="radio" id="phoneOption" name="emailPhone"> Phone : <?php echo e($phone); ?>

        </div>

        <div class="form-group" id="emailInput" style="display: none;">
            <label for="email">Email Address:</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
        
        <div class="form-group" id="phoneInput" style="display: none;">
            <label for="phone">Phone Number:</label>
            <input type="text" class="form-control" id="phone" name="phone">
        </div>
        
        <div class="row">
          <div class="col-12">
            <button type="submit" id="submitButton" class="btn btn-primary btn-block">Send OTP</button>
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
<script src="<?php echo e(asset('assets/admin/plugins/jquery/jquery.min.js')); ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo e(asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>

<!-- jquery-validation -->
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/additional-methods.min.js')); ?>"></script>
<script>

$(document).ready(function() {
    // Toggle visibility when "Email" is selected
    $('#emailOption').change(function() {
        if ($(this).is(':checked')) {
            $('#emailInput').show();  // Show email input
            $('#phoneInput').hide();  // Hide phone input
            $('#phoneOption').prop('checked', false); // Uncheck phone option
        } else {
            $('#emailInput').hide();  // Hide email input
        }
    });

    // Toggle visibility when "Phone" is selected
    $('#phoneOption').change(function() {
        if ($(this).is(':checked')) {
            $('#phoneInput').show();  // Show phone input
            $('#emailInput').hide();  // Hide email input
            $('#emailOption').prop('checked', false); // Uncheck email option
        } else {
            $('#phoneInput').hide();  // Hide phone input
        }
    });
});

    $(function () {

      $('#quickForm').validate({
        rules: {
          email: {
            email: true,

          },
          phone: {
            number: true,
            minlength : 11,
            maxlength : 11,
          },
        },
        messages: {
          email: {
            email: "Enter enter valid Email",
          },
          phone: {
            number: "Please enter valid Phone Number",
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
      document.querySelector('form').addEventListener('submit', function() {
          document.getElementById('submitButton').disabled = true;
      });
    </script>
<!-- AdminLTE App -->
<script src="<?php echo e(asset('assets/admin/dist/js/adminlte.min.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/2fa/selectOpt.blade.php ENDPATH**/ ?>