<?php

use App\Http\Controllers\AccessControlController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandSeriesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VlogsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/clear-routes', function () {
    Artisan::call('optimize:clear');
    return "optmize cache cleared!";
});



Route::middleware('access.control')->group(function () {

    Route::get('/error', [HomeController::class, 'error_page'])->name('error_page');
    Route::get('/header', [HomeController::class, 'header'])->name('header');
    Route::get('/search-blogs', [HomeController::class, 'search']);
    Route::get('/contact', [ContactController::class, 'contactpage'])->name('contact');
    Route::post('/submit-contact-form', [ContactController::class, 'submitContactForm'])->name('contact.submit');

    Route::post('/send-otp', [ContactController::class, 'sendOtp'])->name('send.otp');
    Route::post('/verify-otp', [ContactController::class, 'verifyOtp'])->name('verify.otp');
    Route::post('/submit-all-services', [ContactController::class, 'submitAllServices'])->name('submit.all_services');

    Route::post('/send-otp-service', [ContactController::class, 'sendOtpService'])->name('sendOtpService');
    Route::post('/verify-otp-service', [ContactController::class, 'verifyService'])->name('verifyService');
    Route::post('/submit-all-contacts', [ContactController::class, 'submitAllContacts'])->name('submit.all_contact');
    Route::post('/series-inquery-submit', [ContactController::class, 'series_inquery_submit'])->name('series.inquery.submit');
    Route::get('/', [HomeController::class, 'homepage'])->name('home');
    Route::get('/about', [HomeController::class, 'aboutpage'])->name('about.show');
    Route::get('/hp-printer-support', [HomeController::class, 'hpprinterpage'])->name('hp-printer');
    Route::get('/epson-printer', [HomeController::class, 'epsonprinterpage'])->name('epson-printer');
    Route::get('/samsung-printer', [HomeController::class, 'samsungprinterpage'])->name('samsung-printer');
    Route::get('/lexmark-printer', [HomeController::class, 'lexmarkprinterpage'])->name('lexmark-printer');
    Route::get('/brother-printer-support', [HomeController::class, 'brotherprinterpage'])->name('brother-printer-support');
    Route::get('/expert-canon-printer-support-services', [HomeController::class, 'canonprinterpage'])->name('expert-canon-printer-support-services');
    Route::get('/printer-installation-troubleshooting-service', [HomeController::class, 'installationprinterpage'])->name('printer-installation-troubleshooting-service');
    Route::get('/privacy-policy', [HomeController::class, 'privacypolicypage'])->name('privacy-policy');
    Route::get('/refund-policy', [HomeController::class, 'refundpolicypage'])->name('refund-policy');

    Route::get('/plan', [HomeController::class, 'plan'])->name('plan');
    Route::get('plan-details/{id}', [HomeController::class, 'plan_details'])->name('plan.details');

    Route::get('vlog/httpsprinterithelpcombloghow-to-connect-epson-et-2750-to-wi-fi', function () {
        return redirect('vlog/how-to-connect-epson-et-2750-to-wi-fi', 301);
    });
    Route::get('vlog/how-to-connect-your-brother-printer-to-wifi', function () {
        return redirect('brother-printer-support', 301);
    });
    Route::get('/vlogs', [HomeController::class, 'vlogs'])->name('vlogs');
    Route::get('/vlog/{slug}', [HomeController::class, 'vlog_detail'])->name('vlog.detail');
    Route::get('/account', [HomeController::class, 'account'])->name('account');
    Route::get('/download-invoice/{id}', [HomeController::class, 'downloadInvoice'])->name('order.invoice.download');
    Route::post('/subscribed', [HomeController::class, 'subscribed'])->name('subscribed');
    Route::post('/account-update', [HomeController::class, 'account_update'])->name('account.update');
    Route::get('/checkout/{id}', [HomeController::class, 'checkout'])->name('checkout');
    Route::get('/cart/{id}', [HomeController::class, 'cart'])->name('cart');
    Route::post('/save-order', [HomeController::class, 'save_order'])->name('save.order');

    //auth
    Route::get('/user-login', [HomeController::class, 'userlogin'])->name('user.login');
    Route::post('/user-login-post', [HomeController::class, 'userloginpost'])->name('user.login.post');
    Route::get('/user-register', [HomeController::class, 'user_register'])->name('user.register');
    Route::post('/user-save', [HomeController::class, 'user_save'])->name('user.save');
    Route::post('/user-logout', [HomeController::class, 'user_logout'])->name('user.logout');
    Route::post('/submit-review', [HomeController::class, 'submit_review'])->name('submit.review');
    //end auth

    Route::get('/terms-policy', [HomeController::class, 'termspolicypage'])->name('terms-policy');
    Route::post('/get-solution', [HomeController::class, 'getsolution'])->name('get_solution');
    Route::get('/virtual-chat', [HomeController::class, 'virtual_chat'])->name('virtual_chat');
    Route::post('/save-feedback', [HomeController::class, 'save_feedback'])->name('save_feedback');

    Route::get('/iframe_index', [HomeController::class, 'iframeindex'])->name('iframe_index');
    Route::get('/iframe_select_wifi_usb', [HomeController::class, 'iframeselectwifiusb'])->name('iframe_select_wifi_usb');
    Route::get('/iframe_form', [HomeController::class, 'iframeform'])->name('iframe_form');

    Route::get('blog/printer-troubleshooting-tips', function () {
        return redirect('blog/hp-printer-troubleshooting-steps', 301);
    });
    Route::get('/blog', [BlogController::class, 'blog_list'])->name('blog.list');
    Route::get('/blog/{slug}', [BlogController::class, 'blog_details'])->name('blog.details');
    Route::delete('/contacts/{id}', [HomeController::class, 'destroy'])->name('contacts.destroy');
    Route::get('/admin-register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register'])->name('register.post');
    //new routes for admin otp
    Route::get('admin-otp', [RegisterController::class, 'admin_otp'])->name('admin.otp');
    Route::post('admin-verify-otp', [RegisterController::class, 'admin_verify_otp'])->name('admin.verify.otp');
    Route::post('/admin/update-password', [RegisterController::class, 'updatePassword'])->name('admin.update.password');
});
//new
Route::get('login-otp', [LoginController::class, 'login_otp'])->name('login.otp');
Route::post('login-otp-verify', [LoginController::class, 'login_otp_verify'])->name('login.otp.verify');

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
//forgot password
Route::get('/admin-forgot', [RegisterController::class, 'admin_forgot'])->name('admin.forgot');
Route::get('/global-search', [HomeController::class, 'blog_service_vlog_search'])->name('global.search');



Route::group(['middleware' => ['userAccess']], function () {

    Route::get('/dashboard', [HomeController::class, 'admindashboard'])->name('admindashboard');
    Route::get('/customer-inquery', [ContactController::class, 'customer_inquery'])->name('customer-inquery');

    Route::delete('/customer/bulk-delete', [ContactController::class, 'customerInqueryBulkDelete'])->name('customer_inquery.bulk-delete');
    Route::delete('/blog/bulk-delete', [ContactController::class, 'blogBulkDelete'])->name('blog.bulk-delete');
    Route::delete('/vlog/bulk-delete', [ContactController::class, 'vlogBulkDelete'])->name('vlog.bulk-delete');
    Route::delete('/package/bulk-delete', [ContactController::class, 'packageBulkDelete'])->name('package.bulk-delete');
    Route::delete('/review/bulk-delete', [ContactController::class, 'reviewBulkDelete'])->name('review.bulk-delete');
    Route::delete('/service/bulk-delete', [ContactController::class, 'serviceBulkDelete'])->name('service.bulk-delete');
    Route::delete('/brand_series/bulk-delete', [ContactController::class, 'brand_seriesBulkDelete'])->name('brand_series.bulk-delete');
    Route::delete('/faq/bulk-delete', [ContactController::class, 'faqBulkDelete'])->name('faq.bulk-delete');

    Route::post('/customer-inquery-delete/{id}', [ContactController::class, 'customer_inquery_delete'])->name('customer-inquery-delete');
    Route::get('/contactadmin', [HomeController::class, 'contactindex'])->name('contactadmin');
    Route::get('/homeadmin', [HomeController::class, 'homeindex'])->name('homeadmin');
    Route::get('/service-form-data', [HomeController::class, 'service_data'])->name('service.form');
    Route::get('/settings', [HomeController::class, 'settingpage'])->name('settings');

    Route::get('/admin-blogs', [BlogController::class, 'index'])->name('admin.blog');
    Route::get('create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');

    Route::post('/settings/update', [SettingController::class, 'updateSetting'])->name('settings.update');
    Route::post('/settings/new-meta', [SettingController::class, 'new_meta_add'])->name('settings.new_meta');
    Route::get('settings/edit-meta/{id}', [SettingController::class, 'editSettingForm'])->name('settings.edit_meta');
    Route::get('/setting', [SettingController::class, 'index'])->name('settingg.index');
    Route::post('/setting/update', [SettingController::class, 'update'])->name('setting.update');
    Route::get('/blog-category', [BlogCategoryController::class, 'index'])->name('blog-category');
    Route::post('/blog-category/store', [BlogCategoryController::class, 'store'])->name('blog-category.store');
    Route::get('/blog-category/edit/{id}', [BlogCategoryController::class, 'edit'])->name('blog-category.edit');
    Route::post('/blog-category/update/{id}', [BlogCategoryController::class, 'update'])->name('blog-category.update');
    Route::delete('/blog-category/destroy/{id}', [BlogCategoryController::class, 'destroy'])->name('blog-category.destroy');
    Route::post('/setting/update', [SettingController::class, 'update'])->name('setting.update');
    Route::get('/metapage', [SettingController::class, 'metaPage'])->name('metaPage');
    Route::post('ckeditor/upload', [HomeController::class, 'file_upload'])->name('ckeditor.upload');

    //plans
    Route::get('plans-list', [PlanController::class, 'plans_list'])->name('plans.list');
    Route::get('plans-create', [PlanController::class, 'plans_create'])->name('plans.create');
    Route::get('plans-edit/{id}', [PlanController::class, 'plans_edit'])->name('plans.edit');
    Route::post('plans-update/{id}', [PlanController::class, 'plans_update'])->name('plans.update');
    Route::post('plans-store', [PlanController::class, 'plans_store'])->name('plans.store');
    Route::delete('plans-delete/{id}', [PlanController::class, 'plans_delete'])->name('plans.delete');

    //reviews
    Route::get('reviews-list', [ReviewController::class, 'reviews_list'])->name('reviews.list');
    Route::post('/reviews/update-status/{id}', [ReviewController::class, 'reviews_update'])->name('reviews.update');
    Route::post('/review-delete/{id}', [ReviewController::class, 'review_delete'])->name('review.delete');


    // Vlog Routes
    Route::get('vlog', [VlogsController::class, 'index'])->name('vlog.index');
    Route::get('vlog-create', [VlogsController::class, 'create'])->name('vlog.creates');
    Route::post('vlog/store', [VlogsController::class, 'store'])->name('vlog.store');
    Route::get('vlog/edit/{id}', [VlogsController::class, 'edit'])->name('vlog.edit');
    Route::put('vlog/update/{id}', [VlogsController::class, 'update'])->name('vlog.update');
    Route::delete('vlog/delete/{id}', [VlogsController::class, 'delete'])->name('vlog.delete');

    Route::get('services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Brand Series Routes
    Route::get('brand-series', [BrandSeriesController::class, 'index'])->name('brand_series.index');
    Route::get('brand-series/create', [BrandSeriesController::class, 'create'])->name('brand_series.create');
    Route::post('brand-series/store', [BrandSeriesController::class, 'store'])->name('brand_series.store');
    Route::get('brand-series/{id}/edit', [BrandSeriesController::class, 'edit'])->name('brand_series.edit');
    Route::post('brand-series/{id}/update', [BrandSeriesController::class, 'update'])->name('brand_series.update');
    Route::delete('brand-series/{id}/destroy', [BrandSeriesController::class, 'destroy'])->name('brand_series.destroy');

    // FAQ Routes
    Route::get('/admin/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::get('/admin/faqs/create', [FaqController::class, 'create'])->name('faqs.create');
    Route::post('/admin/faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::get('/admin/faqs/{id}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
    Route::put('/admin/faqs/{id}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('/admin/faqs/{id}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    Route::resource('tags', TagController::class);
    Route::post('/tags/bulk-delete', [TagController::class, 'tagsBulkDelete'])->name('tags.bulk-delete');

    // For clearing caches etc.
    // Route::get('/clear-cache', function() {
    //     Artisan::call('cache:clear');
    //     Artisan::call('config:clear');
    //     Artisan::call('route:clear');
    //     Artisan::call('view:clear');
    //     return "Caches cleared!";
    // });
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::post('/admin/user-delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
    Route::resource('access-controls', AccessControlController::class);
});


//  301 Redirects

Route::get('hp/hp-printer-setup-issue', fn()
=> redirect(
    '/hp-printer-support/hp-printer-setup-issue',
    301
));

Route::get('connect-epson-printers-to-wifi', function () {
    return redirect('epson-printer', 301);
});

Route::get('printer-troubleshooting', function () {
    return redirect('blog/hp-printer-troubleshooting-steps', 301);
});

Route::get('epson-printer-goes-offline', function () {
    return redirect('epson-printer/epson-printer-offline', 301);
});

Route::get('canon-printer-setup-support', function () {
    return redirect('expert-canon-printer-support-services', 301);
});

Route::get('epson-printer-wireless-setup-to-computer', function () {
    return redirect('blog/how-to-connect-epson-printer-to-macbook', 301);
});

Route::get('how-to-get-epson-printer-online', function () {
    return redirect('epson-printer', 301);
});

Route::get('how-to-connect-canon-mx490-printer-to-wi-fi', function () {
    return redirect('expert-canon-printer-support-services', 301);
});

Route::get('vlog/httpsprinterithelpcombloghow-to-connect-epson-et-2750-to-wi-fi', function () {
    return redirect('vlog/how-to-connect-epson-et-2750-to-wi-fi', 301);
});

Route::get('connect-epson-printer-to-mac', function () {
    return redirect('blog/how-to-connect-epson-printer-to-macbook', 301);
});

Route::get('how-to-add-canon-printer-to-imac/', function () {
    return redirect('/', 301);
});

Route::get('brother_printer', function () {
    return redirect('brother-printer-support', 301);
});

Route::get('vlog/how-to-connect-your-brother-printer-to-wifi', function () {
    return redirect('brother-printer-support', 301);
});

Route::get('blogs/how-to-troubleshoot-hp-envy-4500-error-code', function () {
    return redirect('brother-printer-support', 301);
});
Route::get('blogs/connect-hp-printer-to-wifi', function () {
    return redirect('blog/connect-hp-printer-to-wifi', 301);
});
Route::get('blogs/fix-0x800f020b-hp-printer-install-error-windows', function () {
    return redirect('blog/fix-0x800f020b-hp-printer-install-error-windows', 301);
});
Route::get('blog/printer-troubleshooting-tips', function () {
    return redirect('blog/hp-printer-troubleshooting-steps', 301);
});
Route::get('blogs/hp-printer-not-scanning-to-computer', function () {
    return redirect('blog/hp-printer-not-scanning-to-computer', 301);
});
Route::get('blogs/fix-hp-printer-error-code-ebs00p0004', function () {
    return redirect('blog/fix-hp-printer-error-code-ebs00p0004', 301);
});
Route::get('expert-canon-printer-support-services/canon-printer-other-issue', function () {
    return redirect('expert-canon-printer-support-services/canon-printer-other-issues ', 301);
});

// ✅ Brother old URLs
Route::get('brother/brother-printer-offline', fn() => redirect('/brother-printer-support/brother-printer-offline', 301));
Route::get('brother/Brother Printer Offline', fn() => redirect('/brother-printer-support/brother-printer-offline', 301));


Route::get('service/{slug}', function ($slug) {
    $specialRedirects = [
        'installation-printer-not-printing' => 'printer-installation-troubleshooting-service/installation-printer-not-printing',
        'brother-printer-other-issues'      => 'brother-printer-support/brother-printer-other-issues',
        'brother-printer-paper-jam'         => 'brother-printer-support/brother-printer-paper-jam',
        'brother-printer-setup-issue'       => 'brother-printer-support/brother-printer-setup-issue',
        'epson-printer-other-issues'        => 'epson-printer/epson-printer-other-issues',
        'lexmark-printer-other-issues'      => 'lexmark-printer/lexmark-printer-other-issues',
    ];

    if (array_key_exists($slug, $specialRedirects)) {
        return redirect('/' . $specialRedirects[$slug], 301);
    }

    $brandRedirects = [
        'brother' => 'brother-printer-support',
        'epson'   => 'epson-printer',
        'canon'   => 'canon-printer-support',
        'hp'      => 'hp-printer-support',
        'lexmark' => 'lexmark-printer',
        'dell'    => 'dell-printer-support',
        'samsung' => 'samsung-printer-support',
    ];

    foreach ($brandRedirects as $brand => $newPath) {
        if (stripos($slug, $brand) !== false) {
            return redirect("/{$newPath}/{$slug}", 301);
        }
    }

    return redirect('/', 301);
});



Route::get('{brand}/{slug}', [HomeController::class, 'printerservice'])->name('printerservice');
