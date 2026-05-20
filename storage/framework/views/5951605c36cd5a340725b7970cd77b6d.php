
<?php $__env->startSection('content'); ?>
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Permission</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('roles.index')); ?>">Permission</a></li>
              <li class="breadcrumb-item active">Create Permission</li>
              <li class="breadcrumb-item active"> <a href="<?php echo e(URL::previous()); ?>" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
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
              <h3 class="card-title">Create permission</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="<?php echo e(route('permissions.store')); ?>" method="POST"><?php echo csrf_field(); ?>
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="menu_id">Permission Menu</label>
                    <select name="menu_id" id="menu_id" class="form-control">
                      <option value="" disabled selected>Select Menu</option>
                      <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($menu->id); ?>" <?php if(Session::get("menu_id") == $menu->id): ?> selected <?php endif; ?>  ><?php echo e($menu->name); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>
                  </div>

                  <div class="form-group col-md-12">
                    <label for="name">permission Name</label>
                    <input type="text" id="name" name="name" class="form-control">
                  </div>
                  

                </div>

                <div class="row">
                  <div class="col-12">
                    <a href="<?php echo e(url('admin/permissions')); ?>" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Create Permission" class="btn btn-success float-right">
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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<!-- jquery-validation -->
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/additional-methods.min.js')); ?>"></script>
<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#quickForm').validate({
        rules: {
          name: {
            required: true,
          },
        },
        messages: {
          name: {
            required: "Please enter a Blog category name here",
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin.master',['title' => 'Create Permission'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/roles/permissions/create.blade.php ENDPATH**/ ?>