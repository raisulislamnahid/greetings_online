<?php $__env->startSection('style'); ?>
<!-- Styles -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<!-- Or for RTL support -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper" style="min-height: 1345.31px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create New Package</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('packages.index')); ?>">Packages</a></li>
              <li class="breadcrumb-item active">Create Package</li>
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
              <h3 class="card-title">Create New Package</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="<?php echo e(route('packages.store')); ?>" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
              <div class="card-body row" style="display: block;">
                
                <div class="form-group">
                  <label for="type">Connection Type</label>
                  <select id="type" name="type" class="form-control custom-select">
                    <option selected="" disabled="">Select Connection Type</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>

                  <div class="form-group ">
                    <label for="name">Package Name</label>
                    <input type="text" id="name" name="name" class="form-control">
                  </div>
                  <div class="form-group ">
                    <label for="speed">Speed</label>
                    <input type="text" id="speed" name="speed" class="form-control">
                  </div>                  
                  <div class="form-group ">
                    <label for="price">Price</label>
                    <input type="text" id="price" name="price" class="form-control">
                  </div>
                  <div class="form-group ">
                    <div class="row">
                      <div class="form-group  col-md-4">
                        <label for="speed_mode">Speed Mode</label>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="Shared" value="1" name="speed_mode">
                          <label for="Shared" class="custom-control-label">Shared</label>
                        </div>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="Dedicated " value="2" name="speed_mode" >
                          <label for="Dedicated " class="custom-control-label">Dedicated</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group ">
                    <label for="connection_media">Connection Media</label>
                    <input type="text" id="connection_media" name="connection_media" class="form-control">
                  </div>
                  
                  <div class="form-group ">
                    <label for="connection_charge">Connection Charge</label>
                    <input type="text" id="connection_charge" name="connection_charge" class="form-control">
                  </div>
                  <div class="form-group ">
                    <label for="availablity">Availablity</label>
                    
                    <select id="multiple-select-field" data-placeholder="Choose anything" multiple name="availablity[]"  class="form-control">
                      
                      <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      

                    </select>
                  </div>
                  <div class="form-group ">
                    <label for="image">Icon</label>

                    <input type="file" id="image" name="image" class="form-control">
                  </div>
                  

                <div class="row">
                  <div class="col-12">
                    <a href="<?php echo e(route('packages.index')); ?>" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Create new Package" class="btn btn-success float-right">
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
<!-- Scripts -->

<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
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
    $( '#multiple-select-field' ).select2( {
    theme: "bootstrap-5",
    width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
    placeholder: $( this ).data( 'placeholder' ),
    closeOnSelect: false,
    } );
      $('#quickForm').validate({
        rules: {
          type: {
            required: true,
          },           
          package_id: {
            required: true,
          },          
          name: {
            required: true,
          },
          speed: {
            required: true,
          },          
          speed_mode: {
            required: true,
          },
          price: {
            required: true,
          },          
          connection_media: {
            required: true,
          },          
          connection_charge: {
            required: true,
          },
        },
        messages: {
          package_id: {
            required: "Please Select a Package ID By ERP",
          },          
          type: {
            required: "Please Select type of wifi",
          },
          name: {
            required: "Please insert a unique package name",
          },
          speed: {
            name: "Please insert a speed/mpbs for this pack",
          },          
          speed_mode: {
            name: "Please insert  speed mode",
          },
          price: {
            name: "Please set a price",
          },
          connection_media: {
            name: "Please insert connection media",
          },          
          connection_charge: {
            name: "Please insert connection charge",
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

<?php echo $__env->make('layouts.admin.master',['title' => 'Create New Package'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/packages/packcreate.blade.php ENDPATH**/ ?>