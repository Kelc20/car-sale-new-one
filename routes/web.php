<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BlogController;

use App\Http\Controllers\EventController;

use App\Http\Controllers\Frontend\EventPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BrokerRegistrationController;
use App\Http\Controllers\AdviceController;
use App\Http\Controllers\Frontend\UserPostController;
use App\Http\Controllers\Frontend\UserVehicleCategoryController;

use App\Http\Controllers\Admin\VehicleCategoryController;

use App\Http\Controllers\Admin\VehicleSubcategoryController;

use App\Http\Controllers\Admin\OtherCategoryController;

use App\Http\Controllers\Admin\OtherSubcategoryController;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AdvertiseController;  
use App\Http\Controllers\Admin\PackageRequestController; 


use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PromotionController;


use App\Http\Controllers\VehicleSubmissionController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TestimonialController;

use App\Http\Controllers\UserMessageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\BinController;
use App\Http\Controllers\Frontend\FrontPaymentController;
use App\Models\User;
use App\Mail\PaymentCodeMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //Route::get('/profile/edit', )->name('profile.edit');
    Route::get('/post-ad', [PostController::class, 'create'])->name('post-ad1');
    Route::post('/post-ad', [PostController::class, 'store'])->name('post-ad.store');
    Route::get('/offers', [VehicleSubmissionController::class, 'receivedOffers'])->name('user.offers');
    // Route::get('/messages/{user?}', [MessageController::class, 'index'])->name('messages');
    // Route::post('/messages/store', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{user?}', [MessageController::class, 'index'])->name('messages');
    Route::post('/messages/store', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/save-experience', [TestimonialController::class, 'store'])->name('experience.store');
    Route::get('/admin/testimonials', [TestimonialController::class, 'adminIndex'])->name('admin.testimonials.index');
    Route::post('/admin/testimonials/approve/{id}', [TestimonialController::class, 'approve'])->name('admin.testimonials.approve');
    Route::delete('/admin/testimonials/delete/{id}', [TestimonialController::class, 'destroy'])->name('admin.testimonials.delete');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // AJAX route
    Route::get('/subcategories/{categoryId}', [PostController::class, 'getSubcategories']);

});

require __DIR__.'/auth.php';


/*frontend routes*/
// Route::get('/', function () {
//     return view('frontend.vehicle_market_place');
// })->name('home');

// Route::get('/login', function () {
//     return view('frontend.login1');
// })->name('login');

Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

//Route::get('/services', function () {
   // return view('frontend.services');
//})->name('services');
Route::get('/services', [TestimonialController::class, 'showServices'])->name('services');

// Use your BlogController for frontend blog page
Route::get('/blog', [BlogController::class, 'frontendIndex'])->name('blog_page');
Route::get('/blog/{id}', [BlogController::class, 'frontendShow'])->name('blog_detail');
Route::post('/blog/{id}/comment', [BlogController::class, 'storeComment'])->name('blog.comment.store');

Route::get('/events', [EventPageController::class, 'index'])->name('events');
Route::post('/events/apply', [EventPageController::class, 'store'])->name('events.apply');
Route::post('/events/details', [EventPageController::class, 'details'])->name('event.details');

Route::get('/brokers', function () {
    return view('frontend.findBroker');
})->name('brokers');

Route::get('/car_valuation', function () {
    return view('frontend.car_valuation');
})->name('car_valuation');

Route::get('/contact_us', function () {
    return view('frontend.contact-page');
})->name('contact_us');

Route::post('/contact-us', [ContactController::class, 'send'])->name('contact.send');
Route::post('/save-experience', [TestimonialController::class, 'store'])->name('experience.store');

// Route::get('/post-ad1', function () {
//     return view('frontend.post-ad1');
// })->name('post-ad1');

Route::get('/spare-parts', function () {
    return view('frontend.spare-parts');
})->name('spare-parts');

Route::get('/insurance', function () {
    return view('frontend.insurance');
})->name('insurance');

Route::get('/service-repair', function () {
    return view('frontend.service-repair');
})->name('service-repair');

Route::get('/adservice', function () {
    return view('frontend.adservice');
})->name('adservice');

// Route::get('/list-your-shop', function () {
//     return view('frontend.list-your-shop');
// })->name('list-your-shop');

Route::get('/rental-vehicles', [UserPostController::class, 'rentalVehicles'])->name('rental-vehicles');
Route::get('/', [UserPostController::class, 'buyerRequirements'])->name('home');
Route::get('/rehicles-details/{id}', [UserPostController::class, 'showRentalDetail'])->name('rental-vehicle-detail');
Route::get('/rental-vehicle/{id}', [UserPostController::class, 'show'])->name('rental.vehicle.show');
Route::get('/rent/filter', [UserPostController::class, 'filter'])->name('rent.filter');

// Home page
Route::get('/', [UserVehicleCategoryController::class, 'index'])->name('home');

// All categories page
Route::get('/categories', [UserVehicleCategoryController::class, 'allCategories'])->name('allCategory');

// Category specific listings
Route::get('/category/{id}', [UserVehicleCategoryController::class, 'show'])->name('category.show');
Route::get('/vehicle/{id}', [UserVehicleCategoryController::class, 'vehicleDetails'])->name('vehicle.details');


Route::get('/boost_listing_page', function () {
    return view('frontend.boost_listing_page');
})->name('boost_listing_page');

//Route::get('/advertise_with_us_page', function () {
//    return view('frontend.advertise_with_us_page');
//})->name('advertise_with_us_page');


Route::get('/broker_listing-page', function () {
    return view('frontend.broker_listing_page');
})->name('broker_listing-page');




//--------------------------------------------------------- Brokers Route -------------------------------------------------------------//
// Broker Register
Route::get('/brokerRegister', [BrokerRegistrationController::class, 'showPersonalInfo'])->name('brokerRegister');
Route::get('/business-info', [BrokerRegistrationController::class, 'showBusinessInfo'])->name('business-info');
Route::get('/professional-info', [BrokerRegistrationController::class, 'showProfessionalInfo'])->name('professional-info');
Route::get('/documents', [BrokerRegistrationController::class, 'showDocuments'])->name('documents');
Route::get('/review-submit', [BrokerRegistrationController::class, 'showReview'])->name('review-submit');

Route::get('/brokers', [BrokerRegistrationController::class, 'frontendBrokers'])->name('brokers');


//--------------------------------------------------------- End of Brokers Route -------------------------------------------------------------//

// POST Routes (Handle Form Submissions)
Route::post('/broker/personal', [BrokerRegistrationController::class, 'storePersonalInfo'])->name('store.personal');
Route::post('/broker/business', [BrokerRegistrationController::class, 'storeBusinessInfo'])->name('store.business');
Route::post('/broker/professional', [BrokerRegistrationController::class, 'storeProfessionalInfo'])->name('store.professional');
Route::post('/broker/documents', [BrokerRegistrationController::class, 'storeDocuments'])->name('store.documents');
Route::post('/broker/submit', [BrokerRegistrationController::class, 'submitApplication'])->name('submit.application');


Route::get('/create-account', function () {
    return view('frontend.create-account');
})->name('create-account');


Route::view('/admin/advertisement', 'admin.advertisement-requests')->name('admin.advertisement');
Route::view('/admin/advice-requests', 'admin.advice-requests')->name('admin.advice.requests');


//-----------------------------------Advice Request ----------------------------------------------------------------------------------------//

Route::get('/admin/advice-requests', [AdviceController::class, 'adminAdviceRequests'])->name('admin.advice.requests');
Route::post('/admin/advice-requests/{id}/send-reply', [AdviceController::class, 'sendReply']);

Route::get('/get_advice', function () {
    return view('frontend.get_advise');
})->name('get_advice');

Route::post('/advice/store', [App\Http\Controllers\AdviceController::class, 'store'])->name('advice.store');

//----------------------------------- End Of Advice Request ----------------------------------------------------------------------------------------//
 
Route::view('/admin/bin', 'admin.bin')->name('admin.bin');

/*----------------------------------------------- Start Of blog routes ---------------------------------------------------------------*/
/*blog-management routes*/
Route::get('/admin/blog-management', [BlogController::class, 'index'])->name('admin.blog.management');
Route::post('/admin/blogs', [BlogController::class, 'store'])->name('blogs.store');
Route::get('/admin/blogs/{id}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/admin/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
Route::put('/admin/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
Route::delete('/admin/blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');

/*blog-draft routes*/
Route::get('/admin/blog-drafts', [BlogController::class, 'draftBlogs'])->name('admin.blog.drafts');
Route::put('/admin/blogs/{blog}/publish', [BlogController::class, 'publish'])->name('admin.blog.publish');


/*blog-delete routes*/
Route::get('/admin/deleted-posts', [BlogController::class, 'bin'])->name('admin.deleted.posts');
Route::post('/admin/blogs/{id}/restore', [BlogController::class, 'restore'])->name('blogs.restore');
Route::delete('/admin/blogs/{id}/force-delete', [BlogController::class, 'forceDelete'])->name('blogs.forceDelete');
Route::post('/admin/blogs/empty-bin', [BlogController::class, 'emptyBin'])->name('blogs.emptyBin');

/*----------------------------------------------- End Of blog routes ---------------------------------------------------------------*/

// Route::view('/admin/boosted-post', 'admin.boosted-posts')->name('admin.boosted.posts');
Route::view('admin/categories', 'admin.categories')->name('admin.categories');
Route::view('/admin/event-applications', 'admin.event-applications')->name('admin.event.applications');
#Route::view('/admin/event-bin', 'admin.event-bin')->name('admin.event.bin');

Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/admin/events/search', [EventController::class, 'search'])->name('events.search');
    
    Route::get('events-bin', [EventController::class, 'bin'])->name('events.bin');
    Route::get('events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
    Route::delete('events/{id}/force-delete', [EventController::class, 'forceDelete'])->name('events.forceDelete');
    Route::delete('events-empty-bin', [EventController::class, 'emptyBin'])->name('events.emptyBin');
    Route::get('/events/bin/json/{id}', [EventController::class, 'showDeletedJSON']);
    Route::get('/events/bin/search', [EventController::class, 'searchBin'])->name('events.bin.search');

     Route::get('/event-applications', [EventController::class, 'indexEventApplication'])->name('event.applications');
    Route::post('/event-applications/{id}/status', [EventController::class, 'updateStatus'])->name('event.applications.status');
    Route::delete('/event-applications/{id}', [EventController::class, 'destroyEventApplication'])->name('event.applications.destroy');

    // routes/web.php

    Route::get('/post-ads', [PostController::class, 'index'])->name('postads.index');
// Admin routes

    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/{id}', [PostController::class, 'show'])->name('admin.posts.show');
    Route::put('/posts/{id}/status', [PostController::class, 'updateStatus'])->name('admin.posts.updateStatus');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');


// Frontend routes
Route::get('/subcategories/{categoryId}', [PostController::class, 'getSubcategories']);


    Route::get('/bin', [PostController::class, 'bin'])->name('bin');

    Route::post('/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');
    Route::delete('/{id}/force-delete', [PostController::class, 'forceDelete'])->name('posts.forceDelete');
    

});


Route::view('/admin/index', 'admin.index')->name('admin.index');
//Route::view('/admin/other-categories', 'admin.other-category')->name('admin.other.category');
// Route::view('/admin/post-management', 'admin.post-management')->name('admin.post.management');
Route::view('/admin/requests-for-user', 'admin.requests-for-user')->name('admin.requests.for.user');
Route::view('/admin/subscriptions', 'admin.subscription')->name('admin.subscription');

/*---------------------------------------------- User management ------------------------------------------------------------------------*/
Route::get('/admin/user-management', [UserController::class, 'index'])->name('admin.user.management');
Route::post('/admin/user/{id}/approve', [UserController::class, 'approve'])->name('admin.user.approve');
Route::post('/admin/user/{id}/reject', [UserController::class, 'reject'])->name('admin.user.reject');
Route::post('/admin/user/{id}/cancel', [UserController::class, 'cancel']);
Route::post('/admin/user/{user}/suspend', [UserController::class, 'suspend']);
Route::post('/admin/user/{user}/unsuspend', [UserController::class, 'unsuspend']);
Route::delete('/admin/user/{id}', [UserController::class, 'destroy'])->name('admin.user.destroy');
/*------------------------------------------- End Of User management ----------------------------------------------------------------------------*/



/*------------------------------------------- Broker management ----------------------------------------------------------------------------*/
Route::get('/admin/broker-approvals', [BrokerRegistrationController::class, 'adminBrokersList'])->name('admin.broker.approvals'); 
Route::get('/admin/brokers/{id}', [BrokerRegistrationController::class, 'showBroker'])->name('admin.brokers.show');  
Route::post('/admin/brokers/{id}/update-status', [BrokerRegistrationController::class, 'updateStatus'])->name('admin.brokers.update-status');
Route::delete('/admin/brokers/{id}', [BrokerRegistrationController::class, 'deleteBroker'])->name('admin.brokers.delete');

/*------------------------------------------- End Of Broker management ----------------------------------------------------------------------------*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Vehicle Categories
    Route::get('/vehicle-categories', [VehicleCategoryController::class, 'index'])->name('vehicle-categories.index');
    Route::post('/vehicle-categories', [VehicleCategoryController::class, 'store'])->name('vehicle-categories.store');
    Route::delete('/vehicle-categories/{vehicleCategory}', [VehicleCategoryController::class, 'destroy'])->name('vehicle-categories.destroy');
    Route::put('/vehicle-categories/{vehicleCategory}', [VehicleCategoryController::class, 'update'])->name('vehicle-categories.update');

    // Vehicle Subcategories
    Route::post('/subcategories', [VehicleSubcategoryController::class, 'store'])->name('subcategories.store');
    Route::delete('/subcategories/{vehicleSubcategory}', [VehicleSubcategoryController::class, 'destroy'])->name('subcategories.destroy');
    Route::put('/subcategories/{vehicleSubcategory}', [VehicleSubcategoryController::class, 'update'])->name('subcategories.update');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/other-category', [OtherCategoryController::class, 'index'])->name('other.category');
    Route::post('/other-category', [OtherCategoryController::class, 'store'])->name('other-category.store');
    Route::put('/other-category/{id}', [OtherCategoryController::class, 'update'])->name('other-category.update');
    Route::delete('/other-category/{id}', [OtherCategoryController::class, 'destroy'])->name('other-category.destroy');

    Route::post('/other-subcategory/store', [OtherSubcategoryController::class, 'store'])
        ->name('other-subcategory.store');

    Route::post('/other-subcategory/update/{id}', [OtherSubcategoryController::class, 'update'])
        ->name('other-subcategory.update');

    Route::delete('/other-subcategory/destroy/{id}', [OtherSubcategoryController::class, 'destroy'])
        ->name('other-subcategory.destroy');
});





/*user dash*/
Route::get('/boosted-posts', function () {
    return view('userdash.boosted-posts');
})->name('boosted-posts');

Route::get('/favorite', function () {
    return view('userdash.favorite');
})->name('favorite');

Route::get('/help-support', function () {
    return view('userdash.help-support');
})->name('help-support');

Route::get('/index', function () {
    return view('userdash.index');
})->name('index');

//Route::get('/messages', function () {
//    return view('userdash.messages');
//})->name('messages');

Route::get('/my-ads', function () {
    return view('userdash.my-ads');
})->name('my-ads');

//Route::get('/profile', function () {
  //  return view('userdash.profile');
//})->name('profile');

Route::get('/settings', function () {
    return view('userdash.settings');
})->name('settings');



Route::get('/other-categories/show', [\App\Http\Controllers\Admin\OtherCategoryController::class, 'show'])->name('other-categories.show');
Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('prices', \App\Http\Controllers\Admin\PriceController::class);
    Route::post('prices/{price}/toggle-status', [\App\Http\Controllers\Admin\PriceController::class, 'toggleStatus'])->name('prices.toggle-status');
});



// Frontend Package Routes
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{id}', [PackageController::class, 'show'])->name('packages.show');
//Route::get('/packages/compare', [PackageController::class, 'compare'])->name('packages.compare');

// Free package request
Route::post('/packages/{package}/request-free', [PackageController::class, 'submitRequest'])
    ->name('packages.request-free')
    ->middleware('auth');

// Paid package purchase  
Route::post('/packages/{package}/purchase', [PackageController::class, 'purchasePackage'])
    ->name('packages.purchase')
    ->middleware('auth');

    Route::get('/boosted-posts', [PostController::class, 'boostedPosts'])->name('boosted-posts2');


// User payment routes
Route::middleware(['auth'])->group(function () {
    Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/my-payments', [PaymentController::class, 'myPayments'])->name('my.payments');
    Route::get('/payment/{id}', [PaymentController::class, 'showPayment'])->name('payment.show');
    Route::get('/payment/{id}/download', [PaymentController::class, 'downloadSlip'])->name('payment.download');
    Route::post('/payment/{id}/cancel', [PaymentController::class, 'cancelPayment'])->name('payment.cancel');
});

// Admin payment routes (with admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/payments', [PaymentController::class, 'adminIndex'])->name('admin.payments.index');
    Route::get('/payments/{id}', [PaymentController::class, 'adminShow'])->name('admin.payments.show');
    Route::post('/payments/{id}/status', [PaymentController::class, 'updateStatus'])->name('admin.payments.update-status');
    Route::get('/payments/{id}/download', [PaymentController::class, 'adminDownloadSlip'])->name('admin.payments.download');
    Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('admin.payments.destroy');
    Route::get('/payment-statistics', [PaymentController::class, 'getStatistics'])->name('admin.payments.statistics');
});


// Admin Package Request Routes - No middleware
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/package-requests', [PackageRequestController::class, 'index'])
        ->name('package-requests.index');
    
    Route::get('/package-requests/{id}', [PackageRequestController::class, 'show'])
        ->name('package-requests.show');
    
    Route::post('/package-requests/{id}/approve', [PackageRequestController::class, 'approve'])
        ->name('package-requests.approve');
    
    Route::post('/package-requests/{id}/reject', [PackageRequestController::class, 'reject'])
        ->name('package-requests.reject');
    
    Route::delete('/package-requests/{id}', [PackageRequestController::class, 'destroy'])
        ->name('package-requests.destroy');
});

// ===== BROKER DASHBOARD PACKAGES ROUTE =====
Route::middleware(['auth'])->group(function () {
    Route::get('/broker/packages', [App\Http\Controllers\PackageController::class, 'brokerDashboard'])->name('broker.packages');
});


//promotion route for  userdashboard post
Route::middleware(['auth'])->group(function () {
    Route::get('/promotions/{adId}', [PromotionController::class, 'getPostPromotions'])->name('post.promotions.get');
    Route::post('/promotions/{promotionId}/resubmit', [PromotionController::class, 'resubmitPromotion'])->name('post.promotions.resubmit');
});
// post routes for users
Route::middleware(['auth'])->group(function () {
  
    
    // My posts
    Route::get('/my-ads', [PostController::class, 'myAds'])->name('my-ads');
    
    // Edit post
    Route::get('/ads/{ad}/edit', [PostController::class, 'edit'])->name('ads.edit');
    Route::put('/ads/{ad}', [PostController::class, 'update'])->name('ads.update');
    
    // Delete post
    Route::delete('/ads/{ad}', [PostController::class, 'destroyUser'])->name('ads.destroy');
    
    // View post Details
    Route::get('/ads/{ad}', [PostController::class, 'showAd'])->name('ads.show');
Route::get('/ads/{id}/images', [PostController::class, 'getAdImages'])->name('ads.images');
});

// routes/web.php
Route::prefix('admin')->middleware(['auth'])->group(function() {
    // Promotion management routes
    Route::get('/boosted-posts', [PromotionController::class, 'index'])->name('admin.boosted-posts');
    Route::get('/boosted-posts/filter', [PromotionController::class, 'filter'])->name('admin.boosted-posts.filter');
    Route::get('/boosted-posts/search', [PromotionController::class, 'search'])->name('admin.boosted-posts.search');
    
    // Promotion actions
    Route::post('/boosted-posts/{id}/approve', [PromotionController::class, 'approve']);
    Route::post('/boosted-posts/{id}/reject', [PromotionController::class, 'reject']);
    Route::post('/boosted-posts/{id}/suspend', [PromotionController::class, 'suspend']);
    Route::post('/boosted-posts/{id}/resume', [PromotionController::class, 'resume']);
    Route::post('/boosted-posts/{id}/extend', [PromotionController::class, 'extend']);
    
    // Ajax endpoints
    Route::get('/boosted-posts/{id}/check-status', [PromotionController::class, 'checkStatus']);
    Route::get('/boosted-posts/{id}/timeline', [PromotionController::class, 'getTimeline']);
    Route::get('/boosted-posts/slip/{id}', [PromotionController::class, 'getPaymentSlip']);
    Route::get('/boosted-posts/vehicle/{id}', [PromotionController::class, 'getVehicleDetails']);
    
    // Cron job endpoint (protected)
    Route::get('/boosted-posts/check-expired', [PromotionController::class, 'checkExpiredPromotions'])
        ->middleware('cron');
});


// routes/web.php
Route::post('/payment/verify-code', [PaymentController::class, 'verifyPaymentCode'])->name('payment.verify-code');
Route::post('/payment/resend-code', [PaymentController::class, 'resendPaymentCode'])->name('payment.resend-code');

Route::post('/submit-vehicle', [VehicleSubmissionController::class, 'store'])
    ->name('submit.vehicle.store');

//message send receive
Route::middleware(['auth'])->group(function () {
    Route::get('/user-messages', [UserMessageController::class, 'index'])->name('messages');
    Route::get('/messages/conversation/{id}', [UserMessageController::class, 'conversation']);
    Route::post('/messages/send-reply', [UserMessageController::class, 'sendReply']);
    Route::get('/messages/unread-count', [UserMessageController::class, 'getUnreadCount']);
});

Route::post('/contact-seller',[UserVehicleCategoryController::class,'contactSeller'])->name('contact.seller');







Route::middleware(['auth'])->group(function() {
    // Post Ad Routes
    Route::get('/post-ad', [App\Http\Controllers\PostController::class, 'create'])->name('post-ad.create');
    Route::post('/post-ad', [App\Http\Controllers\PostController::class, 'store'])->name('post-ad.store');
    
    // Payment Routes
    Route::get('/payment', [FrontPaymentController::class, 'showPaymentPage'])->name('payment.page');
    Route::post('/payment/front-process', [FrontPaymentController::class, 'processPayment'])->name('front.payment.process');
    
    // Package Check Route
    Route::post('/check-user-package', [FrontPaymentController::class, 'checkPackage'])->name('check.user.package');

    
});

Route::get('/ads/{id}/extend', [PaymentController::class, 'showExtendPage'])->name('ads.extend');
Route::post('/payment/process-extension', [PaymentController::class, 'processExtensionPayment'])->name('payment.process.extension');

Route::get('/admin/extensions/{id}', [PostController::class, 'getExtensionDetails'])->name('admin.extensions.details');
Route::put('/admin/extensions/{id}/approve', [PostController::class, 'approveExtension'])->name('admin.extensions.approve');
Route::put('/admin/extensions/{id}/reject', [PostController::class, 'rejectExtension'])->name('admin.extensions.reject');







// Frontend Routes
Route::get('/advertise-with-us', [AdvertiseController::class, 'create'])->name('advertise.create');
Route::post('/advertise/check-package', [AdvertiseController::class, 'checkUserPackage'])->name('advertise.check-package');
Route::post('/advertise/submit', [AdvertiseController::class, 'store'])->name('advertise.submit');
Route::post('/advertise/verify-code', [AdvertiseController::class, 'verifyPaymentCode'])->name('advertise.verify-code');

// User Dashboard - Advertisement routes
Route::get('/my-advertise-requests', [AdvertiseController::class, 'myRequests'])->name('user.advertisements');
Route::put('/my-advertise-requests/{id}', [AdvertiseController::class, 'update'])->name('user.advertisements.update');
Route::delete('/my-advertise-requests/{id}', [AdvertiseController::class, 'userDestroy'])->name('user.advertisements.destroy');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/advertisement-requests.index', [AdvertiseController::class, 'adminIndex'])->name('advertisement-requests.index');
    Route::get('/advertisement-requests/{id}', [AdvertiseController::class, 'adminShow'])->name('advertisement-requests.show');
    Route::post('/advertisement-requests/{id}/approve', [AdvertiseController::class, 'approve'])->name('advertisement-requests.approve');
    Route::post('/advertisement-requests/{id}/reject', [AdvertiseController::class, 'reject'])->name('advertisement-requests.reject');
    Route::delete('/advertisement-requests/{id}', [AdvertiseController::class, 'destroy'])->name('advertisement-requests.destroy');


});



// promotion post delete
Route::delete('/admin/boosted-posts/{id}', [PromotionController::class, 'destroy'])
    ->name('admin.boosted-posts.destroy');

// Shop routes (User)
Route::middleware(['auth'])->group(function () {
    Route::get('/list-your-shop', [ShopController::class, 'create'])->name('shop.create');
    Route::post('/shop/store', [ShopController::class, 'store'])->name('shop.store');
    Route::get('/shop/packages', [ShopController::class, 'getPromotionPackages'])->name('shop.packages');
    Route::post('/shop/payment/process', [ShopController::class, 'processPayment'])->name('shop.payment.process');
    Route::get('/user/shops', [ShopController::class, 'index'])->name('user.shops');
});

// Admin routes for shops
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/shops', [ShopController::class, 'adminIndex'])->name('admin.shops.index');
    Route::get('/shops/{id}', [ShopController::class, 'adminShow'])->name('admin.shops.show');
    Route::post('/shops/{id}/approve', [ShopController::class, 'approve'])->name('admin.shops.approve');
    Route::post('/shops/{id}/reject', [ShopController::class, 'reject'])->name('admin.shops.reject');
    Route::delete('/shops/{id}', [ShopController::class, 'destroy'])->name('admin.shops.destroy');
});


// Advertisement extend routes
Route::middleware(['auth'])->group(function () {
    Route::post('/advertisements/{id}/extend', [App\Http\Controllers\AdvertiseController::class, 'extend'])->name('user.advertisements.extend');
});

// Admin approve extension
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::post('/advertisements/{id}/approve-extension', [App\Http\Controllers\AdvertiseController::class, 'approveExtension'])->name('advertisements.approve-extension');

    // Extension routes
    Route::get('/advertisement-extensions', [AdvertiseController::class, 'extensionRequests'])
        ->name('advertisement-extensions.index');
    
    Route::get('/advertisement-extensions/{id}', [AdvertiseController::class, 'extensionShow'])
        ->name('advertisement-extensions.show');
    
    Route::post('/advertisement-extensions/{id}/approve', [AdvertiseController::class, 'approveExtension'])
        ->name('advertisement-extensions.approve');
    
    Route::post('/advertisement-extensions/{id}/reject', [AdvertiseController::class, 'rejectExtension'])
        ->name('advertisement-extensions.reject');

    });


// Shop routes (User)
Route::middleware(['auth'])->group(function () {
    Route::get('/list-your-shop', [ShopController::class, 'create'])->name('shop.create');
    Route::post('/shop/store', [ShopController::class, 'store'])->name('shop.store');
    Route::get('/shop/packages', [ShopController::class, 'getPromotionPackages'])->name('shop.packages');
    Route::post('/shop/payment/process', [ShopController::class, 'processPayment'])->name('shop.payment.process');
    Route::get('/user/shops', [ShopController::class, 'index'])->name('user.shops');

    Route::post('/shop/store-with-payment', [ShopController::class, 'storeWithPayment'])->name('shop.store-with-payment');
});


// Frontend shop routes (should be outside admin group)
Route::prefix('shops')->name('frontend.shops.')->group(function () {
    Route::get('/', [ShopController::class, 'frontendIndex'])->name('index');
    Route::get('/{id}', [ShopController::class, 'frontendShow'])->name('show');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Shop requests routes
    Route::prefix('shop-requests')->name('shop-requests.')->group(function () {
        Route::get('/', [ShopController::class, 'adminIndex'])->name('index');
        Route::get('/{id}', [ShopController::class, 'adminShow'])->name('show');
        Route::post('/{id}/approve', [ShopController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [ShopController::class, 'reject'])->name('reject');
    });
    
    // Bin routes (for all deleted items)
    Route::prefix('bin')->name('bin.')->group(function () {
        Route::get('/', [ShopController::class, 'bin'])->name('index');
        Route::get('/search', [ShopController::class, 'searchBin'])->name('search');
        Route::delete('/empty', [ShopController::class, 'emptyBin'])->name('empty');
    });
    
    // Restore and force delete routes (these work with specific IDs)
    Route::post('/shop-requests/{id}/restore', [ShopController::class, 'restore'])->name('shop-requests.restore');
    Route::delete('/shop-requests/{id}/force-delete', [ShopController::class, 'forceDelete'])->name('shop-requests.force-delete');
});

// For user dashboard shops
Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('/shops', [ShopController::class, 'userShops'])->name('shops.index');
    Route::get('/shops/{id}', [ShopController::class, 'userShopShow'])->name('shops.show');
    Route::get('/shops/{id}/edit', [ShopController::class, 'userShopEdit'])->name('shops.edit');
    Route::put('/shops/{id}', [ShopController::class, 'userShopUpdate'])->name('shops.update');
 Route::get('/shops/{id}/extend', [ShopController::class, 'extendShop'])->name('shops.extend');
    Route::post('/shops/extend/process', [ShopController::class, 'processShopExtension'])->name('shops.extend.process');
   
   
    });
    
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
   
    Route::post('/shop-extensions/{id}/approve', [ShopController::class, 'approveExtension'])
        ->name('shop-extensions.approve');
    
    Route::post('/shop-extensions/{id}/reject', [ShopController::class, 'rejectExtension'])
        ->name('shop-extensions.reject');
});
Route::get('/admin/bin', [BinController::class, 'bin'])->name('admin.bin');
 // In your web.php routes file

// Post routes
Route::post('/admin/posts/{id}/restore', [PostController::class, 'restore'])->name('admin.posts.restore');
Route::delete('/admin/posts/{id}/force-delete', [PostController::class, 'forceDelete'])->name('admin.posts.forceDelete');

// Shop routes
Route::post('/admin/shops/{id}/restore', [ShopController::class, 'restore'])->name('admin.shops.restore');
Route::delete('/admin/shops/{id}/force-delete', [ShopController::class, 'forceDelete'])->name('admin.shops.forceDelete');   
// Shop soft delete route
Route::delete('/admin/shops/{id}/soft-delete', [App\Http\Controllers\ShopController::class, 'softDelete'])->name('admin.shops.softDelete');
Route::delete('/admin/advertisements/{id}/soft-delete', [App\Http\Controllers\AdvertiseController::class, 'softDelete'])->name('admin.advertisements.softDelete');
Route::post('admin/advertisements/{id}/restore' ,[AdvertiseController::class, 'restore'])->name('admin.advertisements.restore');
Route::delete('/admin/advertisements/{id}/force-delete', [AdvertiseController::class, 'forceDelete'])->name('admin.advertisements.forceDelete');   
// Add this route if you don't have it already
Route::get('/ads/{id}/images', [PostController::class, 'getImages'])->name('ads.images');

//View Count
Route::post('/vehicle/track-view/{id}', [PostController::class, 'trackView'])->name('vehicle.track-view');

Route::middleware(['auth'])->group(function () {
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorite');
    Route::get('/favorites/check-status', [FavoriteController::class, 'checkStatus'])->name('favorites.check');
});
//Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorite')->middleware('auth');
