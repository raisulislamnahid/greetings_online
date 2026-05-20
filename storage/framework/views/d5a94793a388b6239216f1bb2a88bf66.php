
<?php $__env->startSection('content'); ?>
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Category</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('packages.index')); ?>">Packages</a></li>
              <li class="breadcrumb-item"><a href="<?php echo e(route('blog.cathome')); ?>">Categories</a></li>
              <li class="breadcrumb-item active">Create Category</li>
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
              <h3 class="card-title">Create New Category</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="<?php echo e(route('packages.catsave')); ?>" method="POST"><?php echo csrf_field(); ?>
              <div class="card-body row" style="display: block;">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label for="name">Category Name</label>
                    <input type="text" id="name" name="name" class="form-control">
                  </div>
                  <div class="form-group col-md-12">
                    <label for="slug">Category Slug</label>
                    <input type="text" id="slug" name="slug" class="form-control">
                  </div>
                  

                </div>

                <div class="row">
                  <div class="col-12">
                    <a href="<?php echo e(route('packages.cathome')); ?>" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Create new Category" class="btn btn-success float-right">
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

<?php echo $__env->make('layouts.admin.master',['title' => 'Create New Admin'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/packages/cats/catcreate.blade.php ENDPATH**/ ?>