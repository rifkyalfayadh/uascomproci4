<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Frontend (Public)
$routes->get('/', 'Frontend::home');
$routes->get('/home', 'Frontend::home');
$routes->get('/about', 'Frontend::about');
$routes->get('/services', 'Frontend::services');
$routes->get('/gallery', 'Frontend::gallery');
$routes->match(['get', 'post'], '/contact', 'Frontend::contact');

// Frontend - Products & Orders
$routes->get('/products', 'Product::index');
$routes->get('/product/(:num)', 'Product::detail/$1');

// Cart
$routes->get('/cart', 'Cart::index');
$routes->post('/cart/add/(:num)', 'Cart::add/$1');
$routes->post('/cart/update', 'Cart::update');
$routes->get('/cart/remove/(:num)', 'Cart::remove/$1');
$routes->get('/cart/clear', 'Cart::clear');

// Order
$routes->get('/order/create', 'Order::create');
$routes->get('/order/create/(:num)', 'Order::create/$1');
$routes->post('/order/store', 'Order::store');
$routes->get('/order/success/(:num)', 'Order::success/$1');
$routes->get('/order/status/(:any)', 'Order::status/$1');

// Payment (Midtrans)
$routes->get('/payment/checkout/(:num)', 'Payment::checkout/$1');
$routes->get('/payment/finish', 'Payment::finish');
$routes->get('/payment/unfinish', 'Payment::unfinish');
$routes->get('/payment/error', 'Payment::error');
$routes->match(['get', 'post', 'put', 'delete', 'head', 'options'], '/payment/webhook', 'Payment::webhook');

// Auth
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::processLogin');
$routes->get('/login/google', 'Auth::google');
$routes->get('/auth/google-callback', 'Auth::googleCallback');
$routes->get('/logout', 'Auth::logout', ['filter' => 'auth']);

// Admin (Protected)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    $routes->get('/profil-perusahaan', 'ProfilPerusahaan::index');
    $routes->get('/profil-perusahaan/edit/(:num)', 'ProfilPerusahaan::edit/$1');
    $routes->post('/profil-perusahaan/update/(:num)', 'ProfilPerusahaan::update/$1');

    $routes->get('/layanan', 'Layanan::index');
    $routes->get('/layanan/create', 'Layanan::create');
    $routes->post('/layanan/store', 'Layanan::store');
    $routes->get('/layanan/edit/(:num)', 'Layanan::edit/$1');
    $routes->post('/layanan/update/(:num)', 'Layanan::update/$1');
    $routes->get('/layanan/delete/(:num)', 'Layanan::delete/$1');

    $routes->get('/galeri', 'Galeri::index');
    $routes->get('/galeri/create', 'Galeri::create');
    $routes->post('/galeri/store', 'Galeri::store');
    $routes->get('/galeri/edit/(:num)', 'Galeri::edit/$1');
    $routes->post('/galeri/update/(:num)', 'Galeri::update/$1');
    $routes->get('/galeri/delete/(:num)', 'Galeri::delete/$1');

    $routes->get('/kontak-pesan', 'KontakPesan::index');
    $routes->get('/kontak-pesan/delete/(:num)', 'KontakPesan::delete/$1');

    $routes->get('/user-admin', 'UserAdmin::index');
    $routes->get('/user-admin/create', 'UserAdmin::create');
    $routes->post('/user-admin/store', 'UserAdmin::store');
    $routes->get('/user-admin/edit/(:num)', 'UserAdmin::edit/$1');
    $routes->post('/user-admin/update/(:num)', 'UserAdmin::update/$1');
    $routes->get('/user-admin/delete/(:num)', 'UserAdmin::delete/$1');

    // Admin - Products
    $routes->get('/produk', 'Produk::index');
    $routes->get('/produk/create', 'Produk::create');
    $routes->post('/produk/store', 'Produk::store');
    $routes->get('/produk/edit/(:num)', 'Produk::edit/$1');
    $routes->post('/produk/update/(:num)', 'Produk::update/$1');
    $routes->get('/produk/delete/(:num)', 'Produk::delete/$1');

    // Admin - Orders
    $routes->get('/order-masuk', 'OrderMasuk::index');
    $routes->get('/order-masuk/detail/(:num)', 'OrderMasuk::detail/$1');
    $routes->post('/order-masuk/update-status/(:num)', 'OrderMasuk::updateStatus/$1');
});
