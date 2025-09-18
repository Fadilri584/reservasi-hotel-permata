<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PaymentDetailController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\HeroImageController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GalleryController;


Route::get('/images/{filename}', function ($filename) {
    $path = base_path('images/' . $filename);

    if (!File::exists($path)) {
        abort(404);
    }

    $file = File::get($path);
    $type = File::mimeType($path);

    return Response::make($file, 200)->header("Content-Type", $type);
});

// =======================
// PUBLIC ROUTES (USER / FRONTEND)
// =======================
Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');
Route::get('/kamar', [FrontendController::class, 'kamar'])->name('frontend.kamar');
Route::get('/fasilitas', [FrontendController::class, 'fasilitas'])->name('frontend.fasilitas');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('frontend.kontak');
Route::post('/kontak/kirim', [FrontendController::class, 'kirimKontak'])->name('frontend.kontak.kirim');
Route::get('/invoice/{booking}', [FrontendController::class, 'invoice'])->name('frontend.invoice');
Route::get('/invoice/{booking}/pdf', [FrontendController::class, 'invoicePdf'])->name('frontend.invoice.pdf');
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('frontend.galeri');






// Booking routes khusus frontend
Route::get('/booking', [FrontendController::class, 'booking'])->name('frontend.booking');
Route::post('/booking', [FrontendController::class, 'storeBooking'])->name('frontend.storeBooking');

// =======================
// FALLBACK LOGIN ROUTE
// Untuk menghindari error: Route [login] not defined
// =======================
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// =======================
// ADMIN AUTH ROUTES
// =======================
Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// =======================
// ADMIN PANEL ROUTES (PROTECTED)
// =======================
Route::prefix('admin')->middleware('auth:admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Registrasi Admin
    Route::get('/registrasi', [AdminLoginController::class, 'registerForm'])->name('admin.register.form');
    Route::post('/registrasi', [AdminLoginController::class, 'register'])->name('admin.register');

    // CRUD Room Types
    Route::resource('room-types', RoomTypeController::class);

    // CRUD Rooms
    Route::resource('rooms', RoomController::class);

    // CRUD Guests
    Route::resource('guests', GuestController::class);

    // CRUD Bookings (admin)
    Route::resource('bookings', BookingController::class);
    Route::put('/bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::put('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    Route::get('/bookings/{booking}/invoice', [BookingController::class, 'invoice'])->name('bookings.invoice');
    Route::get('/bookings/{booking}/invoice/pdf', [BookingController::class, 'downloadInvoice'])->name('bookings.invoice.pdf');

    // CRUD Facilities
    Route::resource('facilities', FacilityController::class);

    // CRUD Payment Methods & Details
    Route::resource('payment-methods', PaymentMethodController::class);
    Route::resource('payment-details', PaymentDetailController::class);

    Route::resource('hero-images', HeroImageController::class)->middleware('auth');
    Route::get('/admin/hero_images', [HeroImageController::class, 'index'])->name('admin.hero_images.index');
    Route::resource('admins', AdminController::class);
    Route::get('profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::resource('admins', AdminController::class);
    Route::get('profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::resource('admins', AdminController::class)->except(['show']);
    Route::put('profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

    Route::resource('galleries', GalleryController::class);
    // routes/web.php

    Route::delete('/photos/{photo}', [RoomTypeController::class, 'destroyPhoto'])->name('admin.photos.destroy');

    


});
