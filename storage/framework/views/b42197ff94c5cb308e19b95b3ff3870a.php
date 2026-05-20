

<?php $__env->startSection('title','Request for a connection'); ?>
<?php $__env->startSection('metatag'); ?>
<meta name="title" content="Request for a connection | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Request for a connection | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="<?php echo e(asset('assets/images/seo/homeimage.png')); ?>">

<meta property="og:url" content="<?php echo e(url()->current()); ?>">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Request for a connection | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="<?php echo e(asset('assets/images/seo/homeimage.png')); ?>">

<!-- Twitter -->
<meta name="twitter:card" content="Request for a connection | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Request for a connection | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="twitter:site" content="<?php echo e(url()->current()); ?>">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="<?php echo e(asset('assets/images/seo/homeimage.png')); ?>">
<!-- Twitter - Product (e-commerce) -->
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo e(env('NOCAPTCHA_SITEKEY')); ?>"></script>
<script>
    grecaptcha.ready(function() {
        grecaptcha.execute('<?php echo e(env('NOCAPTCHA_SITEKEY')); ?>', {action: 'submit'}).then(function(token) {
            document.getElementById("recaptchaResponse").value = token;
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Connection Request</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><span>Request</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="contact-one"> <!-- Contact Form Section -->
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col-xl-8">
            <div class="text-center">
                <h6 class="mb-5">Simply fill out the form, select your district and preferred package, and we will call you soon!</h6>
            </div>
            </div>
            <div class="col-xl-8">

                <form class="contact-one__form form-one wow fadeInUp animated" action="<?php echo e(route('submitconnect')); ?>" id="connectionrequest" method="POST"><?php echo csrf_field(); ?>
                    <div class="contact-one__form__bg" style="background-image: url(assets/images/shapes/contact-bg-1.png);"></div> <!-- Form background -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-one__group"> <!-- Form group -->
                                <?php if(!empty(Auth::user()->id)): ?>
                                    <input type="hidden" name="user_id" value="<?php echo e(Auth::user()->id); ?>">
                                <?php endif; ?>
                                <div class="form-one__control form-one__control--full">
                                    <label for="name" >Name <span style="color: red">*</span></label>
                                    <input type="text" name="name" <?php if(!empty(Auth::user()->name)): ?> value="<?php echo e(Auth::user()->name); ?>" <?php endif; ?> placeholder="Name"> <!-- Name input -->
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <label for="email" >Email <span style="color: red">*</span></label>
                                        <input type="email"  <?php if(!empty(Auth::user()->email)): ?> value="<?php echo e(Auth::user()->email); ?>" <?php endif; ?> name="email" placeholder="Email Address"> <!-- Email input -->
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <label for="phone" >Phone <span style="color: red">*</span></label>
                                        <input type="text" <?php if(!empty(Auth::user()->name)): ?> value="<?php echo e(Auth::user()->phone); ?>" <?php endif; ?> name="phone" placeholder="Phone"> <!-- Email input -->
                                    </div>
                                </div>

                                <div class="form-one__control form-one__control--full">
                                    <div class="form-one__control__select">
                                        <label for="package_id" >Packages <span style="color: red">*</span></label>
                                        <div class="dropdown bootstrap-select">
                                            <select class="selectpicker" name="package_id" id="package_id"> <!-- Subject dropdown -->
                                                <option value="0" selected disabled>Select Package</option>
                                                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $cat = App\Models\PackageCategory::where('id',$package->type)->first();
                                                ?>
                                                <?php if(!empty($pack_id)): ?>
                                                    <option value="<?php echo e($package->id); ?>" <?php if($package->id == $pack_id): ?> selected <?php endif; ?> ><?php echo e($cat->name); ?>- <?php echo e($package->speed); ?>MBPS | <?php echo e($package->price); ?> TAKA</option>
                                                <?php else: ?>    
                                                    <option value="<?php echo e($package->id); ?>" ><?php echo e($cat->name); ?>- <?php echo e($package->speed); ?>MBPS | <?php echo e($package->price); ?> TAKA</option>
                                                <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-one__control form-one__control--full"> 
                                    <div class="form-one__control__select">
                                        <label for="district">District</label>
                                        <div class="dropdown bootstrap-select">
                                            <select class="selectpicker" name="district" id="district" aria-label="Default select example">
                                                <option value="">Select District</option>
                                                <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($district->id); ?>" ><?php echo e($district->name); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <div class="form-one__control__select">
                                        <label for="upazila">Upazila/Thana <span style="color: red">*</span></label>
                                        <div class="dropdown bootstrap-select">
                                            <select class="selectpicker" name="upazila" id="upazila" aria-label="Default select example">
                                                <option value="">Select Upazila/Thana</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-one__control form-one__control--full">
                                    <label for="address" >Address<span style="color: red">*</span> </label>
                                    <textarea name="address" id="address" placeholder="Write Your Full Address"></textarea>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <div class="g-recaptcha" name="recaptcha" data-sitekey="<?php echo e(env('GOOGLE_RECAPTCHA_KEY')); ?>" data-callback="enableSubmit"></div>
                                    <?php if($errors->has('g-recaptcha-response')): ?>
                                        <span class="text-danger"><?php echo e($errors->first('g-recaptcha-response')); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" class="ienet-btn"> <!-- Submit button -->
                                        <span>Submit<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-xl-8">
            <div class="mt-5 text-center">
                <h6 class="mb-3">Start Your Digital Journey with Dhaka Fiber Net Ltd.</h6>
                <p class="text-muted">
                    Experience the ultimate speed and reliability with Dhaka's most trusted Internet Service Provider. 
                    Whether you need a stable connection for your <strong>home , office, seamless 4K streaming, or high-speed corporate networking</strong>, 
                    Dhaka Fiber Net Ltd. ensures zero buffering and maximum uptime.
                </p>
            </div>
        </div>
        </div>
        
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/additional-methods.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/form-validation.js')); ?>"></script>
<script>
    $(document).ready(function(){
        // Initialize Bootstrap Selectpicker
        $('.selectpicker').selectpicker();
    
        $(document).on('change', '#district', function() {
            let district_id = $(this).val();
    
            // Hide and reset Upazila dropdown on change
            $('#upazila').hide().html('<option value="">Select Upazila/Thana</option>');
            $('.selectpicker').selectpicker('refresh');  // Refresh the selectpicker
    
            if (district_id) {
                // Show the Upazila dropdown while loading data
                $.ajax({
                    method: 'get',
                    url: "<?php echo e(url('api/upazilas/')); ?>/" + district_id,
                    dataType: "json",
                    success: function(res) {
                        if (res.status == 'success') {
                            let all_options = "<option value=''>Select Upazila/Thana</option>";
                            let all_upazilas = res.upazilas;
                            
                            if (all_upazilas.length > 0) {
                                $.each(all_upazilas, function(index, value) {
                                    all_options += "<option value='" + value.name + "'>" + value.name + "</option>";
                                });
                            } else {
                                all_options += "<option value=''>No Upazilas found</option>";
                            }
    

                            $("#upazila").html(all_options);

                            $('.selectpicker').selectpicker('refresh');

                            $("#upazila").show();
                        }
                    },
                    error: function(xhr, status, error) {

                        alert("Error: " + error);
                    }
                });
            } else {
                // If no district selected, hide the Upazila dropdown
                $('#upazila').hide();
                $('.selectpicker').selectpicker('refresh');  // Refresh the selectpicker
            }
        });
    });
    </script>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/request/connection.blade.php ENDPATH**/ ?>