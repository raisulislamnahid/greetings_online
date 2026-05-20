<?php $__env->startSection('style'); ?>
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="content-wrapper" style="min-height: 1302.12px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Home Packages</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('packages.index')); ?>">Packages</a></li>
              <li class="breadcrumb-item active"> <a href="<?php echo e(URL::previous()); ?>" class="btn  btn-success btn-sm"> <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back</a> </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Home Internet Packages</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">

                <div class="row">
                    <div class="col-sm-12">
                        <a href="<?php echo e(route('packages.create')); ?>" class="btn btn-secondary buttons-copy buttons-html5"><span>Create New Package</span></a>
                        <a href="<?php echo e(route('admin.syncPackages')); ?>" class="btn btn-primary buttons-copy buttons-html5"><span>Sync Packages</span></a>
                        
                    <table id="example1" class="table table-bordered table-striped dataTable dtr-inline" aria-describedby="example1_info">
                  <thead>
                  <tr>
                    <th class=" " >SL</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Package Name</th>
                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Speed</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Price</th>
                    
                    
                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Add. Info</th>                    
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">OTT's</th>
                    <th>Status</th>
                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $i =1;
                    ?>
                  <?php $__currentLoopData = $homepackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr class="">
                    <td><?php echo e($i++); ?></td>
                    <td class="dtr-control sorting_1" tabindex="0"><?php echo e($package->name); ?></td>
                    
                    <td><?php echo e($package->speed); ?></td>
                    <td><?php echo e($package->price); ?></td>
                    
                    
                    
                    <td>
                        <ul>
                        <?php
                          $infos = explode('.', $package->additional_info);
                        ?>
                        <?php $__currentLoopData = $infos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if(trim($info) != ''): ?>
                            <li><?php echo e(trim($info)); ?></li>
                          <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                      </ul>
                    </td>
                    <td>
                        <?php
                            $ottIds = explode(',', $package->ottes);
                            $ottes = DB::table('ott_platforms')->whereIn('id', $ottIds)->get();
                        ?>


                        <ul>
                          <?php $__currentLoopData = $ottes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <img src="<?php echo e(asset('assets/images/otts/' . $item->logo)); ?>" alt="" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px; border:1px solid #000;" title="<?php echo e($item->name); ?>" >
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                    </td>
                    <td>
                          <div class="custom-control custom-switch">
                            <input  name="status" onclick="satusActiveDeactive('packages', <?php echo e($package->id); ?>)"  type="checkbox" <?php echo e(($package->status == 1) ? 'checked' : ''); ?>  type="checkbox" class="custom-control-input" id="status<?php echo e($package->id); ?>">
                            <label style="padding: 5px 12px" class="custom-control-label" for="status<?php echo e($package->id); ?>"></label>
                      
                          </div>
    
                        </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="<?php echo e(route('packages.edit',$package->id)); ?>" class="btn btn-primary"><i class="fas fa-pencil-alt"></i></a>
                        <a href="<?php echo e(url('package/home-internet')); ?>" target="_blank" class="btn btn-danger"><i class="fas fa-eye"></i></a>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                
                  </tbody>
                  <tfoot>
                    <tr>
                      <th class=" " >SL</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Package Name</th>
                      
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column ascending">Speed</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Engine version: activate to sort column ascending">Price</th>
                      
                      
                      
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Add. Info</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">OTT's</th>
                      <th>Status</th>
                      <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="CSS grade: activate to sort column ascending">Action</th>
                      
                      </tr>
                  </tfoot>
                </table>
              
              </div></div>
            
            
            </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

  <?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?> 
<script src="<?php echo e(asset('assets/admin/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js')); ?>"></script>
  <!-- DataTables -->
  <script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.master',['title' => 'Our Home Internet Packages'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/packages/homeinternet.blade.php ENDPATH**/ ?>