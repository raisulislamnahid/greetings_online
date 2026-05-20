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
            <h1>Edit Package</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('packages.index')); ?>">Packages</a></li>
              <li class="breadcrumb-item active">Edit Package</li>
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
              <h3 class="card-title">Edit Package</h3>
            </div>
            <form id="quickForm" novalidate="novalidate" action="<?php echo e(URL::to('admin/packages',$data->id)); ?>" method="POST" enctype="multipart/form-data">        
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="card-body row" style="display: block;">
                <div class="form-group">
                  <label for="type">Connection Type</label>
                  <select id="type" name="type" class="form-control custom-select">
                    <option selected="" disabled="">Select Connection Type</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if($category->id == $data->type): ?> selected <?php endif; ?>><?php echo e($category->name); ?></option>  
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
                  <div class="form-group ">
                    <label for="name">Package Name</label>
                    <input type="text" id="name" name="name" value="<?php echo e($data->name); ?>" class="form-control">
                  </div>
                  <div class="form-group ">
                    <label for="speed">Speed</label>
                    <input type="text" id="speed" name="speed" value="<?php echo e($data->speed); ?>" class="form-control">
                  </div>                  
                  <div class="form-group ">
                    <label for="price">Price</label>
                    <input type="text" id="price" name="price" value="<?php echo e($data->price); ?>" class="form-control">
                  </div>
                  <div class="form-group ">
                    <div class="row">
                      <div class="form-group  col-md-4">
                        <label for="speed_mode">Speed Mode</label>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="Shared" value="1" <?php if($data->speed_mode == 1): ?> checked <?php endif; ?> name="speed_mode">
                          <label for="Shared" class="custom-control-label">Shared</label>
                        </div>
                      </div>
                      <div class="form-group  col-md-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" id="Dedicated " value="2" <?php if($data->speed_mode == 2): ?> checked <?php endif; ?> name="speed_mode" >
                          <label for="Dedicated " class="custom-control-label">Dedicated</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  
                  <div class="form-group ">
                    <label for="connection_media">Connection Media</label>
                    <input type="text" id="connection_media" name="connection_media" value="<?php echo e($data->connection_media); ?>" class="form-control">
                  </div>


                  
                  <div class="form-group">
                      <label for="ottes">Include Ott</label>
                      <select id="ott-select-field" data-placeholder="Choose anything" multiple name="ottes[]" class="form-control">
                          <?php $__currentLoopData = $otts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ott): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($ott->id); ?>" 
                              <?php if(in_array($ott->id, explode(',', $data->ottes))): ?> selected <?php endif; ?>>
                              <img src="<?php echo e(asset('assets/images/otts/'.$ott->logo)); ?>" width="30px;" alt=""> <?php echo e($ott->name); ?>

                          </option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>  
                      </select>
                  </div>

                  <div class="form-group ">
                    <label for="connection_charge">Connection Charge</label>
                    <input type="text" id="connection_charge" name="connection_charge" value="<?php echo e($data->connection_charge); ?>" class="form-control">
                  </div>
                  <div class="form-group ">
                    <label for="additional_info">Additional Information</label>
                    <textarea name="additional_info" id="additional_info" cols="30" rows="5" class="form-control" ><?php echo e($data->additional_info); ?></textarea>
                  </div>
                  <div class="form-group ">
                    <label for="availablity">Availablity</label>
                    
                    <select id="multiple-select-field" data-placeholder="Choose anything" multiple name="availablity[]"  class="form-control">
                      
                      <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($branch->name); ?>" <?php if($branch->name == $data->availablity): ?> selected <?php endif; ?>><?php echo e($branch->name); ?></option>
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
                    <input type="submit" value="Update Package" class="btn btn-success float-right">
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
    $( '#ott-select-field' ).select2( {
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
          name: {
            required: true,
          },
          speed: {
            required: true,
          },
          price: {
            required: true,
          },
          role: {
            required: true,
          },
        },
        messages: {
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter a phone number",
            email: "Please enter a valid phone number"
          },
          
          password: {
            required: "Please provide a password",
            minlength: "Your password must be at least 5 characters long"
          },
          terms: "Please accept our terms"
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

<?php echo $__env->make('layouts.admin.master',['title' => 'Edit Package'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/packages/packedit.blade.php ENDPATH**/ ?>