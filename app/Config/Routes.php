<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================================
// FRONT-END ROUTES (VIEW)
// =====================================================

// Landing Page
$routes->get('/', 'Home::index');

// File Serve - untuk mengakses foto dari writable/uploads
$routes->get('uploads/(:segment)/(:any)', 'FileServe::serveFile/$1/$2');

// Authentication Routes (VIEW)
$routes->get('register', 'Auth::registerView');
$routes->get('login', 'Auth::loginView');
$routes->get('logout', 'Auth::logoutView');
$routes->get('forgot-password', 'Auth::forgotPasswordView');
$routes->get('reset-password', 'Auth::resetPasswordView');

// Customer Routes (VIEW) - Protected
$routes->group('customer', ['filter' => 'customer'], function($routes) {
    $routes->get('dashboard', 'Customer::dashboard');
    $routes->get('booking', 'Customer::booking');
    $routes->get('profile', 'Customer::profile');
});

// Admin Routes (VIEW) - Protected
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('dashboard', 'Admin::dashboardView');
    $routes->get('layanan', 'Admin::layananView');
    $routes->get('booking', 'Admin::bookingView');
    $routes->get('customers', 'Admin::customersView');
    $routes->get('laporan', 'Admin::laporanView');
    $routes->get('profile', 'Admin::profileView');
});


// =====================================================
// API ROUTES - JSON RESPONSE
// =====================================================

$routes->group('api', function($routes) {
    
    // =====================================================
    // AUTH API (Public)
    // =====================================================
    $routes->post('auth/register', 'Auth::register');
    $routes->post('auth/login', 'Auth::login');
    $routes->post('auth/logout', 'Auth::logout');
    $routes->get('auth/me', 'Auth::me', ['filter' => 'auth']);
    $routes->post('auth/forgot-password', 'Auth::forgotPassword');
    $routes->post('auth/reset-password', 'Auth::resetPassword');

    // =====================================================
    // SERVICES API (Public - Tidak perlu login)
    // =====================================================
    $routes->get('services', 'CustomerController::getServices');
    $routes->get('services/(:num)', 'CustomerController::getServiceById/$1');

    // =====================================================
    // CUSTOMER API (Protected - Harus login sebagai customer)
    // =====================================================
    $routes->group('customer', ['filter' => 'customer'], function($routes) {
        $routes->post('bookings', 'Customer::createBooking');
        $routes->get('bookings', 'Customer::getMyBookings');
        $routes->get('bookings/(:num)', 'Customer::getBookingDetail/$1');
        $routes->post('bookings/(:num)/pickup', 'Customer::setPickupMethod/$1'); // Set metode pengambilan
        $routes->put('profile', 'Customer::updateProfile');
        $routes->post('change-password', 'Customer::changePassword');
    });

    // =====================================================
    // ADMIN API (Protected - Harus login sebagai admin)
    // =====================================================
    $routes->group('admin', ['filter' => 'admin'], function($routes) {
        
        // Services Management (CRUD)
        $routes->post('services', 'Admin::createService');
        $routes->put('services/(:num)', 'Admin::updateService/$1');
        $routes->delete('services/(:num)', 'Admin::deleteService/$1');
        
        // Bookings Management
        $routes->get('bookings', 'Admin::getAllBookings');
        $routes->get('bookings/status/(:segment)', 'Admin::getBookingsByStatus/$1');
        $routes->put('bookings/(:num)/status', 'Admin::updateBookingStatus/$1');
        $routes->post('bookings/(:num)/update-status', 'Admin::updateBookingStatusWithPhoto/$1');
        $routes->post('bookings/(:num)/reject', 'Admin::rejectBooking/$1'); // BARU: Reject booking dengan alasan
        $routes->post('bookings/(:num)/biaya-tambahan', 'Admin::addBiayaTambahan/$1');
        $routes->delete('bookings/(:num)', 'Admin::deleteBooking/$1');
        
        // Customers Management
        $routes->get('customers', 'Admin::getAllCustomers');
        $routes->post('customers', 'Admin::createCustomer');
        $routes->put('customers/(:num)', 'Admin::updateCustomer/$1');
        $routes->delete('customers/(:num)', 'Admin::deleteCustomer/$1');
        
        // Laporan
        $routes->get('laporan', 'Admin::getLaporan');
        
        // Profile Management
        $routes->put('profile', 'Admin::updateProfile');
        $routes->post('change-password', 'Admin::changePassword');
    });
});


// =====================================================
// FALLBACK ROUTE - 404
// =====================================================
$routes->set404Override(function() {
    return view('errors/html/error_404');
});
