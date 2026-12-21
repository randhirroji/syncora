<?php

    use Illuminate\Support\Facades\Route;

    use App\Http\Middleware\AdminAuth;


    use App\Http\Controllers\HomeController;
    use App\Http\Controllers\UserController;


    use App\Http\Controllers\Admin\AuthController;
    use App\Http\Controllers\Admin\DashboardController;
    use App\Http\Controllers\Admin\AdminController;
    use App\Http\Controllers\Admin\UsersController;
    use App\Http\Controllers\Admin\BrandController;
    use App\Http\Controllers\Admin\RoomController;
    use App\Http\Controllers\Admin\GalleryController;
    use App\Http\Controllers\Admin\HotelController;
    use App\Http\Controllers\Admin\ContactController;
    use App\Http\Controllers\Admin\BookingController;
    use App\Http\Controllers\Admin\PageController;
    use App\Http\Controllers\Admin\CustomerController;
    
    Route::get('admin', [AuthController::class, 'index'])->name('admin.index');
    Route::post('admin/dologin', [AuthController::class, 'dologin'])->name('admin.dologin');

    Route::name('admin.')
    ->prefix('admin')
    ->middleware(['adminAuth'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/list', [DashboardController::class, 'list'])->name('list');
        Route::get('/profile', [AdminController::class, 'index'])->name('profile');
        Route::post('/update-profile', [AdminController::class, 'updateProfile'])->name('update_profile');
        Route::get('/profile/change-password', [AdminController::class, 'changePassword'])->name('change_password');
        Route::post('/profile/update-password', [AdminController::class, 'updatePassword'])->name('updatePassword');
        Route::get('/profile/setting', [AdminController::class, 'setting'])->name('setting');
        Route::get('/profile/edit-setting', [AdminController::class, 'editSetting'])->name('editSetting');
        Route::get('/profile/update-setting', [AdminController::class, 'updateSetting'])->name('updateSetting');
        Route::get('/profile/logout', [AuthController::class, 'logout'])->name('logout');
        
        Route::get('/users', [UsersController::class, 'index'])->name('users');
        Route::get('/users/add', [UsersController::class, 'add'])->name('users.add');
        Route::post('/users/save', [UsersController::class, 'save'])->name('users.save');
        Route::get('/users/edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::post('/users/update', [UsersController::class, 'update'])->name('users.update');
        Route::get('/users/delete', [UsersController::class, 'delete'])->name('users.delete');
        Route::get('/users/change', [UsersController::class, 'change'])->name('users.change');

        Route::get('/contact', [ContactController::class, 'list'])->name('contact');
        Route::get('/contact/edit', [ContactController::class, 'edit'])->name('contact.edit');
        Route::post('/contact/update', [ContactController::class, 'update'])->name('contact.update');
        Route::get('/contact/delete', [ContactController::class, 'delete'])->name('contact.delete');

        Route::get('/booking', [BookingController::class, 'list'])->name('booking');
        Route::get('/booking/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
        Route::get('/booking/completed', [BookingController::class, 'completed'])->name('booking.completed');
        Route::get('/booking/details', [BookingController::class, 'details'])->name('booking.details');
        Route::get('/booking/download', [BookingController::class, 'download'])->name('booking.download');
        Route::post('/booking/assign', [BookingController::class, 'assign'])->name('booking.assign');
        Route::get('/booking/canceled', [BookingController::class, 'cancels'])->name('booking.canceled');
        Route::get('/booking/add', [BookingController::class, 'add'])->name('booking.add');
        Route::post('/booking/save', [BookingController::class, 'save'])->name('booking.save');
        Route::get('/booking/edit', [BookingController::class, 'edit'])->name('booking.edit');
        Route::post('/booking/update', [BookingController::class, 'update'])->name('booking.update');
        Route::get('/booking/delete', [BookingController::class, 'delete'])->name('booking.delete');

        Route::get('/page', [PageController::class, 'list'])->name('page');
        Route::get('/page/edit', [PageController::class, 'edit'])->name('page.edit');
        Route::post('/page/update', [PageController::class, 'update'])->name('page.update');

        Route::get('/customer', [CustomerController::class, 'list'])->name('customer');
        Route::get('/customer/edit', [CustomerController::class, 'edit'])->name('customer.edit');
        Route::post('/customer/update', [CustomerController::class, 'update'])->name('customer.update');

        Route::get('/brands', [BrandController::class, 'list'])->name('brands');
        Route::get('/brands/add', [BrandController::class, 'add'])->name('brands.add');
        Route::post('/brands/save', [BrandController::class, 'save'])->name('brands.save');
        Route::get('/brands/edit', [BrandController::class, 'edit'])->name('brands.edit');
        Route::post('/brands/update', [BrandController::class, 'update'])->name('brands.update');
        Route::get('/brands/delete', [BrandController::class, 'delete'])->name('brands.delete');
        Route::get('/brands/change', [BrandController::class, 'change'])->name('brands.change');

        Route::get('/gallery', [GalleryController::class, 'list'])->name('gallery');
        Route::get('/gallery/add', [GalleryController::class, 'add'])->name('gallery.add');
        Route::post('/gallery/save', [GalleryController::class, 'save'])->name('gallery.save');
        Route::get('/gallery/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
        Route::post('/gallery/update', [GalleryController::class, 'update'])->name('gallery.update');
        Route::get('/gallery/delete', [GalleryController::class, 'delete'])->name('gallery.delete');
        Route::get('/gallery/change', [GalleryController::class, 'change'])->name('gallery.change');
        
        Route::get('/rooms', [RoomController::class, 'list'])->name('rooms');
        Route::get('/rooms/add', [RoomController::class, 'add'])->name('rooms.add');
        Route::post('/rooms/save', [RoomController::class, 'save'])->name('rooms.save');
        Route::get('/rooms/edit', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::post('/rooms/update', [RoomController::class, 'update'])->name('rooms.update');
        Route::get('/rooms/delete', [RoomController::class, 'delete'])->name('rooms.delete');
        Route::get('/rooms/change', [RoomController::class, 'change'])->name('rooms.change');
        
        Route::get('/hotels', [HotelController::class, 'list'])->name('hotels');
        Route::get('/hotels/add', [HotelController::class, 'add'])->name('hotels.add');
        Route::post('/hotels/save', [HotelController::class, 'save'])->name('hotels.save');
        Route::get('/hotels/edit', [HotelController::class, 'edit'])->name('hotels.edit');
        Route::post('/hotels/update', [HotelController::class, 'update'])->name('hotels.update');
        Route::get('/hotels/delete', [HotelController::class, 'delete'])->name('hotels.delete');
        Route::get('/hotels/change', [HotelController::class, 'change'])->name('hotels.change');


    });

    Route::get('/', [HomeController::class, 'index'])->name('frontend.index');
    Route::post('/search', [HomeController::class, 'search'])->name('frontend.search');
    Route::get('/travel-information', [HomeController::class, 'travelInformation'])->name('frontend.travelInformation');
    Route::get('/brands', [HomeController::class, 'brands'])->name('frontend.brands');
    Route::get('/gallery', [HomeController::class, 'gallery'])->name('frontend.gallery');
    Route::get('/contact', [HomeController::class, 'contact'])->name('frontend.contact');
    Route::post('/contact-save', [HomeController::class, 'contact_save'])->name('frontend.contact_save');
    Route::get('/policy', [HomeController::class, 'policy'])->name('frontend.policy');
    Route::get('/terms', [HomeController::class, 'terms'])->name('frontend.terms');
    Route::get('/press', [HomeController::class, 'press'])->name('frontend.press');
    Route::get('/career', [HomeController::class, 'career'])->name('frontend.career');
    Route::get('/about', [HomeController::class, 'about'])->name('frontend.about');
    Route::get('/overview', [HomeController::class, 'overview'])->name('frontend.overview');
    Route::get('/overview/location', [HomeController::class, 'overview_location'])->name('frontend.overview_location');
    Route::get('/overview/gallery', [HomeController::class, 'overview_gallery'])->name('frontend.overview_gallery');
    Route::get('/overview/services', [HomeController::class, 'overview_services'])->name('frontend.overview_services');

    Route::get('/hotel', [HomeController::class, 'hotel'])->name('frontend.hotel');
    Route::get('/hotel-detail', [HomeController::class, 'hotel_detail'])->name('frontend.hotel_detail');
    Route::get('/checkout', [HomeController::class, 'checkout'])->name('frontend.checkout');
    Route::get('/checkout-success', [HomeController::class, 'checkout_success'])->name('frontend.checkout_success');
    Route::get('/select-room', [HomeController::class, 'select_room'])->name('frontend.select_room');
    Route::post('/save-checkout', [HomeController::class, 'save_checkout'])->name('frontend.save_checkout');


    Route::get('/four-square-holidayz-overview', [HomeController::class, 'fourSquareHolidayzOverview'])->name('frontend.fourSquareHolidayzOverview');
    Route::get('/four-square-lite-overview', [HomeController::class, 'fourSquareLiteOverview'])->name('frontend.fourSquareLiteOverview');

    Route::post('/login', [UserController::class, 'login'])->name('frontend.login');
    Route::post('/signup', [UserController::class, 'signup'])->name('frontend.signup');
    Route::post('/forgot-password', [UserController::class, 'forgot_password'])->name('frontend.forgot_password');

    Route::group(['middleware' => 'verifyMembership'], function () {
        Route::get('/my-profile', [UserController::class, 'my_profile'])->name('frontend.my_profile');
        Route::post('/update-my-profile', [UserController::class, 'update_my_profile'])->name('frontend.update_my_profile');
        Route::get('/my-trips', [UserController::class, 'my_trips'])->name('frontend.my_trips');
        Route::get('/my-trip-cancel', [UserController::class, 'my_trip_cancel'])->name('frontend.my_trip_cancel');
        Route::get('/my-trip-completed', [UserController::class, 'my_trip_completed'])->name('frontend.my_trip_completed');
        Route::get('/my-trip-details', [UserController::class, 'my_trip_details'])->name('frontend.my_trip_details');
        Route::get('/update-my-trips', [UserController::class, 'update_my_trips'])->name('frontend.update_my_trips');
        Route::get('/change-password', [UserController::class, 'change_password'])->name('frontend.change_password');
        Route::post('/update-change-password', [UserController::class, 'update_change_password'])->name('frontend.update_change_password');
        Route::get('/download-booking', [UserController::class, 'download_booking'])->name('frontend.download_booking');
        Route::get('/logout', [UserController::class, 'logout'])->name('frontend.logout');
    });
