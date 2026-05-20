<?php
    $user = Auth::guard('admin')->user();
    $roles = $user->getRoleNames(); 
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
      <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
          <a href="<?php echo e(url('/')); ?>" target="_blank" class="nav-link">Home</a>
      </li>
      <?php if($roles->isEmpty()): ?>
          <li class="nav-item d-none d-sm-inline-block">
              <a href="" target="_blank" class="nav-link">The user has no roles.</a>
          </li>
      <?php else: ?>
          <li class="nav-item d-none d-sm-inline-block">
              <a href="" target="_blank" class="nav-link"><?php echo e("Role: " . implode(', ', $roles->toArray())); ?></a>
          </li>
      <?php endif; ?>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#" id="notificationDropdown">
              <i class="far fa-bell"></i>
              <span class="badge badge-warning navbar-badge" id="notificationCount">0</span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notificationList">
              <span class="dropdown-header">Notifications</span>
              <div class="dropdown-divider"></div>
              <div id="notificationItems">
                  <!-- Notifications will be loaded here via AJAX -->
                  <div class="text-center py-3">
                      <i class="fas fa-spinner fa-spin"></i> Loading...
                  </div>
              </div>
              <div class="dropdown-divider"></div>
              <a href="<?php echo e(route('admin.notifications')); ?>" class="dropdown-item dropdown-footer">See All Notifications</a>
          </div>
      </li>

      <!-- Fullscreen Toggle -->
      <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button">
              <i class="fas fa-expand-arrows-alt"></i>
          </a>
      </li>
  </ul>
</nav>
<?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/layouts/admin/header.blade.php ENDPATH**/ ?>