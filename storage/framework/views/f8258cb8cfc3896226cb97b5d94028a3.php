
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | Dhaka Fiber Net Ltd
  </title>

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
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    
    <div class="d-flex justify-content-center mt-3">
      <a href="<?php echo e(url('/')); ?>"><img src="<?php echo e(asset('assets/images/logo/566323 (1).png')); ?>"  alt="Dhaka Fiber Net" height="68px" width="78px"></a>
    </div>
  
    <div class="card-header text-center">
      <a href="<?php echo e(url('/')); ?>" class="h1"> Dhaka Fiber Net Ltd.</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in to start your session</p>
      <?php echo $__env->make('sweetalert::alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo Toastr::message(); ?>

      <form id="signin" action="<?php echo e(route('admin.signin')); ?>" method="post"><?php echo csrf_field(); ?>
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="email" placeholder="Email or Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember" checked>
              <label for="remember">
                Stay 30 Days logged in 
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
          <hr><br>

          <p class="mb-1">
            <a href="<?php echo e(route('admin.forgotpassword')); ?>">I forgot my password</a>
          </p>
        </div>
      </form>



      
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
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
    $(function () {
  $('#signin').validate({
    rules: {
      email: {
        required: true,
        email: true // Ensures valid email format
      },
      password: {
        required: true,
      },
      remember: {
        required: function (element) {
          return !$("input[name='remember']").is(":checked");
        }
      }
    },
    messages: {
      email: {
        required: "Email is required",
        email: "Please enter a valid email address"
      },
      password: {
        required: "Please type your password",
      },
      remember: {
        required: "Please check this box for 30-day login",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      if (element.attr("type") === "checkbox") {
        element.closest('.icheck-primary').append(error);
      } else {
        element.closest('.input-group').append(error);
      }
    },
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    }
  });
});

    </script>
<!-- AdminLTE App -->
<script src="<?php echo e(asset('assets/admin/js/adminlte.min.js?v=3.2.0')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/login.blade.php ENDPATH**/ ?>