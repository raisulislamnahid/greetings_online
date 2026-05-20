<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Customer\LoginController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\TicketController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'bn'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
    return redirect()->back();
})->name('lang.switch');
Route::get('/', [IndexController::class, 'index'])->name('home.index');
// Route::get('/home-internet', [IndexController::class, 'homeInternet'])->name('package.homeInternet');

// Route::get('/self-login', [LoginController::class, 'selflogin'])->name('self.login');

Route::get('/pay-bill', [IndexController::class, 'paybill'])->name('home.paybill');
Route::get('/pay-with/selfcare-app', [IndexController::class, 'selfcarepay'])->name('home.selfcarepay');
Route::get('/pay-with/bkash', [IndexController::class, 'bkashpay'])->name('home.bkashpay');
Route::get('/pay-with/nagad', [IndexController::class, 'nagadpay'])->name('home.nagadpay');
Route::get('/pay-with/sslcommerz', [IndexController::class, 'sslcommerzpay'])->name('home.sslcommerzpay');


Route::get('/bkash-payment', [ProductController::class, 'bkashPage'])->name('bkash.paymentPage');
Route::post('/bkash-finalize', [ProductController::class, 'finalizeBkashPayment'])->name('bkash.finalize');
Route::get('/finalize-order', [ProductController::class, 'finalizeOrder'])->name('shop.finalizeOrder');

Route::get('/service/data-connectivity', [IndexController::class, 'dataconnectivity'])->name('service.dataconnectivity');
Route::get('/service/hosting', [IndexController::class, 'hosting'])->name('service.hosting');
Route::get('/service/network-solutions', [IndexController::class, 'ntsolutions'])->name('service.ntsolutions');

// Route::get('/service/{slug}', [IndexController::class, 'services'])->name('service.home');


// Route::get('/board-of-director', [IndexController::class, 'boarddirector'])->name('aboutpage.boarddirectors');
// Route::get('/director/{slug}', [IndexController::class, 'directorDetails'])->name('aboutpage.directorDetails');
Route::get('/about', [IndexController::class, 'about'])->name('aboutpage.about');
Route::get('/a-message-from-our-ceo', [IndexController::class, 'chairmanLetter'])->name('aboutpage.chairmanLetter');
Route::get('/organogram', [IndexController::class, 'organogram'])->name('aboutpage.organogram');
// Route::get('/team-members', [IndexController::class, 'teammember'])->name('aboutpage.teammember');


Route::get('/request-connection', [IndexController::class, 'rconnect'])->name('rconnect');
Route::post('/submit-connection-request', [IndexController::class, 'submitrconnect'])->name('submitconnect');
Route::post('/quotation-requests', [IndexController::class, 'quotationr'])->name('quotationr');

Route::get('/frequently-asked-questions', [IndexController::class, 'faqlist'])->name('faqlist');
Route::get('/search-faq', [IndexController::class, 'searchfaq'])->name('search.faq');
Route::get('/answer/{slug}', [IndexController::class, 'faqdetails'])->name('faq.details');

Route::get('/blogs', [IndexController::class, 'blogs'])->name('blogs.home');
Route::get('/blog/{slug}', [IndexController::class, 'catblog'])->name('blogs.catblog');
Route::get('/read/{slug}', [IndexController::class, 'blogdetails'])->name('blogs.details');

Route::get('/corporate-clients', [IndexController::class, 'corporateClients'])->name('corporate.clients');


Route::get('/package/{slug}', [IndexController::class, 'packages'])->name('packages.home');
Route::get('/dedicated-internet', [IndexController::class, 'packagededicated'])->name('packages.dedicated');


Route::get('/contact', [IndexController::class, 'contact'])->name('contact.office');
Route::get('/branches', [IndexController::class, 'branches'])->name('contact.branches');
Route::get('/branche-view/{id}', [IndexController::class, 'brancheView'])->name('contact.brancheView');
Route::post('/send-message', [IndexController::class, 'sendmessage'])->name('contact.sendmessage');

Route::get('/branch-search', [IndexController::class ,'branchsearch'])->name('search.branch');
Route::get('/wifi-speed-test', [IndexController::class ,'wifispeed'])->name('wifispeed');

Route::get('/page/{slug}', [IndexController::class ,'pageDetails'])->name('page.index');


Route::get('/service/{slug}', [IndexController::class, 'servicedetails'])->name('service.details');

Route::get('/products', [ProductController::class, 'products'])->name('gadget.home');
Route::get('/view/{slug}', [ProductController::class, 'productDetails'])->name('gadget.details');
Route::get('/product-search', [ProductController::class ,'productsearch'])->name('search.product');

Route::get('/category/{catslug}', [ProductController::class, 'catproducts'])->name('gadget.cats.products');
Route::get('/category/{catslug}/{slug}', [ProductController::class, 'subcatproducts'])->name('gadget.cats.subproducts');

Route::match(['get','post'],'/add-to-cart/{id}', [ProductController::class, 'addToCart'])->name('shop.addTocart');
Route::match(['get','post'],'/add-single-to-cart/{id}', [ProductController::class, 'addSingleCart'])->name('shop.addSingleCart');

Route::match(['get','post'],'/update-cart', [ProductController::class, 'shopcartUpdate'])->name('shop.updatecart');
Route::match(['get','post'],'/delete-cart', [ProductController::class, 'shopcartDelete'])->name('shop.deletecart');
Route::get('/cart-count', [ProductController::class, 'getCartCount'])->name('shop.count');
Route::get('/cart/count', function() {
    return response()->json(['cart_count' => Cart::count()]);
});


Route::get('/shop-cart', [ProductController::class, 'shopcart'])->name('shop.cart');
Route::get('/checkout', [ProductController::class, 'checkout'])->name('shop.checkout');
Route::get('/view-order', [ProductController::class, 'viewOrder'])->name('shop.viewOrder');

Route::post('/confirm-order', [ProductController::class, 'confirmOrder'])->name('shop.confirmOrder');


Route::get('/order-tracking', [ProductController::class, 'order_tracking'])->name('shop.order_tracking');
Route::get('/order-tracking-search', [ProductController::class, 'order_tracking_info'])->name('shop.order_tracking_info');
Route::post('/order-tracking-details', [ProductController::class, 'order_tracking_details'])->name('shop.order_tracking_details');

Route::get('/feedback/{id}', [DashboardController::class, 'feedback'])->name('review.feedback');

Route::get('/career', [IndexController::class, 'jobs'])->name('jobs.index');
Route::get('/jobdetails/{slug}', [IndexController::class, 'jobdetails'])->name('jobs.details');
Route::get('/apply/{slug}', [IndexController::class, 'jobapply'])->name('jobs.apply');

Route::post('/apply-job', [IndexController::class, 'applythisjob'])->name('jobs.applyjob');

Route::prefix('customer')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('user.login');
    Route::get('/selfcare-login', [LoginController::class, 'selfcarelogin'])->name('user.selfcare');
    Route::get('/register', [LoginController::class, 'register'])->name('user.register');
    Route::get('/verify/{token}', [LoginController::class, 'verifyphn'])->name('user.verifyphn');
    Route::post('/verify-code', [LoginController::class, 'verifyCode'])->name('user.verifycode');
    Route::get('/confirm-account/{token}', [LoginController::class, 'confirmacc'])->name('user.confirmacc');
    Route::post('/registation', [LoginController::class, 'registation'])->name('user.registation');
    Route::post('/signin', [LoginController::class, 'signin'])->name('user.signin');
    Route::post('/send-otp', [LoginController::class, 'userOtp'])->name('user.sendotp');
    Route::get('/otp-verification/{token}', [LoginController::class, 'otpVerify'])->name('user.otpVerify');

    Route::post('/erp-user-login', [LoginController::class, 'erpLogin'])->name('user.erpLogin');
    
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('user.dashboard');
        Route::get('/orders', [DashboardController::class, 'orders'])->name('user.orders');
        Route::get('/order-details/{invoice}', [DashboardController::class, 'orderDetails'])->name('user.orderDetails');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('user.profile');
        Route::post('/update-profile', [DashboardController::class, 'updateProfile'])->name('user.updateProfile');
        Route::get('/settings', [DashboardController::class, 'changepass'])->name('user.changepass');

        Route::get('/payment-history', [DashboardController::class, 'paymentHistory'])->name('user.paymentHistory');
        Route::get('/payment-history/data', [DashboardController::class, 'getPaymentHistoryData'])->name('payment.history.data');
        Route::get('/payment-invoice/{bill_id}/{paid}/{pay_date}/{receipt}/{expiration}/{sys_date}', [DashboardController::class, 'paymentInvoice'])->name('user.paymentInvoice');

        Route::get('/my-offers', [DashboardController::class, 'myoffers'])->name('user.offers');

        Route::get('/tickets', [TicketController::class, 'ticketes'])->name('user.ticketes');
        Route::get('/create-ticket', [TicketController::class, 'ticketCreate'])->name('user.ticketCreate');
        Route::post('/submit-a-ticket', [TicketController::class, 'ticketAdd'])->name('user.ticketAdd');
        Route::get('/view-ticket/{id}', [TicketController::class, 'ticketView'])->name('user.ticketView');
        Route::post('/reply-ticket/{id}', [TicketController::class, 'replyTicket'])->name('user.replyTicket');
        Route::get('/close-ticket/{id}', [TicketController::class, 'closeTicket'])->name('user.closeTicket');

        Route::post('/tickets/fetch', [TicketController::class, 'fetchTicketData'])->name('ticket.fetch');


        Route::get('/reopen-ticket/{id}', [TicketController::class, 'reopenTicket'])->name('user.reopenTicket');

        Route::post('/rate-ticket/{id}', [TicketController::class, 'rateTicket'])->name('user.submitReview');

        Route::get('/order-invoice/{invoice}', [DashboardController::class, 'orderInvoice'])->name('user.orderInvoice');

        Route::get('/add-internet-info', [DashboardController::class, 'addisp'])->name('user.addisp');
        Route::post('/save-isp', [DashboardController::class, 'saveisp'])->name('user.saveisp');
        Route::get('/view-internet-info', [DashboardController::class, 'viewisp'])->name('user.viewisp');

        Route::post('/send-mail-verifiction-otp', [DashboardController::class, 'send_mail_otp'])->name('user.send_mail_otp');
        Route::post('/verify-mail-otp', [DashboardController::class, 'verify_mail_otp'])->name('user.verify_mail_otp');


        Route::get('/instant-recharge/{id}', [DashboardController::class, 'instantR'])->name('user.instantR');

        Route::get('/internet-restore/{id}', [DashboardController::class, 'restoreisp'])->name('user.restoreisp');   
        Route::get('/internet-force-delete/{id}', [DashboardController::class, 'forcedelisp'])->name('user.forcedelisp');   
        
        Route::get('/view-profile/{id}', [DashboardController::class, 'viewprofile'])->name('user.viewprofile');

        Route::get('/remove-internet/{client_id}/{user_id}', [DashboardController::class, 'removeisp'])->name('user.removeisp');
        Route::get('/my-requests', [DashboardController::class, 'murequests'])->name('user.murequests');

        Route::get('/change-internet/{id}', [DashboardController::class, 'changeInternet'])->name('user.changeInternet');
        
        Route::get('/get-my-statement', [DashboardController::class, 'mystatement'])->name('user.statement');

        Route::get('/referral', [DashboardController::class, 'referral'])->name('user.referral');

        Route::post('/billpay/bkash', [DashboardController::class, 'billpay'])->name('billpay.bkash');
        Route::get('/get_traffic_data', [DashboardController::class, 'get_traffic_data'])->name('get_traffic_data');

        Route::get('/logout', [DashboardController::class, 'logout'])->name('user.logout');
    });


});


Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'sitemap'])->name('sitemap');

Auth::routes([
    'register' => false,
    'login'     => false
]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/under-construction', [IndexController::class, 'construction'])->name('construction');
Route::any('{catchall}',[IndexController::class, 'notfound'])->where('catchall', '.*');

