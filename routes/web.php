<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController; 
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\GalleryController;
use App\Http\Controllers\Backend\BeforeAfterController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\FaqController;
use App\Http\Controllers\Backend\LocationController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\VideoController;

// ==========================================
// ১. ফ্রন্টএন্ডের রাউটগুলো (সবার জন্য উন্মুক্ত)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/service', [HomeController::class, 'service'])->name('service');
Route::get('/offices', [HomeController::class, 'offices'])->name('offices');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/quote', [HomeController::class, 'quote'])->name('quote');
Route::get('/blog-details', [HomeController::class, 'blogDetails'])->name('blog-details');
Route::get('/office-details', [HomeController::class, 'officeDetails'])->name('officeDetails');


// ==========================================
// ২. অথেনটিকেশন রাউট (মিডলওয়্যারের বাইরে - কারণ লগইন ছাড়া এই পেজ দেখতে হবে)
// ==========================================
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit')->middleware('guest');


// ==========================================
// ৩. ব্যাকএন্ডের রাউট (সিকিউরড - লগইন ছাড়া ঢোকা যাবে না)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // ড্যাশবোর্ড
    Route::get('/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');


    // Admin Settings Routes
    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');
    Route::post('/admin/settings/update', [SettingsController::class, 'update'])->name('admin.settings.update');
    
    // লগআউট (লগইন থাকলেই কেবল লগআউট করা যাবে)
    Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');



    // সার্ভিসেস
    Route::prefix('admin/services')->group(function () {
        Route::get('/list', [ServiceController::class, 'index'])->name('admin.services');
        Route::get('/create', [ServiceController::class, 'create'])->name('admin.services.create');
        Route::post('/store', [ServiceController::class, 'store'])->name('admin.services.store');
        Route::get('/edit/{id}', [ServiceController::class, 'edit'])->name('admin.services.edit');
        Route::post('/update/{id}', [ServiceController::class, 'update'])->name('admin.services.update');
        Route::get('/delete/{id}', [ServiceController::class, 'destroy'])->name('admin.services.delete');
        Route::get('/view/{id}', [ServiceController::class, 'show'])->name('admin.services.show');
    });

    // গ্যালারি মেইন
    Route::prefix('admin/gallery')->group(function () {
        Route::get('/main', [GalleryController::class, 'index'])->name('admin.gallery.main');
        Route::post('/main/store', [GalleryController::class, 'store'])->name('admin.gallery.main.store');
        Route::post('/main/update/{id}', [GalleryController::class, 'update'])->name('admin.gallery.main.update');
        Route::get('/main/delete/{id}', [GalleryController::class, 'destroy'])->name('admin.gallery.main.delete');
    });

    // গ্যালারি Before-After
    Route::prefix('admin/gallery/before-after')->group(function () {
        Route::get('/', [BeforeAfterController::class, 'index'])->name('admin.before-after.index');
        Route::post('/store', [BeforeAfterController::class, 'store'])->name('admin.before-after.store');
        Route::post('/update/{id}', [BeforeAfterController::class, 'update'])->name('admin.before-after.update');
        Route::get('/delete/{id}', [BeforeAfterController::class, 'destroy'])->name('admin.before-after.delete');
    });

    // টেস্টিমোনিয়াল
    Route::prefix('admin/testimonial/written')->group(function () {
        Route::get('/', [TestimonialController::class, 'index'])->name('admin.testimonial.written');
        Route::post('/store', [TestimonialController::class, 'store'])->name('admin.testimonial.written.store');
        Route::post('/update/{id}', [TestimonialController::class, 'update'])->name('admin.testimonial.written.update');
        Route::get('/delete/{id}', [TestimonialController::class, 'destroy'])->name('admin.testimonial.written.delete');
    });

    // ব্লগ
    Route::prefix('admin/blog')->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('admin.blog.index');
        Route::get('/add', [BlogController::class, 'create'])->name('admin.blog.add');
        Route::post('/store', [BlogController::class, 'store'])->name('admin.blog.store');
        Route::get('/view/{id}', [BlogController::class, 'show'])->name('admin.blog.view');
        Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('admin.blog.edit');
        Route::post('/update/{id}', [BlogController::class, 'update'])->name('admin.blog.update');
        Route::get('/delete/{id}', [BlogController::class, 'destroy'])->name('admin.blog.delete');
    });

    // FAQ
    Route::prefix('admin/faq')->group(function () {
        Route::get('/', [FaqController::class, 'index'])->name('admin.faq.index');
        Route::post('/store', [FaqController::class, 'store'])->name('admin.faq.store');
        Route::post('/update/{id}', [FaqController::class, 'update'])->name('admin.faq.update');
        Route::get('/delete/{id}', [FaqController::class, 'destroy'])->name('admin.faq.delete');
    });

    // লোকেশন
    Route::prefix('admin/location')->group(function () {
        Route::get('/', [LocationController::class, 'index'])->name('admin.location.index');
        Route::get('/add', [LocationController::class, 'create'])->name('admin.location.add');
        Route::post('/store', [LocationController::class, 'store'])->name('admin.location.store');
        Route::get('/view/{id}', [LocationController::class, 'show'])->name('admin.location.view');
        Route::get('/edit/{id}', [LocationController::class, 'edit'])->name('admin.location.edit');
        Route::post('/update/{id}', [LocationController::class, 'update'])->name('admin.location.update');
        Route::get('/delete/{id}', [LocationController::class, 'destroy'])->name('admin.location.delete');
    }); 


    Route::prefix('admin/video')->group(function () {
        Route::get('/', [VideoController::class, 'index'])->name('admin.video');
        Route::post('/store', [VideoController::class, 'store'])->name('admin.video.store');
        Route::post('/update/{id}', [VideoController::class, 'update'])->name('admin.video.update');
        Route::get('/delete/{id}', [VideoController::class, 'destroy'])->name('admin.video.delete');
});

}); // এই ব্র্যাকেট দিয়ে auth middleware গ্রুপ ক্লোজ করা হলো