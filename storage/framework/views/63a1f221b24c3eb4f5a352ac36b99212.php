<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>
    <?php if(isset($title)): ?>
        <?php echo e($title); ?> | 
    <?php endif; ?>
    Dhaka Fiber Net Ltd.
  </title>
  <link rel="icon" type="image/x-icon" href="<?php echo e(asset('assets/images/logo/GIF_140x72.gif')); ?>">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/fontawesome-free/css/all.min.css')); ?>">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

  <?php echo $__env->yieldContent('style'); ?>
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/adminlte.min.css')); ?>"> 
  
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <?php echo Toastr::message(); ?>

<?php echo $__env->make('sweetalert::alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <!-- Navbar -->
<?php echo $__env->make('layouts.admin.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
<?php echo $__env->make('layouts.admin.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <!-- Content Wrapper. Contains page content -->

<?php echo $__env->yieldContent('content'); ?>
  
  <!-- /.content-wrapper -->
  <!-- Main Footer -->
<?php echo $__env->make('layouts.admin.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?php echo e(asset('assets/admin/plugins/jquery/jquery.min.js')); ?>"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo e(asset('assets/admin/plugins/jquery-ui/jquery-ui.min.js')); ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo e(asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


<script>

    $(document).ready(function () {
        // Function to fetch notifications
        function fetchNotifications() {
            $.ajax({
                url: "<?php echo e(route('admin.notifications')); ?>",
                method: 'GET',
                success: function (response) {
                    // Update notification count
                    $('#notificationCount').text(response.unread_count);

                    // Update notification list
                    let notificationItems = '';
                    if (response.notifications.length > 0) {

                        response.notifications.forEach(notification => {
                            notificationItems += `
                                <a href="<?php echo e(url('/')); ?>/${notification.data.url}" class="dropdown-item">
                                    <i class="fas fa-envelope mr-2"></i> ${notification.data.message}
                                    <span class="float-right text-muted text-sm">${moment(notification.created_at).fromNow()}</span>
                                </a>
                                <div class="dropdown-divider"></div>
                            `;
                        });
                    } else {
                        notificationItems = `
                            <div class="text-center py-3">
                                <i class="fas fa-bell-slash"></i> No new notifications.
                            </div>
                        `;
                    }
                    $('#notificationItems').html(notificationItems);
                },
                error: function (xhr) {
                    console.error('Error fetching notifications:', xhr.responseText);
                }
            });
        }

        // Fetch notifications on page load
        fetchNotifications();

        // Fetch notifications every 30 seconds
        // setInterval(fetchNotifications, 30000);

        // Play sound when new notifications arrive
        const notificationSound = new Audio("<?php echo e(asset('assets/admin/notification.wav')); ?>");

        function checkNewNotifications() {
            $.ajax({
                url: "<?php echo e(route('admin.notifications')); ?>",
                method: 'GET',
                success: function (response) {
                    const currentCount = parseInt($('#notificationCount').text());
                    if (response.unread_count > currentCount) {
                        notificationSound.play();
                        fetchNotifications(); 
                    }
                }
            });
        }

        setInterval(checkNewNotifications, 10000);
    });

    $(document).ready(function () {
        $('#notificationDropdown').on('click', function () {
        $.ajax({
            url: "<?php echo e(route('notifications.mark-read')); ?>",
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            success: function () {
                fetchNotifications(); 
            }
        });
      });
    });

</script>

<?php echo $__env->yieldContent('scripts'); ?>
<?php echo $__env->make('layouts.admin.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!-- AdminLTE App -->
<script src="<?php echo e(asset('assets/admin/js/adminlte.min2167.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/layouts/admin/master.blade.php ENDPATH**/ ?>