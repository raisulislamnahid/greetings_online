<?php
    $cache_duration = 60 * 24; 
    // $about_pages = Cache::remember('about_pages', $cache_duration, function () {
    //     return App\Models\AboutPage::orderBy('id')->get();
    // });
    // $services = Cache::remember('services', $cache_duration, function () {
    //     return App\Models\Service::orderBy('id')->get();
    // });
     $packages = Cache::remember('packages', $cache_duration, function () {
         return App\Models\PackageCategory::orderBy('id')->get();
    });
    // $product_cats = Cache::remember('product_cats', $cache_duration, function () {
    //     return App\Models\ProductCategory::whereNull('parent_id')->orderBy('id')->get();
    // });
?>

<style>
/* Language Switcher Styles */
.main-header__language {
    margin-right: 0px;
    margin-left: 15px;
}

.language-switcher {
    position: relative;
    display: inline-block;
    z-index: 999;
}

.language-switcher__current {
    background: transparent;
    border: none;
    color: #000;
    display: flex;
    align-items: center;
    padding: 5px 10px;
    cursor: pointer;
    font-size: 14px;
}

.language-switcher__flag {
    margin-right: 5px;
    display: inline-block;
}

.language-switcher__arrow {
    margin-left: 5px;
    font-size: 10px;
    transition: transform 0.3s ease;
}

.language-switcher:hover .language-switcher__arrow {
    transform: rotate(180deg);
}

.language-switcher__dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: #fff;
    min-width: 120px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-radius: 4px;
    padding: 5px 0;
    margin: 0;
    list-style: none;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

.language-switcher:hover .language-switcher__dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.language-switcher__option {
    display: flex;
    align-items: center;
    padding: 8px 15px;
    color: #333;
    text-decoration: none;
    transition: all 0.2s ease;
}

.language-switcher__option:hover {
    background: #f5f5f5;
    color: var(--thm-primary);
}
.notification-dropdown {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    z-index: 1000;
    background-color: #fff;
    border: 1px solid #ddd;
    width: 280px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    border-radius: 6px;
    padding: 5px 0;
    max-height: 300px;
    overflow-y: auto;
}

.notification-dropdown.show {
    display: block;
}

.notification-icon {
    position: relative;
    font-size: 20px;
    color: #E8B907;
    cursor: pointer;
}

.notification-count {
    position: absolute;
    top: -5px;
    right: -10px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    border-radius: 50%;
    padding: 2px 6px;
    line-height: 1;
}
.notification-dropdown {
    width: 250px;
    max-height: 300px;
    overflow-y: auto;
    font-size: 14px;
}

.notification-dropdown .dropdown-header {
    font-weight: bold;
    padding: 10px 15px;
    background-color: #f8f9fa;
}
.notification-dropdown .dropdown-item {
    padding: 8px 15px;
    white-space: normal;
    line-height: 1.4;
}
/* Main Container */

/* .ipv6-text {
  color: transparent; 
  background: linear-gradient(
    90deg,
    rgba(238, 73, 8, 0) 40%,
    rgba(255, 255, 255, 0.8) 50%,
    rgba(199, 8, 8, 0) 60%
  );
  background-size: 200% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: #5C8C38; 
  display: inline-block;
  animation: shine 3s linear infinite;
  padding: 2px 5px;
  border-radius: 3px;
  transition: animation-duration 0.3s ease;
}

@keyframes shine {
  0% {
    background-position: 100%;
  }
  100% {
    background-position: -100%;
  }
} */
.ipv6-text {
  position: relative;
  color: #4CAF50;
  display: inline-block;
  overflow: hidden;
}

.ipv6-text::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    110deg,
    rgba(255, 255, 255, 0) 40%,
    rgba(255, 255, 255, 0.8) 50%,
    rgba(255, 255, 255, 0) 60%
  );
  
  animation: shine 5s linear infinite;
}

@keyframes shine {
  0% {
    left: -100%;
  }
  50% {
    left: 100%;
  }
  100% {
    left: 100%;
  }
}

.ipv6-text.disabled {
  animation: none;
}

.ipv6-text:hover {
  animation-duration: 2s;
}

</style>

        <div class="topbar-one">
            <div class="container-fluid">
                <div class="topbar-one__inner">
                    <ul class="list-unstyled topbar-one__info">
                        <li class="topbar-one__info__item">
                            <span class="topbar-one__info__icon"><i class="icon-telephone"></i></span>
                            24/7 Call : 01741636674
                        </li>
                        
                        
                    </ul><!-- /.list-unstyled topbar-one__info -->
                    <div class="topbar-one__right">

                        <ul class="list-unstyled topbar-one__info">
                            <li class="topbar-one__info__item">
                                
                                <a href="<?php echo e(asset('assets/BTRC Approved Tarrif-Dhaka Fiber Net Ltd.pdf')); ?>" target="_blank">BTRC Approved Tariff</a>
                            </li>
                        </ul><!-- /.list-unstyled topbar-one__info -->
                    </div><!-- /.topbar-one__right -->
                </div><!-- /.topbar-one__inner -->
            </div><!-- /.container-fluid -->
        </div><!-- /.topbar-one -->

<header class="main-header main-header--three sticky-header sticky-header--normal">

    <div class="container-fluid">
        <div class="main-header__inner">
            <div class="main-header__logo">
                <a href="<?php echo e(url('/')); ?>">
                    <img src="<?php echo e(asset('assets/images/logo/logo.png')); ?>" alt="Dhaka fiber net ltd" height="60">
                </a>
            </div>

            

            <nav class="main-header__nav main-menu">
                <ul class="main-menu__list">

                    
                     

                    <li>
                        <a href="<?php echo e(url('/')); ?>">
                            <i class="fa fa-home" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(url('/package/home-internet')); ?>">Home Internet</a>
                    </li>
                    
                    <li>
                        <a href="<?php echo e(url('/package/corporate-services')); ?>">Corporate Services</a>
                    </li>
                    <li>
                        <a href="<?php echo e(url('/branches')); ?>">Coverage</a>
                    </li>
                    <li>
                        <a href="<?php echo e(url('/pay-bill')); ?>">Bill Pay</a>
                    </li>
                    <li class="dropdown">
                        <a href="#"><?php echo e(__('menu.about')); ?></a>
                        <ul>
                            <li><a href="<?php echo e(route('aboutpage.about')); ?>"><?php echo e(__('menu.about')); ?></a></li>
                            <li><a href="<?php echo e(url('/corporate-clients')); ?>">Our Clients</a></li>
                            <li><a href="<?php echo e(route('aboutpage.boarddirectors')); ?>"><?php echo e(__('menu.bord_director')); ?></a></li>
                            <li><a href="<?php echo e(route('aboutpage.chairmanLetter')); ?>">Chaiman Message</a></li>
                        </ul>
                    </li>                    
                    
                    
                    
                    
                    <li>
                        <a href="<?php echo e(url('/career')); ?>">Career</a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('contact.office')); ?>"><?php echo e(__('menu.contact')); ?></a>
                    </li>
                </ul>
            </nav>
            <div class="main-header__right">

                <div class="mobile-nav__btn mobile-nav__toggler">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>


                <!--
                <div class="main-header__call">
                    <div class="main-header__call__icon"><span class="icon-telephone"></span></div>
                    
                    <a class="main-header__call__text" href="tel:09611688988">09611688988</a>
                </div> /.info -->
                                
                

                <?php if(Auth::check()): ?>
                    <div class="main-header__notification">
                        <a href="#" id="notificationToggle" class="notification-icon" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            
                        </a>
                    <?php
                    function displayExpirationWarning($client_id) {
                        $uid = rand(111111, 999999);
                        $tokenCurl = curl_init();
                        curl_setopt_array($tokenCurl, [
                            CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_HTTPHEADER => [
                                'username: DHAKAFIBERNET',
                                'password: D@1ha9KfB5eRm3',
                            ],
                            CURLOPT_POSTFIELDS => [
                                'app_key'    => '2je9aum2gscng80lpur07me6v2',
                                'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                'com_id'     => '1',
                                'uid'        => $uid,
                            ],
                        ]);

                        $tokenResponse = curl_exec($tokenCurl);
                        if (curl_errno($tokenCurl)) {
                            Log::error('CURL Error: ' . curl_error($tokenCurl));
                            return false;
                        }
                        curl_close($tokenCurl);

                        $tokenData = json_decode($tokenResponse, true);
                        $bearerToken = $tokenData['data']['token'] ?? null;

                        if (!$bearerToken) {
                            Log::error('Bearer Token Error: ' . $tokenResponse);
                            return false;
                        }

                        // Step 2: Authenticate User
                        $userCurl = curl_init();
                        curl_setopt_array($userCurl, [
                            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_info',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_HTTPHEADER => [
                                'Authorization: Bearer ' . $bearerToken,
                            ],
                            CURLOPT_POSTFIELDS => [
                                'uid'       => $uid,
                                'client_id' => $client_id
                            ],
                        ]);

                        $userResponse = curl_exec($userCurl);
                        if (curl_errno($userCurl)) {
                            Log::error('CURL Error: ' . curl_error($userCurl));
                            return false;
                        }
                        curl_close($userCurl);
                        
                        $userData = json_decode($userResponse, true);
                        
                        if (!empty($userData['data'][0]['expiration'])) {
                            $expirationDate = strtotime($userData['data'][0]['expiration']);
                            $currentDate = time();
                            $daysLeft = floor(($expirationDate - $currentDate) / (60 * 60 * 24));
                            
                            if ($daysLeft <= 5 && $daysLeft >= 0) {
                                return [
                                    'days_left' => $daysLeft,
                                    'expiration_date' => date('d F Y', $expirationDate)
                                ];
                            }
                        }
                        
                        return false;
                    }

                    $client_id = Session::get('client_id');
                    $expirationWarning = displayExpirationWarning($client_id);
                    ?>
                        <ul class="notification-dropdown" id="notificationDropdown">
                            <li class="dropdown-header">Notifications</li>
                            <?php if($expirationWarning): ?>
                                <li><a class="dropdown-item" href="#">📢 Your package Expire in <?php echo e($expirationWarning['days_left']); ?> days at <?php echo e($expirationWarning['expiration_date']); ?></a></li>
                            <?php endif; ?>
                            
                            
                            
                            
                            
                            
                            
                            
                            
                        </ul>
                    </div>

                <?php endif; ?>

                <a href="<?php echo e(route('shop.cart')); ?>" class="main-header__cart" id="cartIcon">
                    <i class="icon-cart" aria-hidden="true"></i>
                    <span class="sr-only">Cart</span>
                    <span id="cartCount" class="cart-count pt-0">0</span> 
                </a>
              

                

                <?php if(Auth::check()): ?>
                    <div class="main-header__user-menu dropdown">
                        <a href="#" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" class="main-header__toggler"  >
                            <img src="<?php echo e(Auth::user()->picture ? asset('assets/images/user/' . Auth::user()->picture) : asset('assets/images/avatar-user.png')); ?>" 
                                alt="Profile Picture" 
                                style="height:40px; width:40px; border-radius:50%;" 
                                title="<?php echo e(Auth::user()->name); ?>">
                        </a>                        


                        
                        
                        <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?php echo e(route('user.dashboard')); ?>"><i class="fas fa-home me-2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('user.profile')); ?>"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('user.orders')); ?>"><i class="fas fa-box me-2"></i> My Orders</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('user.changepass')); ?>"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo e(route('logout')); ?>"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a></li>
                        </ul>
                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                            <?php echo csrf_field(); ?>
                        </form>
                    </div>
                    <a href="#" class="main-header__dot" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 10px 10px; margin-left:16px; font-size: 18px;color:#1C3F22;">
                        <i class="fas fa-ellipsis-v"></i>
                    </a>
                    

                <?php else: ?>
                    <a href="<?php echo e(route('user.selfcare')); ?>" class="ienet-btn">
                        <span style="text-transform: none!important;" >Self Care</span>
                    </a>
                <?php endif; ?>



            </div>
        </div>
    </div>

    
</header>



<script>
    $(document).ready(function() {
        // Fetch cart count on page load
        updateCartCount();

        function updateCartCount() {
            $.ajax({
                url: '<?php echo e(url("/cart/count")); ?>',
                type: 'GET',
                success: function(response) {
                    $('#cartCount').text(response.cart_count);
                }
            });
        }

    });
</script>
<script>
    // Google Translate Functionality
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,fr,es,de',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }
    
    // Load Google Translate API
    function loadGoogleTranslate() {
        var script = document.createElement('script');
        script.src = '//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        document.body.appendChild(script);
    }
    
    // Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        loadGoogleTranslate();
        
        // Language switcher click handler
        document.querySelectorAll('.language-switcher__option').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = this.getAttribute('href');
            });
        });
    });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const bell = document.getElementById('notificationToggle');
        const dropdown = document.getElementById('notificationDropdown');

        document.addEventListener('click', function (event) {
            // Close if clicking outside
            if (!bell.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        bell.addEventListener('click', function (e) {
            e.preventDefault();
            dropdown.classList.toggle('show');
        });
    });
</script>
<?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/layouts/web/header.blade.php ENDPATH**/ ?>