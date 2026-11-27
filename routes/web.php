<?php

use App\Http\Controllers\Backend\AboutUsController;
use App\Http\Controllers\Backend\Admin\AdminController;
use App\Http\Controllers\Backend\AirlinesController;
use App\Http\Controllers\Backend\StatusController;
use App\Http\Controllers\Backend\BannerVideoController;
use App\Http\Controllers\Backend\BreadcrumbController;
use App\Http\Controllers\Backend\CacheController;
use App\Http\Controllers\Backend\SiteAnalyticsController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\ExclusiveOffersController;
use App\Http\Controllers\Backend\FlightBookingController;
use App\Http\Controllers\Backend\HotelBookingController;
use App\Http\Controllers\Backend\HotelController;
use App\Http\Controllers\Backend\HotelRoomController;
use App\Http\Controllers\Backend\NewsTickerController;
use App\Http\Controllers\Backend\OurTeamController;
use App\Http\Controllers\Backend\PopUpImageController;
use App\Http\Controllers\Backend\Settings\SettingController;
use App\Http\Controllers\Backend\TourPackageController;
use App\Http\Controllers\Backend\TourPackageGalleryController;
use App\Http\Controllers\Backend\UmrahHajjController;
use App\Http\Controllers\Backend\VisaController;

use App\Http\Controllers\Frontend\FlightSearchController;

use App\Http\Controllers\Frontend\CountryController;

use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\HotelSearchController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Frontend\VisaSearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Artisan;

Route::get('/clear-cache', function () {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return redirect()->route('frontend.index');
});

// ############################## Routes for frontend ##############################
Route::group(
    [
        'middleware' => ['web'],
    ],
    function () {
        // Home Route
        Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
        // Contact Message Store Route
        Route::post('/admin/contact/store', [ContactController::class, 'ContactStore'])->name('admin.contact.store');

        Route::group(
            [
                'prefix' => '',
                'controller' => FrontendController::class,
                'as' => 'frontend.',
            ],
            function () {
                Route::get('/contact-us', 'ContactUs')->name('contact.us');
                Route::get('/about-us', 'AboutUs')->name('about.us');
                Route::get('/privacy-policy', 'PrivacyPolicy')->name('privacy.policy');
                Route::get('/terms-conditions', 'TermsConditions')->name('terms.conditions');
                Route::get('/team', 'TeamList')->name('team.list');
                Route::get('/flight', 'Flight')->name('flight');
                Route::get('/hotel', 'Hotel')->name('hotel');
                Route::get('/hotel/{slug}', 'HotelDetails')->name('hotel.details');
                Route::get('/visa', 'Visa')->name('visa');
                Route::get('/confirm-hotel-booking/{id}', 'ConfirmHotelBooking')->name('confirm.hotel.booking');

                Route::get('/explore/bangladesh', 'ExploreBangladesh')->name('explore.bangladesh');
                Route::get('/flight/details', 'FlightDetails')->name('flight.details');
                //Visa
                Route::get('/visa/{country_name}-{visa_type}', 'VisaDetails')->name('visa.details');
                Route::post('/visa/confirmation/store', 'VisaConfirmationStore')->name('visa.confirmation.store');

                Route::post('/get-search-hotel', 'GetSearchHotel')->name('get.search.hotel');
                Route::get('/hotels/available/{city}', 'HotelsAvailable')->name('hotels.available');

                Route::get('/flight/confirmation/note', 'FlightConfirmationNote')->name('flight.confirmation.note');

                // Umrah Hajj
                Route::get('/umrah-hajj', 'UmrahHajjDetails')->name('umrah.hajj');
                Route::post('/umrah-hajj/confirmation/store', 'UmrahHajjConfirmationStore')->name('umrah.hajj.confirmation.store');

                //Tour Package
                Route::get('/tour-package', 'TourPackage')->name('tour.package');
                Route::get('/tour-package-details/{slug}', 'TourPackageDetails')->name('tour.package.details');
                Route::post('/tour-package/confirmation/store', 'TourPackageConfirmationStore')->name('tour.package.confirmation.store');

                // Airlines
                Route::get('/airline/{slug}', 'AirlineDetails')->name('airline.details');
            },
        );

        // User All Routes
        Route::group(
            [
                'prefix' => '',
                'controller' => UserController::class,
                'as' => 'user.',
            ],
            function () {
                Route::post('/registration/store', 'UserRegistrationStore')->name('registration.store');
                Route::post('/user/logout', 'UserLogout')->name('logout');
            },
        );
    },
);

// ############################## Routes for admins ##############################
Route::group(
    [
        'prefix' => 'admin',
        'middleware' => [RoleMiddleware::class . ':admin'],
        'as' => 'admin.',
    ],
    function () {
        // Global Status Update
        Route::post('/status/update', [StatusController::class, 'update'])->name('status.update');

        // Admin Dashboard
        Route::controller(AdminController::class)->group(function () {
            Route::get('/dashboard', 'AdminDashboard')->name('dashboard');
            Route::get('/logout', 'AdminLogout')->name('logout');
            Route::get('/profile', 'AdminProfile')->name('profile');
            Route::post('/profile/update', 'AdminProfileUpdate')->name('profile.update');
            Route::post('/password/update', 'AdminPasswordUpdate')->name('password.update');
        });

        // Clear Cache
        Route::get('/cache', [CacheController::class, 'index'])->name('cache.index');
        Route::post('/cache/clear', [CacheController::class, 'clear'])->name('cache.clear');

        // Site Analytics
        Route::get('/analytics', [SiteAnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/{type}', [SiteAnalyticsController::class, 'all'])->name('analytics.all');

        // Hotel All Routes
        Route::group(
            [
                'prefix' => 'hotel',
                'controller' => HotelController::class,
                'as' => 'hotel.',
            ],
            function () {
                Route::get('/list', 'HotelList')->name('list');
                Route::get('/add', 'HotelAdd')->name('add');
                Route::post('/store', 'HotelStore')->name('store');
                Route::get('/edit/{id}', 'HotelEdit')->name('edit');
                Route::post('/update', 'HotelUpdate')->name('update');
                Route::get('/delete/{id}', 'HotelDelete')->name('delete');
            },
        );

        // Hotel Room All Routes
        Route::group(
            [
                'prefix' => 'hotel-room',
                'controller' => HotelRoomController::class,
                'as' => 'hotel-room.',
            ],
            function () {
                Route::get('/list', 'HotelRoomList')->name('list');
                Route::get('/add', 'HotelRoomAdd')->name('add');
                Route::post('/store', 'HotelRoomStore')->name('store');
                Route::get('/edit/{id}', 'HotelRoomEdit')->name('edit');
                Route::post('/update', 'HotelRoomUpdate')->name('update');
                Route::get('/delete/{id}', 'HotelRoomDelete')->name('delete');
            },
        );

        // Hotel Booking All Routes
        Route::group(
            [
                'prefix' => 'hotel-booking',
                'controller' => HotelBookingController::class,
                'as' => 'hotel-booking.',
            ],
            function () {
                Route::get('/list', 'HotelBookingList')->name('list');
                Route::get('/add', 'HotelBookingAdd')->name('add');
                Route::post('/store', 'HotelBookingStore')->name('store');
                Route::get('/edit/{id}', 'HotelBookingEdit')->name('edit');
                Route::post('/update', 'HotelBookingUpdate')->name('update');
                Route::get('/delete/{id}', 'HotelBookingDelete')->name('delete');
                Route::post('/get-rooms-by-hotel', 'GetRoomsByHotel')->name('get-rooms-by-hotel');
                // Route::post('/show-total-price', 'ShowTotalPrice')->name('show-total-price');
            },
        );

        // Setting All Routes
        Route::group(
            [
                'prefix' => 'setting',
                'controller' => SettingController::class,
                'as' => 'setting.',
            ],
            function () {
                Route::get('/font-awesome', 'FontAwesome')->name('font-awesome');
                Route::get('/search-icons', 'searchIcons')->name('search-icons');
                Route::get('/edit/{id}', 'SettingEdit')->name('edit');
                Route::post('/update', 'SettingUpdate')->name('update');
            },
        );

        // Contact Message All Routes
        Route::group(
            [
                'prefix' => 'contact',
                'controller' => ContactController::class,
                'as' => 'contact.',
            ],
            function () {
                Route::get('/list', 'ContactList')->name('list');
                Route::get('/delete/{id}', 'ContactDelete')->name('delete');
                Route::post('/contact/delete-selected', 'deleteSelected')->name('deleteSelected');
            },
        );

        // About Us All Routes
        Route::group(
            [
                'prefix' => 'about-us',
                'controller' => AboutUsController::class,
                'as' => 'about-us.',
            ],
            function () {
                Route::get('/list', 'AboutUsList')->name('list');
                Route::get('/edit/{id}', 'AboutUsEdit')->name('edit');
                Route::post('/update', 'AboutUsUpdate')->name('update');
            },
        );

        // Who We Are? All Routes
        Route::group(
            [
                'prefix' => 'who-we-are',
                'controller' => AboutUsController::class,
                'as' => 'who-we-are.',
            ],
            function () {
                Route::get('/list', 'WhoWeAreList')->name('list');
                Route::get('/edit/{id}', 'WhoWeAreEdit')->name('edit');
                Route::post('/update', 'WhoWeAreUpdate')->name('update');
            },
        );

        // What We Do? All Routes
        Route::group(
            [
                'prefix' => 'what-we-do',
                'controller' => AboutUsController::class,
                'as' => 'what-we-do.',
            ],
            function () {
                Route::get('/list', 'WhatWeDoList')->name('list');
                Route::get('/edit/{id}', 'WhatWeDoEdit')->name('edit');
                Route::post('/update', 'WhatWeDoUpdate')->name('update');
            },
        );

        // Our Mission All Routes
        Route::group(
            [
                'prefix' => 'our-mission',
                'controller' => AboutUsController::class,
                'as' => 'our-mission.',
            ],
            function () {
                Route::get('/list', 'OurMissionList')->name('list');
                Route::get('/edit/{id}', 'OurMissionEdit')->name('edit');
                Route::post('/update', 'OurMissionUpdate')->name('update');
            },
        );

        // Our Team All Routes
        Route::group(
            [
                'prefix' => 'our-team',
                'controller' => OurTeamController::class,
                'as' => 'our-team.',
            ],
            function () {
                Route::get('/list', 'OurTeamList')->name('list');
                Route::get('/add', 'OurTeamAdd')->name('add');
                Route::post('/store', 'OurTeamStore')->name('store');
                Route::get('/edit/{id}', 'OurTeamEdit')->name('edit');
                Route::post('/update', 'OurTeamUpdate')->name('update');
                Route::get('/delete/{id}', 'OurTeamDelete')->name('delete');
            },
        );

        // Visa All Routes
        Route::group(
            [
                'prefix' => 'visa',
                'controller' => VisaController::class,
                'as' => 'visa.',
            ],
            function () {
                Route::get('/list', 'VisaList')->name('list');
                Route::get('/add', 'VisaAdd')->name('add');
                Route::post('/store', 'VisaStore')->name('store');
                Route::get('/edit/{id}', 'VisaEdit')->name('edit');
                Route::post('/update', 'VisaUpdate')->name('update');
                Route::get('/delete/{id}', 'VisaDelete')->name('delete');

                Route::get('/confirmation/list', 'VisaConfirmationList')->name('confirmation.list');
                Route::post('/confirmation/status/update', 'VisaConfirmationStatusUpdate')->name('confirmation.status.update');
                Route::get('/confirmation/delete/{id}', 'VisaConfirmationDelete')->name('confirmation.delete');
                Route::post('/confirmation/delete-selected', 'VisaConfirmationDeleteSelected')->name('confirmation.deleteSelected');
            },
        );

        // Career All Routes
        Route::group(
            [
                'prefix' => 'flight_booking',
                'controller' => FlightBookingController::class,
                'as' => 'flight_booking.',
            ],
            function () {
                Route::get('/list', 'FlightBookingList')->name('list');
                // Route::get('/add', 'CareerAdd')->name('add');
                Route::post('/store', 'FlightBookingStore')->name('store');
                // Route::get('/edit/{id}', 'CareerEdit')->name('edit');
                Route::post('/update', 'FlightBookingUpdate')->name('update');
                Route::get('/delete/{id}', 'FlightBookingDelete')->name('delete');
            },
        );

        // Umrah Hajj All Routes
        Route::group(
            [
                'prefix' => 'umrah-hajj',
                'controller' => UmrahHajjController::class,
                'as' => 'umrah.hajj.',
            ],
            function () {
                Route::get('/edit/{id}', 'UmrahHajjEdit')->name('edit');
                Route::post('/update', 'UmrahHajjUpdate')->name('update');

                Route::get('/confirmation/list', 'UmrahHajjConfirmationList')->name('confirmation.list');
                Route::post('/confirmation/status/update', 'UmrahHajjConfirmationStatusUpdate')->name('confirmation.status.update');
                Route::get('/confirmation/delete/{id}', 'UmrahHajjConfirmationDelete')->name('confirmation.delete');
                Route::post('/confirmation/delete-selected', 'UmrahHajjConfirmationDeleteSelected')->name('confirmation.deleteSelected');
            },
        );

        // Tour Package All Routes
        Route::group(
            [
                'prefix' => 'tour-package',
                'controller' => TourPackageController::class,
                'as' => 'tour.package.',
            ],
            function () {
                Route::get('/list', 'TourPackageList')->name('list');
                Route::get('/add', 'TourPackageAdd')->name('add');
                Route::post('/store', 'TourPackageStore')->name('store');
                Route::get('/edit/{id}', 'TourPackageEdit')->name('edit');
                Route::post('/update', 'TourPackageUpdate')->name('update');
                Route::get('/delete/{id}', 'TourPackageDelete')->name('delete');

                Route::get('/confirmation/list', 'TourPackageConfirmationList')->name('confirmation.list');
                Route::post('/confirmation/status/update', 'TourPackageConfirmationStatusUpdate')->name('confirmation.status.update');
                Route::get('/confirmation/delete/{id}', 'TourPackageConfirmationDelete')->name('confirmation.delete');
                Route::post('/confirmation/delete-selected', 'TourPackageConfirmationDeleteSelected')->name('confirmation.deleteSelected');
            },
        );

        // Tour Package Gallery All Routes
        Route::group(
            [
                'prefix' => 'tour_gallery',
                'controller' => TourPackageGalleryController::class,
                'as' => 'tour_gallery.',
            ],
            function () {
                Route::get('/list', 'TourGalleryList')->name('list');
                Route::get('/add', 'TourGalleryAdd')->name('add');
                Route::post('/store', 'TourGalleryStore')->name('store');
                Route::get('/edit/{id}', 'TourGalleryEdit')->name('edit');
                Route::post('/update', 'TourGalleryUpdate')->name('update');
                Route::get('/delete/{id}', 'TourGalleryDelete')->name('delete');
                Route::get('/delete/single/{id}', 'TourGalleryDeleteSingle')->name('delete_single');
            },
        );

        // Breadcrumb All Routes
        Route::group(
            [
                'prefix' => 'breadcrumb',
                'controller' => BreadcrumbController::class,
                'as' => 'breadcrumb.',
            ],
            function () {
                Route::get('/list', 'BreadcrumbList')->name('list');
                Route::get('/edit/{id}', 'BreadcrumbEdit')->name('edit');
                Route::post('/update', 'BreadcrumbUpdate')->name('update');
            },
        );

        // Popup Image All Routes
        Route::group(
            [
                'prefix' => 'popup_image',
                'controller' => PopUpImageController::class,
                'as' => 'popup_image.',
            ],
            function () {
                Route::get('/list', 'PopUpImageList')->name('list');
                Route::get('/edit/{id}', 'PopUpImageEdit')->name('edit');
                Route::post('/update', 'PopUpImageUpdate')->name('update');
            },
        );

        // Exclusive Offers All Routes
        Route::group(
            [
                'prefix' => 'exclusive_offers',
                'controller' => ExclusiveOffersController::class,
                'as' => 'exclusive_offers.',
            ],
            function () {
                Route::get('/list', 'ExclusiveOffersList')->name('list');
                Route::get('/add', 'ExclusiveOffersAdd')->name('add');
                Route::post('/store', 'ExclusiveOffersStore')->name('store');
                Route::get('/edit/{id}', 'ExclusiveOffersEdit')->name('edit');
                Route::post('/update', 'ExclusiveOffersUpdate')->name('update');
                Route::get('/delete/{id}', 'ExclusiveOffersDelete')->name('delete');
            },
        );

        // News Ticker All Routes
        Route::group(
            [
                'prefix' => 'news_ticker',
                'controller' => NewsTickerController::class,
                'as' => 'news_ticker.',
            ],
            function () {
                Route::get('/list', 'NewsTickerList')->name('list');
                Route::get('/add', 'NewsTickerAdd')->name('add');
                Route::post('/store', 'NewsTickerStore')->name('store');
                Route::get('/edit/{id}', 'NewsTickerEdit')->name('edit');
                Route::post('/update', 'NewsTickerUpdate')->name('update');
                Route::get('/delete/{id}', 'NewsTickerDelete')->name('delete');
            },
        );

        // Banner Video All Routes
        Route::group(
            [
                'prefix' => 'banner_video',
                'controller' => BannerVideoController::class,
                'as' => 'banner_video.',
            ],
            function () {
                // Route::get('/list', 'BannerVideoList')->name('list');
                Route::get('/edit/{id}', 'BannerVideoEdit')->name('edit');
                Route::post('/update', 'BannerVideoUpdate')->name('update');
            },
        );

        // Airlines All Routes
        Route::group(
            [
                'prefix' => 'airlines',
                'controller' => AirlinesController::class,
                'as' => 'airlines.',
            ],
            function () {
                Route::get('/list', 'AirlineList')->name('list');
                Route::get('/add', 'AirlineAdd')->name('add');
                Route::post('/store', 'AirlineStore')->name('store');
                Route::get('/edit/{id}', 'AirlineEdit')->name('edit');
                Route::post('/update', 'AirlineUpdate')->name('update');
                Route::get('/delete/{id}', 'AirlineDelete')->name('delete');
            },
        );
    },
);

// ############################## Routes for Frontend Dashboard ##############################
Route::middleware('auth')->group(function () {
    // User All Routes
    Route::controller(UserController::class)->group(function () {
        Route::get('/user/profile', 'UserProfile')->name('user.profile');
        Route::post('/user/profile/store', 'UserProfileStore')->name('user.profile.store');
        Route::post('/user/profile/update', 'UserProfileUpdate')->name('user.profile.update');
        Route::post('/user/password/update', 'UserPasswordUpdate')->name('user.password.update');
    });

    // Frontend Hotel Booking All Routes
    Route::controller(FrontendController::class)->group(function () {
        Route::post('/frontend/hotel-booking/store', 'FrontendHotelBookingStore')->name('frontend.hotel-booking.store');
    });
});

Route::post('/admin/hotel-booking/show-total-price', [HotelBookingController::class, 'showTotalPrice'])->name('admin.hotel-booking.show-total-price');
// ->middleware('auth');

Route::post('/user/login', [UserController::class, 'UserLogin'])->name('user.login');
Route::post('/hotel/booking/login', [UserController::class, 'HotelBookingLogin'])->name('hotel.booking.login');

Route::get('/frontend/user/login', [UserController::class, 'FrontendUserLogin'])->name('frontend.user.login');
Route::get('/frontend/user/register', [UserController::class, 'FrontendUserRegister'])->name('frontend.user.register');
Route::post('/frontend/user/registration/store', [UserController::class, 'FrontendUserRegisterStore'])->name('frontend.user.registration.store');

Route::get('/hotels/search', [HotelSearchController::class, 'search'])->name('frontend.hotel.search');

Route::get('/visa/search', [VisaSearchController::class, 'search'])->name('frontend.visa.search');

Route::get('/flight/search', [FlightSearchController::class, 'search'])->name('frontend.flight.search');

Route::post('/frontend/flight-booking/store', [FrontendController::class, 'FrontendFlightBookingStore'])->name('frontend.flight-booking.store');

Route::get('/countries', [CountryController::class, 'index']);

Route::post('/countries/search', [CountryController::class, 'search'])->name('countries.search');

require __DIR__ . '/auth.php';

Route::get('admin/login', function () {
    if (Auth::guard('admin')->check()) {
        return redirect('admin/dashboard');
    }
    return view('auth.login'); // Adjust the view name based on your setup
})->name('login');
