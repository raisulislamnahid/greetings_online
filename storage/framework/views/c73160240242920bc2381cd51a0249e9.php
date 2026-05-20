
<?php $__env->startSection('content'); ?>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1> 
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dahboard</a></li>
              <li class="breadcrumb-item active">Home</li> 

              
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
        
        <div class="row">
        <div class="col-lg-3 col-6">
        
        <div class="small-box bg-info">
        <div class="inner">
        <h3><?php echo e($package_count); ?></h3>
        <p>Total Packages</p>
        </div>
        <div class="icon">
        <i class="ion ion-bag"></i>
        </div>
        <a href="<?php echo e(url('/admin/package/home-internet')); ?>" class="small-box-footer">View Packages <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        
        <div class="col-lg-3 col-6">
        
        <div class="small-box bg-success">
        <div class="inner">
        <h3><?php echo e(App\Models\Branch::count()); ?></h3>
        <p>Active Branches</p>
        </div>
        <div class="icon">
        <i class="ion ion-stats-bars"></i>
        </div>
        <a href="<?php echo e(url('admin/branches')); ?>" class="small-box-footer">View Branches <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>
        

        
        <div class="col-lg-3 col-6">
        
        <div class="small-box bg-danger">
        <div class="inner">
        <h3><?php echo e(App\Models\Faq::count()); ?></h3>
        <p>Total FAQ</p>
        </div>
        <div class="icon">
        <i class="ion ion-pie-graph"></i>
        </div>
        <a href="<?php echo e(url('admin/faq')); ?>" class="small-box-footer">View FAQ <i class="fas fa-arrow-circle-right"></i></a>
        </div>
        </div>

        <div class="col-lg-3 col-6">
        
          <div class="small-box bg-warning">
          <div class="inner">
          <h3><?php echo e(App\Models\Admin::count()); ?></h3>
          <p>Admin Users</p>
          </div>
          <div class="icon">
          <i class="ion ion-person-add"></i>
          </div>
          <a href="<?php echo e(url('admin/admin-users')); ?>" class="small-box-footer">View Admin Users <i class="fas fa-arrow-circle-right"></i></a>
          </div>
          </div>
        
        </div>

        
        </div>
        </section>


        <div class="content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-12">
    
                <div class="card">
                  <div class="card-header border-0">
                    <h3 class="card-title">Connection Requests (<?php echo e(App\Models\ConnectionRequest::where('view' , 0)->count()); ?>) </h3>
                    <div class="card-tools">
                      <a href="#" class="btn btn-tool btn-sm">
                        <i class="fas fa-bars"></i>
                      </a>
                    </div>
                  </div>
                  <?php if(!empty($pack_requests)): ?>
                  <div class="card-body table-responsive p-0">

                    <table class="table table-striped table-valign-middle">
                      <thead>
                      <tr>
                        <th>Customer Details</th>
                        <th>Location</th>
                        <th>Packages</th>
                        
                      </tr>
                      </thead>
                      <tbody>

                      <?php $__currentLoopData = $pack_requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>

                        <td>
                          <b>Name:</b> <?php echo e($request->name); ?> <br>
                        </td>
                        <td>
                           <?php echo e($request->district); ?> ,
                          <?php echo e($request->thana); ?> ,
                           <?php echo e($request->address); ?> 
                        </td>
                        <td>
                        <?php
                          $package = App\Models\Package::where('id',$request->package_id)->first();
                        ?>

                        <b>Package : </b> <?php echo e($package->name); ?> ,
                        <b>Speed : </b> <?php echo e($package->speed); ?>MBPS ,
                        <b>Price : </b> <?php echo e($request->package_price); ?> Taka

                        </td>
                        <?php if(Auth::guard('admin')->user()->hasPermissionTo('view-homepack-messages')): ?> 
                        <td>
                          <a href="<?php echo e(route('admin.packagereq.details',$request->id)); ?>" class="text-muted">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                        <?php endif; ?>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 

  
 
                      </tbody>
                    </table>

                  </div>
                  <?php else: ?>
                    <h4 >Package Request is empty</h4>
                  <?php endif; ?>
                </div>
                <!-- /.card -->
              </div>              
              <div class="col-lg-6">
    
                <div class="card">
                  <div class="card-header border-0">
                    <h3 class="card-title">Latest Products</h3>
                    <div class="card-tools">
                      <a href="#" class="btn btn-tool btn-sm">
                        <i class="fas fa-bars"></i>
                      </a>
                    </div>
                  </div>
                  <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                      <thead>
                      <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>View</th>
                      </tr>
                      </thead>
                      <tbody>
                      <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td>
                          <img src="<?php echo e(asset('assets/images/products/'.$product->feature_image)); ?>" alt="Product 1" class="img-circle img-size-32 mr-2">
                          <?php echo e($product->title); ?>

                        </td>
                        <td><?php echo e($product->selling_price); ?></td>
                        <td>
                          <?php echo e($product->stock); ?> 
                        </td>
                        <td>
                          <a href="<?php echo e(route('gadget.details',$product->slug)); ?>" target="_blank" class="text-muted">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>  

                      </tbody>
                    </table>
                  </div>
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col-md-6 -->
              <div class="col-lg-6">

    
                <div class="card">
                  <div class="card-header border-0">
                    <h3 class="card-title">Orders</h3>
                    <div class="card-tools">

                      <a href="#" class="btn btn-tool btn-sm">
                        <i class="fas fa-bars"></i>
                      </a>
                    </div>
                  </div>
                  <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                      <thead>
                      <tr>
                        <th>Invoice ID</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                        <th>View</th>
                      </tr>
                      </thead>
                      <tbody>
                      <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td>
                         
                          <?php echo e($order->invoice_id); ?>

                        </td>
                        <td><?php echo e($order->total_qty); ?></td>
                        <td><?php echo e($order->total_cost); ?></td>
                        <td>
                          <a href="<?php echo e(route('orders.orderDetails',$order->invoice_id)); ?>" target="_blank" class="text-muted">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>  

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <!-- /.col-md-6 -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.container-fluid -->
        </div>

    <!-- /.content -->
  </div>
<?php $__env->stopSection(); ?>  
<?php echo $__env->make('layouts.admin.master',['title' => 'Dashboard'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/backend/dashboard.blade.php ENDPATH**/ ?>