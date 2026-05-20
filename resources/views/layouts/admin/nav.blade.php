@php
  $faqcats = App\Models\FaqCategory::orderBy('id','asc')->get();
  $hasRolePermission = Auth::guard('admin')->user()->can('role-view');
  $hasPermissionPermission = Auth::guard('admin')->user()->can('permission-view');
  $hasAnyPermission = $hasRolePermission || $hasPermissionPermission;
  $hasRoles = Auth::guard('admin')->user()->roles->isNotEmpty();
@endphp
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
      <img src="{{ asset('assets/images/logo/GIF_140x72.gif') }}" alt="Dhaka Fiber Net" class="brand-image " style="opacity: .8">
      <span class="brand-text font-weight-light">.</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('assets/images/adminimage/'.Auth::guard('admin')->user()->image) }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{ route('admin.profile',Auth::guard('admin')->user()->id) }}" class="d-block">{{ Auth::guard('admin')->user()->first_name }}</a>
        </div>
      </div>



      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'hidden'  }} ">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                
              </p>
            </a>
          </li>
 
          @php
          $hasAboutPermissions = Auth::guard('admin')->user()->hasAnyPermission([
              'about-us-view', 'board-of-director-view', 'team-member-view' ,'department-view'
          ]);
          @endphp
          @if ($hasAboutPermissions)
          <li class="nav-header">MENUS</li>   
          <li class="nav-item {{ request()->routeIs('about.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('about.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-sort-amount-up"></i>
              <p>
                About Us
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              @if (Auth::guard('admin')->user()->hasPermissionTo('about-us-view')) 
                <li class="nav-item">
                  <a href="{{ route('about.list') }}" class="nav-link {{ request()->routeIs('about.list') ? 'active' : 'hidden'  }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>About Pages</p>
                  </a>
                </li>
              @endif


              @if (Auth::guard('admin')->user()->hasPermissionTo('board-of-director-view')) 
              <li class="nav-item">
                <a href="{{ route('about.director') }}" class="nav-link {{ request()->routeIs('about.director') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Board of Directors</p>
                </a>
              </li> 
              @endif

              @if (Auth::guard('admin')->user()->hasPermissionTo('team-member-view')) 
                <li class="nav-item">
                  <a href="{{ route('about.ourteam') }}" class="nav-link {{ request()->routeIs('about.ourteam') ? 'active' : 'hidden'  }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Our Team</p>
                  </a>
                </li>   
              @endif
              @if (Auth::guard('admin')->user()->hasPermissionTo('department-view')) 
              <li class="nav-item">
                <a href="{{ route('about.departments') }}" class="nav-link {{ request()->routeIs('about.departments') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Departments</p>
                </a>
              </li>
              @endif
              <li class="nav-item">
                <a href="{{ route('client.list') }}" class="nav-link {{ request()->routeIs('client.list') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Clients</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('patner.list') }}" class="nav-link {{ request()->routeIs('patner.list') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Patners</p>
                </a>
              </li>

            </ul>
          </li> 
          @endif
          @php
          $hasInternetPermissions = Auth::guard('admin')->user()->hasAnyPermission([
              'home-view-packages', 'corporate-view-packages', 'package-category-view'
          ]);
          @endphp
          @if ($hasInternetPermissions)
          <li class="nav-item {{ request()->routeIs('packages.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('packages.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-wifi"></i>
              <p>
                Internet Service
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              @if (Auth::guard('admin')->user()->hasPermissionTo('home-view-packages')) 
              <li class="nav-item">
                <a href="{{ route('packages.homeInternet') }}" class="nav-link {{ request()->routeIs('packages.homeInternet') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Home Internet</p>
                </a>
              </li>
              @endif

              @if (Auth::guard('admin')->user()->hasPermissionTo('corporate-view-packages')) 
              <li class="nav-item">
                <a href="{{ route('packages.corporateInternet') }}" class="nav-link {{ request()->routeIs('packages.corporateInternet') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Corporate Internet</p>
                </a>
              </li>
              @endif 
              @if (Auth::guard('admin')->user()->hasPermissionTo('package-category-view')) 
              <li class="nav-item">
                <a href="{{ route('packages.cathome') }}" class="nav-link {{ request()->routeIs('packages.cathome') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Category</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('packages.ottshome') }}" class="nav-link {{ request()->routeIs('packages.ottshome') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>OTT List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('packages.grouphome') }}" class="nav-link {{ request()->routeIs('packages.grouphome') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Package type</p>
                </a>
              </li>
              
              @endif
            </ul>
          </li>    
          @endif      
          @if (Auth::guard('admin')->user()->hasPermissionTo('branch-view')) 
          <li class="nav-item">
            <a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-building"></i>
              <p>
                Branches 
              </p>
            </a>
          </li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('solution-view')) 
          <li class="nav-item">
            <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.index') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-server"></i>
              <p>
                Services 
              </p>
            </a>
          </li>
          @endif

          @if (Auth::guard('admin')->user()->hasPermissionTo('blog-view')) 
          <li class="nav-item {{ request()->routeIs('blog.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-rss"></i>
              <p>
                Blog
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.index') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Blogs</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('blog.cathome') }}" class="nav-link {{ request()->routeIs('blog.cathome') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Category</p>
                </a>
              </li>
            </ul>
          </li>          
          @endif
          
          @if (Auth::guard('admin')->user()->hasPermissionTo('faq-view')) 
          <li class="nav-item {{ request()->routeIs('faq.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('faq.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>
                FAQ
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('faq.index') }}" class="nav-link {{ request()->routeIs('faq.index') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Faq's</p>
                </a>
              </li>              
              {{-- <li class="nav-item">
                <a href="{{ route('faq.bycats') }}" class="nav-link {{ request()->routeIs('faq.index') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Arrange By</p>
                </a>
              </li> --}}
              {{-- <li class="nav-item menu-is-opening menu-open">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    Arrange By
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview" style="display: block;">
                  @foreach ($faqcats as $faqcat)
                  <li class="nav-item">
                    <a href="{{ route('faq.bycats',$faqcat->slug) }}" class="nav-link">
                      <i class="far fa-dot-circle nav-icon"></i>
                      <p>{{ $faqcat->name }}</p>
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li> --}}
              <li class="nav-item">
                <a href="{{ route('faq.cathome') }}" class="nav-link {{ request()->routeIs('faq.cathome') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Category</p>
                </a>
              </li>
            </ul>
          </li>
          @endif 

          @if (Auth::guard('admin')->user()->hasPermissionTo('product-view')) 
          <li class="nav-header">PRODUCTS</li>   
          <li class="nav-item {{ request()->routeIs('products.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('products.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-store"></i> 
              <p>
                Products
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('products.home') }}" class="nav-link {{ request()->routeIs('products.home') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Products</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('products.create') }}" class="nav-link {{ request()->routeIs('products.create') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Create Product</p>
                </a>
              </li>
            </ul>
          </li>          
          <li class="nav-item {{ request()->routeIs('product.category.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('products.category.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-store"></i> 
              <p>
                Categories
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('product.category.home') }}" class="nav-link {{ request()->routeIs('product.category.home') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('product.subcat.home') }}" class="nav-link {{ request()->routeIs('product.subcat.home') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Sub Category</p>
                </a>
              </li>
            </ul>
          </li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('order-view')) 
          <li class="nav-header">ORDERS</li>   
          <li class="nav-item {{ request()->routeIs('orders.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-store"></i> 
              <p>
                Orders
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('orders.home') }}" class="nav-link {{ request()->routeIs('orders.home') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>All Orders</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('orders.pendding') }}" class="nav-link {{ request()->routeIs('orders.pendding') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pending Orders</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('products.create') }}" class="nav-link {{ request()->routeIs('products.create') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Complete Orders</p>
                </a>
              </li>
              
            </ul>
          </li>  
          @endif 
          @if (Auth::guard('admin')->user()->hasPermissionTo('user-view')) 
          <li class="nav-header">Users</li> 
          <li class="nav-item {{ request()->routeIs('customer.*') ? 'active' : 'hidden'  }}">
            <a href="{{ route('customer.list') }}" class="nav-link {{ request()->routeIs('customer.list') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Users 
              </p>
            </a>
          </li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('jobpost-view')) 
          <li class="nav-header">Career</li>   
          <li class="nav-item {{ request()->routeIs('career.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('career.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-briefcase"></i> 
              <p>
                Job Post
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('career.index') }}" class="nav-link {{ request()->routeIs('career.index') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Job Posts</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('career.create') }}" class="nav-link {{ request()->routeIs('career.create') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Create Job Post</p>
                </a>
              </li>
            </ul>
          </li> 
          @endif
          
          @if (Auth::guard('admin')->user()->hasPermissionTo('application-view')) 
          <li class="nav-item {{ request()->routeIs('job.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('career.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-briefcase"></i> 
              <p>
                Applications
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('job.applications') }}" class="nav-link {{ request()->routeIs('job.applications') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>New Applications</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('job.allapplications') }}" class="nav-link {{ request()->routeIs('job.allapplications') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>All Applications</p>
                </a>
              </li>
            </ul>
          </li> 
          @endif
          @php
          $hasRolePermissions = Auth::guard('admin')->user()->hasAnyPermission([
              'role-view', 'permission-view' ,'admin-view'
          ]);
          @endphp
          @if ($hasRolePermissions)
          <li class="nav-header">ADMINS</li>
          @if (Auth::guard('admin')->user()->hasPermissionTo('admin-view')) 
          <li class="nav-item">
            <a href="{{ route('user.users') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-user-tie"></i>
              <p>
                Admins
              </p>
            </a>
          </li>
          @endif


          <li class="nav-item">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-user-secret"></i>
              <p>
                Roles & Permissions
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @if (Auth::guard('admin')->user()->hasPermissionTo('role-view')) 
              <li class="nav-item">
                <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.index') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Role</p>
                </a>
              </li>
              @endif
              @if (Auth::guard('admin')->user()->hasPermissionTo('permission-view')) 
              <li class="nav-item menu-is-opening menu-open">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    Permissions
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview" style="display: block;">
                  <li class="nav-item">
                    <a href="{{ route('menus.index') }}" class="nav-link {{ request()->routeIs('menus.index') ? 'active' : 'hidden'  }}">
                      <i class="far fa-dash nav-icon"></i>
                      <p>Menus</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->routeIs('permissions.index') ? 'active' : 'hidden'  }}">
                      <i class="far fa-dash nav-icon"></i>
                      <p>Permissions</p>
                    </a>
                  </li>
                </ul>
              </li>
              @endif
            </ul>
          </li>
          @endif

          @php
            $hasMessagePermissions = Auth::guard('admin')->user()->hasAnyPermission([
                'view-homepack-messages', 'view-corporatepack-messages', 'view-quotation-messages', 'view-contact-messages'
            ]);
          @endphp
          @if ($hasMessagePermissions)
          <li class="nav-header">QUERY MESSAGES</li>
          @if (Auth::guard('admin')->user()->hasPermissionTo('view-homepack-messages')) 
          <li class="nav-item">
            <a href="{{ route('admin.packagereqs') }}" class="nav-link {{ request()->routeIs('admin.packagereqs') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fa fa-asterisk"></i>
              <p>
                @php
                  $homeCount = App\Models\ConnectionRequest::where('view',0)->where('category_id',1)->count();
                @endphp
                Internet Package <span class="badge badge-danger right">@if($homeCount > 0) {{ $homeCount }}  @endif</span>
              </p>
            </a>
          </li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('view-corporatepack-messages')) 
          <li class="nav-item">
            <a href="{{ route('admin.corporatereqs') }}" class="nav-link {{ request()->routeIs('admin.corporatereqs') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fa fa-asterisk"></i>
              @php
                $corCount = App\Models\ConnectionRequest::where('view',0)->where('category_id',2)->count();
              @endphp
              <p>
                Corporate Package <span class="badge badge-danger right">@if($corCount > 0) {{ $corCount }}  @endif</span>
              </p>
            </a>
          </li>
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('view-quotation-messages')) 
          <li class="nav-item">
            <a href="{{ route('admin.quotationreqs') }}" class="nav-link {{ request()->routeIs('admin.quotationreqs') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-sticky-note"></i>
              <p>
                Quotation Requests
              </p>
            </a>
          </li> 
          @endif
          @if (Auth::guard('admin')->user()->hasPermissionTo('view-contact-messages'))          
          <li class="nav-item">
            <a href="{{ route('admin.messages') }}" class="nav-link {{ request()->routeIs('admin.messages') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-comments"></i>
              <p>
                Contact Messages
              </p>
            </a>
          </li>
          @endif
          @endif
          @php
            $hasHSettingsPermissions = Auth::guard('admin')->user()->hasAnyPermission([
                'banner-view', 'page-view'
            ]);
          @endphp
          @if ($hasHSettingsPermissions)
          <li class="nav-header">SETTINGS</li>         
          <li class="nav-item">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Home Page Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @if (Auth::guard('admin')->user()->hasPermissionTo('banner-view')) 
              <li class="nav-item">
                <a href="{{ route('banner.index') }}" class="nav-link active">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ALl Banners</p>
                </a>
              </li>
              @endif
            </ul>
          </li>


          @if (Auth::guard('admin')->user()->hasPermissionTo('page-view')) 
          <li class="nav-item">
            <a href="{{ route('pages.index') }}" class="nav-link ">
              <i class="nav-icon fas fa-file"></i>
              <p>
                Pages
              </p>
            </a>
          </li>
          @endif

          @endif
          @php
            $hasSettingsPermissions = Auth::guard('admin')->user()->hasAnyPermission([
                'general-settings-view', 'seo-settings-view'
            ]);
          @endphp

          @if ($hasSettingsPermissions)
          <li class="nav-item {{ request()->routeIs('settings.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-cogs"></i>
              <p>
                Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('settings.general') }}" class="nav-link {{ request()->routeIs('settings.general') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>General Setting</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('settings.seo') }}" class="nav-link {{ request()->routeIs('settings.seo') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Seo Settings</p>
                </a>
              </li>              
              {{-- <li class="nav-item">
                <a href="{{ route('user.create') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Header</p>
                </a>
              </li>               --}}
              <li class="nav-item">
                <a href="{{ route('admin.profile',Auth::guard('admin')->user()->id) }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Profile</p>
                </a>
              </li>
            </ul>
          </li>
          @endif
          
          @if (Auth::guard('admin')->user()->hasPermissionTo('contact-number-view'))
          <li class="nav-item">
            <a href="{{ route('contact-numbers.index') }}" class="nav-link {{ request()->routeIs('contact-numbers') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-address-book"></i>
              <p>
                Contact Numbers
              </p>
            </a>
          </li>
          @endif
          @php
          $hasLocationPermissions = Auth::guard('admin')->user()->hasAnyPermission([
              'country-view', 'divisions-view', 'districts-view', 'upazilla-view'
          ]);
          @endphp
          @if ($hasLocationPermissions)
          <li class="nav-item {{ request()->routeIs('location.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('location.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-map-marker"></i>
              <p>
                Location
              </p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              @if (Auth::guard('admin')->user()->hasPermissionTo('country-view')) 
              <li class="nav-item">
                <a href="{{ route('location.countries') }}" class="nav-link {{ request()->routeIs('location.countries') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Country</p>
                </a>
              </li>
              @endif
              @if (Auth::guard('admin')->user()->hasPermissionTo('divisions-view')) 
              <li class="nav-item">
                <a href="{{ route('location.divisions') }}" class="nav-link {{ request()->routeIs('location.divisions') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Divisions</p>
                </a>
              </li>
              @endif
              @if (Auth::guard('admin')->user()->hasPermissionTo('districts-view')) 
              <li class="nav-item">
                <a href="{{ route('location.districts') }}" class="nav-link {{ request()->routeIs('location.districts') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Districts</p>
                </a>
              </li>
              @endif
              @if (Auth::guard('admin')->user()->hasPermissionTo('upazilla-view')) 
              <li class="nav-item">
                <a href="{{ route('location.upazilas') }}" class="nav-link {{ request()->routeIs('location.upazilas') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Upazila</p>
                </a>
              </li>
              @endif
            </ul>
          </li> 
          @endif

          @if (Auth::guard('admin')->user()->hasRole('super-admin'))
          <li class="nav-item {{ request()->routeIs('system.*') ? 'menu-open' : 'hidden'  }}">
            <a href="#" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : 'hidden'  }}">
              <i class="nav-icon fas fa-exclamation-triangle"></i>
              <p>
                Log and Trash
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('system.showTrash') }}" class="nav-link {{ request()->routeIs('system.showTrash') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>System Trash</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('system.showLogs') }}" class="nav-link {{ request()->routeIs('system.showLogs') ? 'active' : 'hidden'  }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Logs</p>
                </a>
              </li>

            </ul>
          </li>
          @endif

          <li class="nav-item">
            <a href="{{ route('admin.logout') }}" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>