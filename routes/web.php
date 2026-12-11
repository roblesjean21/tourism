<?php

use Illuminate\Support\Facades\Route;

// Public Editorial & Discovery Routes
Route::get('/', 'HomeController@index')->name('home');
Route::get('/destinations', 'DestinationController@index')->name('destinations.index');
Route::get('/destinations/{id}', 'DestinationController@show')->name('destinations.show');
Route::get('/safety', 'SafetyController@publicIndex')->name('safety.public');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', 'AuthController@showLogin')->name('login');
    Route::post('/login', 'AuthController@login')->name('login.post');
    Route::get('/register', 'AuthController@showRegister')->name('register');
    Route::post('/register', 'AuthController@register')->name('register.post');
});
Route::get('/demo-login/{role}', 'AuthController@demoLogin')->name('demo.login');
Route::post('/logout', 'AuthController@logout')->name('logout')->middleware('auth');

// Module 1: Tourist / Visitor Module + Signed-In Discovery
Route::middleware(['auth', 'role:tourist'])->group(function () {
    Route::get('/app/destinations', 'DestinationController@workspaceIndex')->name('workspace.destinations.index');
    Route::get('/app/destinations/{id}', 'DestinationController@workspaceShow')->name('workspace.destinations.show');
    Route::get('/tourist/bookings', 'TouristController@bookings')->name('tourist.bookings');
    Route::post('/reservations', 'TouristController@storeReservation')->name('reservations.store');
    Route::post('/reservations/{id}/cancel', 'TouristController@cancelReservation')->name('reservations.cancel');
    Route::get('/tourist/profile', 'TouristController@profile')->name('tourist.profile');
    Route::post('/tourist/profile', 'TouristController@updateProfile')->name('tourist.profile.update');
    Route::post('/feedback', 'TouristController@storeFeedback')->name('feedback.store');
});

// Shared read-only safety advisories for Tourist & Local Vendor workspaces
Route::middleware(['auth', 'role:tourist,vendor'])->group(function () {
    Route::get('/app/safety', 'SafetyController@workspaceIndex')->name('workspace.safety');
});

// Module 2: Admin / LGU Module
Route::prefix('lgu')->name('lgu.')->middleware(['auth', 'role:admin_lgu'])->group(function () {
    Route::get('/dashboard', 'AdminLguController@dashboard')->name('dashboard');
    Route::get('/users', 'AdminLguController@users')->name('users');
    Route::post('/users/{id}/role', 'AdminLguController@updateUserRole')->name('users.role');
    Route::get('/vendors', 'AdminLguController@vendors')->name('vendors');
    Route::post('/vendors/{id}/status', 'AdminLguController@updateVendorStatus')->name('vendors.status');
    Route::get('/reports', 'AdminLguController@reports')->name('reports');
    Route::post('/reports', 'AdminLguController@generateReport')->name('reports.generate');
    Route::get('/reports/{id}/csv', 'AdminLguController@exportReportCsv')->name('reports.csv');
});

// Module 3: Destination Manager Module (also accessible to LGU Admin)
Route::prefix('manager')->name('manager.')->middleware(['auth', 'role:destination_manager,admin_lgu'])->group(function () {
    Route::get('/dashboard', 'DestinationManagerController@dashboard')->name('dashboard');
    Route::get('/destinations', 'DestinationManagerController@destinations')->name('destinations');
    Route::post('/destinations', 'DestinationManagerController@storeDestination')->name('destinations.store');
    Route::post('/destinations/{id}', 'DestinationManagerController@updateDestination')->name('destinations.update');
    Route::post('/destinations/{id}/delete', 'DestinationManagerController@deleteDestination')->name('destinations.delete');
    Route::post('/slots', 'DestinationManagerController@storeSlot')->name('slots.store');
    Route::post('/slots/{id}/delete', 'DestinationManagerController@deleteSlot')->name('slots.delete');
    Route::get('/reservations', 'DestinationManagerController@reservations')->name('reservations');
    Route::post('/reservations/{id}/status', 'DestinationManagerController@updateReservationStatus')->name('reservations.status');
    Route::get('/arrivals', 'DestinationManagerController@arrivals')->name('arrivals');
    Route::post('/arrivals', 'DestinationManagerController@storeArrival')->name('arrivals.store');
    Route::post('/arrivals/{id}/status', 'DestinationManagerController@updateArrivalStatus')->name('arrivals.status');
});

// Module 4: Local Vendor Module
Route::prefix('vendor')->name('vendor.')->middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/dashboard', 'VendorController@dashboard')->name('dashboard');
    Route::post('/profile', 'VendorController@saveProfile')->name('profile.save');
});

// Module 5: Safety / Emergency Personnel Module (also accessible to LGU Admin)
Route::prefix('safety')->name('safety.')->middleware(['auth', 'role:safety_personnel,admin_lgu'])->group(function () {
    Route::get('/dashboard', 'SafetyController@dashboard')->name('dashboard');
    Route::post('/alerts', 'SafetyController@storeAlert')->name('alerts.store');
    Route::post('/alerts/{id}/toggle', 'SafetyController@toggleAlertStatus')->name('alerts.toggle');
});
