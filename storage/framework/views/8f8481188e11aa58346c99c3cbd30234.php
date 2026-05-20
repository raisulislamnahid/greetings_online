
<?php $__env->startSection('content'); ?>

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Permissions</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('roles.index')); ?>">Roles</a></li>
              <li class="breadcrumb-item active"> <a href="<?php echo e(URL::previous()); ?>" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    

        <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <form action="<?php echo e(url('admin/roles/'.$role->id.'/give-permissions')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
          <div class="row">
            <div class="col-12">   
              <h4>Role : <?php echo e($role->name); ?></h4>  
              <br>
              <p>If you want to check all please press the button <button type="button" id="toggleAllCheckboxes" class="badge badge-primary mb-3">Check All</button></p>       
              
            </div>

            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-3" >

              <div class="card card-success card-outline" id="accordion<?php echo e($menu->id); ?>">
                <a class="d-block w-100" data-toggle="collapse" href="#collapse<?php echo e($menu->id); ?>">
                    <div class="card-header">
                        <h4 class="card-title w-100">
                            <?php echo e($menu->name); ?>

                        </h4>
                    </div>
                </a>
                <div id="collapse<?php echo e($menu->id); ?>" class="collapse" data-parent="#accordion<?php echo e($menu->id); ?>">
                  <?php
                    $permissions = Spatie\Permission\Models\Permission::where('menu_id', $menu->id )->get()
                  ?>
                    <div class="card-body">
                      <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <label>
                            <input class="permission-checkbox"
                                type="checkbox"
                                name="permission[]"
                                value="<?php echo e($permission->name); ?>"
                                <?php echo e(in_array($permission->id, $rolePermissions) ? 'checked':''); ?>

                            />
                            <?php echo e($permission->name); ?>

                        </label>
                        <br>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
              </div>



            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


          </div>
          <hr>
          <a href="<?php echo e(url('admin/roles')); ?>" class="btn btn-secondary">Back</a>
          <button type="submit" class="btn btn-success" >Set Permissions</button>
          <br>
        </form>
        </div>
        <div class="card-footer">
          
        </div>  
      </section>
      <!-- /.content -->
    
  </div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script>
  // JavaScript to toggle the check/uncheck all checkboxes
  document.getElementById('toggleAllCheckboxes').addEventListener('click', function() {
      // Get all checkboxes with the class 'permission-checkbox'
      const checkboxes = document.querySelectorAll('.permission-checkbox');

      // Determine if all checkboxes are currently checked
      const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);

      // Toggle all checkboxes based on current state
      checkboxes.forEach(checkbox => {
          checkbox.checked = !allChecked;
      });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.master',['title' => 'Set Permissions'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/roles/permissions.blade.php ENDPATH**/ ?>