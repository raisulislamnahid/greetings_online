<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AjaxController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InhouseController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\BranchOfficeController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\NumberController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PermissionMenuController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\GetUsersController;
use App\Http\Controllers\Admin\TrashController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\Admin\NotificationController;


Route::get('/login', [LoginController::class, 'login'])->name('admin.login');
Route::get('/forgot-password', [LoginController::class, 'forgotpassword'])->name('admin.forgotpassword');
Route::get('/set-password', [LoginController::class, 'setpassword'])->name('admin.setpassword');
Route::get('/active-account/{code}', [LoginController::class, 'activeaccount'])->name('admin.activeaccount');
Route::post('/confirm-account/{id}', [LoginController::class, 'confirmacc'])->name('admin.confirmacc');

Route::post('/reset-password', [LoginController::class, 'requestPass'])->name('admin.requestPass');
Route::get('/reset-password/{code}', [LoginController::class, 'resetPass'])->name('admin.resetPass');
Route::post('/confirm-password/{id}', [LoginController::class, 'confirmPass'])->name('admin.confirmPass');

Route::get('/pass-set', [LoginController::class, 'setpass'])->name('admin.setpass');

Route::post('/authentication', [LoginController::class, 'signin'])->name('admin.signin');

Route::get('/otp-verification-page', [EmailController::class, 'verification'])->name('email.verification');

Route::get('/signin/2-step-verification-selection', [TwoFactorController::class, 'selectOpt'])->name('2fa.selectOpt');
Route::post('/2fa-otp', [TwoFactorController::class, 'twofaOtp'])->name('2fa.2faOtp');
Route::get('/signin/verify', [TwoFactorController::class, 'verifyOpt'])->name('2fa.verifyOpt');
Route::post('/confirmation-verified-otp', [TwoFactorController::class, 'confirmOtp'])->name('2fa.2faconfirmOtp');



Route::group(['middleware' => ['admin']], function () {


    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/profile/{id}', [DashboardController::class, 'profile'])->name('admin.profile');
    Route::get('/profile/security/{id}', [DashboardController::class, 'profilesecurity'])->name('admin.profilesecurity');
    Route::post('/send-code', [DashboardController::class, 'sendCode'])->name('admin.sendCode');
    Route::get('/verify-your-code', [DashboardController::class, 'verifyCide'])->name('admin.verifyCode');
    Route::post('/confirm-verify-code', [DashboardController::class, 'confirmVerifyCode'])->name('admin.confirmVerifyCode');
    Route::get('/update-twofa-status', [DashboardController::class, 'update2fa'])->name('admin.update2fa');


    Route::post('/update-profile/{id}', [DashboardController::class, 'updateprofile'])->name('admin.updateprofile');
    Route::post('/update-profile/security/{id}', [DashboardController::class, 'updateps'])->name('admin.updateps');
    Route::get('/contact-messages', [DashboardController::class, 'messages'])->name('admin.messages');
    Route::get('/read-message/{id}', [DashboardController::class, 'readmessage'])->name('admin.readmessage');

    Route::get('/quotation-requests', [DashboardController::class, 'quotationreqs'])->name('admin.quotationreqs'); 
    Route::get('/quotation-request-details/{id}', [DashboardController::class, 'qreqsdetails'])->name('admin.qreqsdetails'); 

    Route::match(['get' , 'post'] ,'/package-requests', [DashboardController::class, 'packagereqs'])->name('admin.packagereqs'); 
    Route::get('/filter-package-requests', [DashboardController::class, 'filterBydatepackage'])->name('admin.filterpackagereqs'); 
    Route::get('/connection-request-details/{id}', [DashboardController::class, 'packagereqdetail'])->name('admin.packagereq.details'); 

    Route::post('/package-remarks/{id}', [DashboardController::class, 'packageremark'])->name('admin.packageremark'); 
    Route::post('/package-status/{id}', [DashboardController::class, 'packagestatus'])->name('admin.packagestatus'); 
    Route::get('/change-remark/{id}', [DashboardController::class, 'chngremark'])->name('admin.chngremark'); 

    Route::get('/corporate-requests', [DashboardController::class, 'corporatereqs'])->name('admin.corporatereqs'); 
    
    Route::get('/positionSorting', [AjaxController::class, 'positionSorting'])->name('positionSorting'); 

    


    Route::resource('career', CareerController::class);

    Route::get('/job-applications', [JobApplicationController::class, 'applications'])->name('job.applications');    
    Route::get('/all-applications', [JobApplicationController::class, 'allapplications'])->name('job.allapplications');    
    Route::get('/applications/{id}', [JobApplicationController::class, 'applicationByjob'])->name('job.applicationByjob');    



    Route::get('/admin-users', [AdminController::class, 'adminusers'])->name('user.users');    
    Route::get('/view-users/{id}', [AdminController::class, 'adminviews'])->name('user.views');
    Route::get('/create-user', [AdminController::class, 'usercreate'])->name('user.create');
    Route::get('/edit-user/{id}', [AdminController::class, 'useredit'])->name('user.edit');
    Route::post('/save-user', [AdminController::class, 'usersave'])->name('user.save');
    Route::post('/update-user/{id}', [AdminController::class, 'userupdate'])->name('user.update');
    Route::get('/admin-secret-login/{id}', [AdminController::class, 'adminSecretLogin'])->name('adminSecretLogin');
    Route::get('/reset-password-by-admin/{mail}', [AdminController::class, 'resetPassword'])->name('user.resetPassword');

//about us section
    Route::get('/about-us', [InhouseController::class, 'aboutList'])->name('about.list');
    Route::get('/create-about-us', [InhouseController::class, 'aboutCreate'])->name('about.create');
    Route::post('/save-about-us', [InhouseController::class, 'aboutSave'])->name('about.savepage');
    Route::get('/edit-about-us/{id}', [InhouseController::class, 'aboutEdit'])->name('about.editpage');
    Route::post('/update-about-us/{id}', [InhouseController::class, 'aboutUpdate'])->name('about.updatepage');

    Route::resource('directors', FaqController::class);
    Route::get('/board-of-director', [InhouseController::class, 'boarddirectors'])->name('about.director');
    Route::get('/add-board-of-director', [InhouseController::class, 'addboarddirector'])->name('about.adddirector');
    Route::post('/save-board-of-director', [InhouseController::class, 'saveboarddirector'])->name('about.savedirector');
    Route::get('/edit-board-of-director/{id}', [InhouseController::class, 'editboarddirector'])->name('about.editdirector');
    Route::post('/update-board-of-director/{id}', [InhouseController::class, 'updateboarddirector'])->name('about.updatedirector');

    Route::get('/our-team', [InhouseController::class, 'ourteams'])->name('about.ourteam');
    Route::get('/add-in-team', [InhouseController::class, 'addteammember'])->name('about.addteammemeber');
    Route::post('/save-in-team', [InhouseController::class, 'saveteammember'])->name('about.saveteammemeber');
    Route::get('/edit-in-team/{id}', [InhouseController::class, 'editteammember'])->name('about.editteammemeber');

    Route::get('/our-clients', [InhouseController::class, 'clients'])->name('client.list');
    Route::post('/our-client-save', [InhouseController::class, 'saveclient'])->name('client.store');
    Route::post('/client-update/{id}', [InhouseController::class, 'updateclient'])->name('client.update');
    Route::post('/client-delete/{id}', [InhouseController::class, 'deleteclient'])->name('client.delete');

    Route::get('/our-patners', [InhouseController::class, 'patners'])->name('patner.list');
    Route::post('/our-patner-save', [InhouseController::class, 'savepatner'])->name('patner.store');
    Route::post('/patner-update/{id}', [InhouseController::class, 'updatepatner'])->name('patner.update');
    Route::post('/patner-delete/{id}', [InhouseController::class, 'deletepatner'])->name('patner.delete');


    Route::get('/departments', [CategoryController::class, 'departments'])->name('about.departments');
    Route::get('/add-department', [CategoryController::class, 'departmentadd'])->name('about.departmentadd');
    Route::post('/save-department', [CategoryController::class, 'departmentsave'])->name('about.departmentsave');
    Route::get('/edit-department/{id}', [CategoryController::class, 'departmentedit'])->name('about.departmentedit');
    Route::post('/delete-department/{id}', [CategoryController::class, 'departmentdelete'])->name('about.departmentdelete');

//end of about us section    

    Route::get('/seo-settings', [SettingsController::class, 'seosettings'])->name('settings.seo');
    Route::get('/general-settings', [SettingsController::class, 'generalsettings'])->name('settings.general');
    Route::post('/general-setting-update', [SettingsController::class, 'generalUpdate'])->name('settings.generalupdate');

    Route::post('/home-seo-update', [SettingsController::class, 'homeseo'])->name('settings.homeseo');
    Route::post('/contact-seo-update', [SettingsController::class, 'contactseo'])->name('settings.contactseo');
    Route::post('/faq-seo-update', [SettingsController::class, 'faqseo'])->name('settings.faqseo');
    Route::post('/branch-seo-update', [SettingsController::class, 'branchseo'])->name('settings.branchseo');

//products section start and end here

    Route::prefix('product')->group(function () {
        Route::get('/home', [ProductController::class, 'products'])->name('products.home');
        Route::get('/create', [ProductController::class, 'createproduct'])->name('products.create');
        Route::get('/edit/{id}', [ProductController::class, 'editproduct'])->name('products.edit');
        Route::post('/store-product', [ProductController::class, 'storeproduct'])->name('products.store');
        Route::post('/update/{id}', [ProductController::class, 'updateproduct'])->name('products.update');


        Route::get('/get-sub-categories/{id}', [ProductController::class, 'getsubcats'])->name('products.getsubcats');



        Route::get('/categories', [ProductController::class, 'productcats'])->name('product.category.home');
        Route::get('/create-category', [ProductController::class, 'createcat'])->name('product.category.create');
        Route::post('/save-category', [ProductController::class, 'savecategory'])->name('product.category.save');
        Route::post('/update-category/{id}', [ProductController::class, 'updatecategory'])->name('product.category.update');
        Route::get('/edit-category/{id}', [ProductController::class, 'editcategory'])->name('product.category.edit');
        Route::post('/delete-category/{id}', [ProductController::class, 'deletecategory'])->name('product.category.delete');

        Route::get('/sub-categories', [ProductController::class, 'productsubcats'])->name('product.subcat.home');
        Route::get('/create-sub-category', [ProductController::class, 'createsubcat'])->name('product.subcat.create');
        Route::post('/save-sub-category', [ProductController::class, 'savesubcategory'])->name('product.subcat.save');
        Route::post('/update-sub-category/{id}', [ProductController::class, 'updatesubcategory'])->name('product.subcat.update');
        Route::get('/edit-sub-category/{id}', [ProductController::class, 'editsubcategory'])->name('product.subcat.edit');


        Route::get('/stock-manage/{id}', [ProductController::class, 'productstocks'])->name('product.stock.home');
        Route::post('/add-stock/{id}', [ProductController::class, 'addstocks'])->name('product.stock.add');

        Route::get('/gellary-manage/{id}', [ProductController::class, 'productgellary'])->name('product.gellary.home');
        Route::post('/add-gellary/{id}', [ProductController::class, 'addgellary'])->name('product.gellary.add');

        Route::get('/view-serial/{stock_id}', [ProductController::class, 'viewSerial'])->name('product.serial.view');
        Route::get('/add-serial/{stock_id}', [ProductController::class, 'addSerial'])->name('product.serial.add');
        Route::post('/save-serial/{stock_id}', [ProductController::class, 'saveSerial'])->name('product.serial.save');
        Route::post('/update-serial/{id}', [ProductController::class, 'updateSerial'])->name('product.serial.update');


    });
           

//products section start and end here

//Users
Route::get('/all-users', [GetUsersController::class, 'all_users'])->name('customer.list');
Route::get('/user-profile/{id}', [GetUsersController::class, 'user_profile'])->name('customer.profile');
Route::get('/user-secret-login/{id}', [GetUsersController::class, 'customerSecretLogin'])->name('customerSecretLogin');

//Users


//ERP DATA URL
    Route::get('/save-branches-to-db', [SettingsController::class, 'syncBranch'])->name('admin.syncBranch');
    Route::get('/save-packages-to-db', [SettingsController::class, 'syncPackages'])->name('admin.syncPackages');
//ERP DATA URL

//Role Section
    Route::resource('roles', RoleController::class);
    Route::get('roles/{roleId}/delete', [App\Http\Controllers\Admin\RoleController::class, 'destroy']);
    Route::get('roles/{roleId}/give-permissions', [App\Http\Controllers\Admin\RoleController::class, 'addPermissionToRole']);
    Route::put('roles/{roleId}/give-permissions', [App\Http\Controllers\Admin\RoleController::class, 'givePermissionToRole']);


    Route::resource('permissions', PermissionController::class);
    Route::resource('menus', PermissionMenuController::class);
    Route::get('/set-permissions/{id}', [RoleController::class, 'permissions'])->name('roles.permissions');
//Role Section



//Oder section start and end here
    Route::prefix('orders')->group(function () {
        Route::get('/home', [OrderController::class, 'all_orders'])->name('orders.home');
        Route::get('/pendding-order', [OrderController::class, 'pendding_orders'])->name('orders.pendding');

        Route::post('/change-status/{id}', [OrderController::class, 'orderStatus'])->name('orders.status');
        Route::get('/details/{invoice}', [OrderController::class, 'orderDetails'])->name('orders.orderDetails');
        Route::get('/invoice/{id}', [OrderController::class, 'orderInvoice'])->name('orders.orderInvoice');
        Route::post('/assign-products/{order_id}/{product_id}', [OrderController::class, 'assignProduct'])->name('orders.assignProduct');
    });
//Oder section start and end here

    Route::resource('contact-numbers', NumberController::class);

    Route::resource('pages', PageController::class);


    Route::resource('packages', PackageController::class);

    Route::get('/package/home-internet', [PackageController::class, 'homeInternet'])->name('packages.homeInternet');
    Route::get('/package/corporate-internet', [PackageController::class, 'corporateInternet'])->name('packages.corporateInternet');

    Route::get('/package-categories', [CategoryController::class, 'packcats'])->name('packages.cathome');
    Route::get('/package-category-create', [CategoryController::class, 'packcatcreate'])->name('packages.catcreate');
    Route::post('/package-category-save', [CategoryController::class, 'packcatsave'])->name('packages.catsave');
    Route::get('/package-category-edit/{id}', [CategoryController::class, 'packcatedit'])->name('packages.catedit');
    Route::post('/package-category-update/{id}', [CategoryController::class, 'packcatupdate'])->name('packages.catupdate');
    Route::post('/package-category-delete/{id}', [CategoryController::class, 'packcatdelete'])->name('packages.catdelete');

    Route::get('/package-otts', [CategoryController::class, 'otthome'])->name('packages.ottshome');
    Route::post('/package-ott-store', [CategoryController::class, 'ottstore'])->name('packages.ottstore');
    Route::post('/package-ott-edit/{id}', [CategoryController::class, 'ottedit'])->name('packages.ottedit');
    Route::post('/package-ott-delete/{id}', [CategoryController::class, 'ottdelete'])->name('packages.ottdelete');
    
    Route::get('/package-group', [CategoryController::class, 'grouphome'])->name('packages.grouphome');
    Route::post('/package-type-store', [CategoryController::class, 'groupstore'])->name('packages.groupstore');
    Route::post('/package-type-edit/{id}', [CategoryController::class, 'groupedit'])->name('packages.groupedit');
    Route::post('/package-type-delete/{id}', [CategoryController::class, 'groupdelete'])->name('packages.groupdelete');
    
    

    Route::resource('services', ServiceController::class);
    Route::resource('blog', BlogController::class);
    Route::get('/blog-categories', [CategoryController::class, 'blogcats'])->name('blog.cathome');
    Route::get('/blog-category-create', [CategoryController::class, 'blogcatcreate'])->name('blog.catcreate');
    Route::post('/blog-category-save', [CategoryController::class, 'blogcatsave'])->name('blog.catsave');
    Route::get('/blog-category-edit/{id}', [CategoryController::class, 'blogcatedit'])->name('blog.catedit');
    Route::post('/blog-category-update/{id}', [CategoryController::class, 'blogcatupdate'])->name('blog.catupdate');
    Route::post('/blog-category-delete/{id}', [CategoryController::class, 'blogcatdelete'])->name('blog.catdelete');
    Route::get('/restore/{table}/{id}', [TrashController::class, 'restoreUpdate'])->name('restoreUpdate');
    Route::post('/force-delete/{table}/{id}', [TrashController::class, 'forceDelete'])->name('forceDelete');

    Route::resource('faq', FaqController::class);
    Route::get('/faq-categories', [CategoryController::class, 'faqcats'])->name('faq.cathome');
    Route::get('/faq-category-create', [CategoryController::class, 'faqcatcreate'])->name('faq.catcreate');
    Route::get('/faq-category-edit/{id}', [CategoryController::class, 'faqcatedit'])->name('faq.catedit');
    Route::post('/faq-category-save', [CategoryController::class, 'faqcatsave'])->name('faq.catsave');
    Route::post('/faq-category-delete/{id}', [CategoryController::class, 'faqcatdelete'])->name('faq.catdelete');

    Route::get('/faq-reorder', [DashboardController::class, 'faqreorder'])->name('faq.reorder');

    Route::get('/faq-by/{slug}', [CategoryController::class, 'faqbycats'])->name('faq.bycats');    

    Route::resource('branches', BranchOfficeController::class);

    Route::resource('banner', BannerController::class);
    Route::post('/banner-status-update/{id}', [BannerController::class, 'updateStatus'])->name('banner.updateStatus');
    Route::get('status/change', [AjaxController::class, 'satusActiveDeactive'])->name('statusChange');

//location 
    Route::get('/countries', [LocationController::class, 'countries'])->name('location.countries');
    Route::get('/divisions', [LocationController::class, 'divisions'])->name('location.divisions');
    Route::get('/districts', [LocationController::class, 'districts'])->name('location.districts');
    Route::get('/upazilas', [LocationController::class, 'upazilas'])->name('location.upazilas');
//location

    //Log information
    Route::get('/logs', [LogController::class, 'showLogs'])->name('system.showLogs');        
    Route::get('/system-trash', [TrashController::class, 'showTrash'])->name('system.showTrash');        
    //Log information
    //Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notifications');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    //Notifications
    Route::get('/check-password/{id}', [DashboardController::class, 'checkpass'])->name('admin.checkpass');
    Route::post('/change-password', [DashboardController::class, 'changepass'])->name('admin.changepass');
    Route::get('/logout', [DashboardController::class, 'logout'])->name('admin.logout');
});

Route::any('{any}', function() {
    abort(404);
})->where('any', '.*');