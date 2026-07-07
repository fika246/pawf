<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes = Services::routes();

// -------------------------------------------
// Default Routes
// -------------------------------------------
$routes->get('/', 'Home::index');        // halaman depan
$routes->get('/about', 'Page::about');
$routes->get('/contact', 'Page::contact');
$routes->get('/faq', 'faqs::index');
$routes->get('/post', 'Post::index');    // halaman blog publik

// -------------------------------------------
// Virtual Even KPOP (simple site)
// -------------------------------------------
$routes->group('/', function($routes){


    // Single local unik sesuai permintaan
    // Konten KPOP memakai URL: /kpop

    // Virtual Even KPOP: dijadikan 1 local (tanpa prefix path)
    // '/' tetap milik Home::index, jadi halaman Virtual Even pakai hash/route terpisah.

    $routes->get('kpop', 'VirtualEvenKpop::index');

    // Sekalian matikan route section agar benar-benar hanya 1 halaman (/kpop)
    // (views lineup/schedule/tickets/faq/contact tetap ada, tapi tidak di-route)
    // $routes->get('lineup', 'VirtualEvenKpop::lineup');
    // $routes->get('schedule', 'VirtualEvenKpop::schedule');
    // $routes->get('tickets', 'VirtualEvenKpop::tickets');
    // $routes->get('faq', 'VirtualEvenKpop::faq');
    // $routes->get('contact', 'VirtualEvenKpop::contact');
});

// -------------------------------------------
// LOGIN / LOGOUT
// -------------------------------------------
$routes->get('login', 'PostAdmin::login');       // tampilkan form login
$routes->post('login', 'PostAdmin::login');      // proses login
$routes->get('logout', 'PostAdmin::logout');     // logout + destroy session

// -------------------------------------------
// ADMIN ROUTES (harus login dulu)
// -------------------------------------------
$routes->group('admin', function($routes){

    // Admin gatekeeper masih memakai session()->get('isLoggedIn') di controller.
    // Filter Myth:Auth LoginFilter sengaja tidak dipakai untuk menghindari konflik.

    // List & CRUD Post
    $routes->get('post', 'PostAdmin::index');                // list post
    $routes->get('post/new', 'PostAdmin::create');          // form create
    $routes->post('post/store', 'PostAdmin::store');        // submit create
    $routes->get('post/(:num)/edit', 'PostAdmin::edit/$1'); // form edit
    $routes->post('post/(:num)/update', 'PostAdmin::update/$1'); // submit edit
    $routes->get('post/(:num)/delete', 'PostAdmin::delete/$1');  // hapus
    $routes->get('post/(:num)/preview', 'PostAdmin::preview/$1'); // preview post

    // Setting (opsional)
    $routes->get('setting', 'PostAdmin::setting');           // halaman setting admin
});

// -------------------------------------------
// Optional: 404 override
// -------------------------------------------
$routes->set404Override(function(){
    echo view('errors/custom_404'); // bisa bikin view khusus 404
});