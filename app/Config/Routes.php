<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- Area Manager Routes ---
$routes->get('/', 'AreaManager\Auth::login');
$routes->post('areamanager/login', 'AreaManager\Auth::loginProcess');
$routes->get('areamanager/logout', 'AreaManager\Auth::logout');
$routes->get('areamanager/dashboard', 'AreaManager\Dashboard::index');
$routes->get('areamanager/my-products', 'AreaManager\Dashboard::myProducts');

// Area Manager Group Routes
$routes->group('areamanager/groups', function($routes) {
    $routes->get('/', 'AreaManager\Group::index');
    $routes->get('create', 'AreaManager\Group::create');
    $routes->post('store', 'AreaManager\Group::store');
    $routes->get('edit/(:num)', 'AreaManager\Group::edit/$1');
    $routes->post('update/(:num)', 'AreaManager\Group::update/$1');
    $routes->get('delete/(:num)', 'AreaManager\Group::delete/$1');
    $routes->get('view/(:num)', 'AreaManager\Group::view/$1'); 
    $routes->post('add-member/(:num)', 'AreaManager\Group::addMember/$1'); 
    $routes->get('delete-member/(:num)', 'AreaManager\Group::deleteMember/$1');
    
    // Member Detail & Payment
    $routes->get('member/(:num)', 'AreaManager\Group::memberDetail/$1');
    $routes->post('member/add-payment/(:num)', 'AreaManager\Group::addPayment/$1');
    $routes->get('member/(:num)/schedule', 'AreaManager\Group::viewSchedule/$1');
});

// --- Admin Routes ---
$routes->group('admin', function($routes) {
    $routes->get('/', 'Admin\Auth::login');
    $routes->get('login', 'Admin\Auth::login');
    $routes->post('login', 'Admin\Auth::loginProcess');
    $routes->get('logout', 'Admin\Auth::logout');
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('configuration', 'Admin\Dashboard::configuration');
    
    // Branch routes
    $routes->get('branch', 'Admin\Branch::index');
    $routes->get('branch/create', 'Admin\Branch::create');
    $routes->post('branch/store', 'Admin\Branch::store');
    $routes->get('branch/edit/(:num)', 'Admin\Branch::edit/$1');
    $routes->post('branch/update/(:num)', 'Admin\Branch::update/$1');
    $routes->get('branch/delete/(:num)', 'Admin\Branch::delete/$1');
    
    // Sub Admin routes
    $routes->get('subadmin', 'Admin\SubAdmin::index');
    $routes->get('subadmin/create', 'Admin\SubAdmin::create');
    $routes->post('subadmin/store', 'Admin\SubAdmin::store');
    $routes->get('subadmin/edit/(:num)', 'Admin\SubAdmin::edit/$1');
    $routes->post('subadmin/update/(:num)', 'Admin\SubAdmin::update/$1');
    $routes->get('subadmin/delete/(:num)', 'Admin\SubAdmin::delete/$1');
    
    // Product routes
    $routes->get('product', 'Admin\Product::index');
    $routes->get('product/create', 'Admin\Product::create');
    $routes->post('product/store', 'Admin\Product::store');
    $routes->get('product/edit/(:num)', 'Admin\Product::edit/$1');
    $routes->post('product/update/(:num)', 'Admin\Product::update/$1');
    $routes->get('product/delete/(:num)', 'Admin\Product::delete/$1');
    
    // Groups & Winner Selection
    $routes->get('groups', 'Admin\Group::index');
    $routes->get('groups/view/(:num)', 'Admin\Group::view/$1'); 
    $routes->get('group/select-winner', 'Admin\Group::selectWinner');
    $routes->get('group/get-available-months/(:num)', 'Admin\Group::getAvailableMonths/$1');
    $routes->get('group/get-eligible-members/(:num)/(:any)', 'Admin\Group::getEligibleMembers/$1/$2');
    $routes->post('group/process-winner-selection', 'Admin\Group::processWinnerSelection');
    $routes->get('groups/member/(:num)', 'Admin\Group::memberDetail/$1'); // ✅ Add this
    
    // Winner Selection Routes
    $routes->get('group/select-winner', 'Admin\Group::selectWinner');
    $routes->get('group/winners', 'Admin\Group::winnersList'); // ✅ New Route
    $routes->get('group/export-winners', 'Admin\Group::exportWinners'); // ✅ New Route
    
    
    $routes->post('group/process-winner-selection', 'Admin\Group::processWinnerSelection');
     $routes->get('group/select-winner', 'Admin\Group::selectWinner');
    $routes->get('group/get-groups-by-subadmin/(:num)', 'Admin\Group::getGroupsBySubAdmin/$1'); // ✅ Add this
    $routes->get('group/get-winner-months-by-group/(:num)', 'Admin\Group::getWinnerMonthsByGroup/$1'); // ✅ New Route
    
    $routes->post('group/process-winner-selection', 'Admin\Group::processWinnerSelection');
    $routes->get('groups/member/(:num)', 'AreaManager\Group::memberDetail/$1');
    $routes->get('configuration', 'Admin\Dashboard::configuration');
    $routes->post('dashboard/update-configuration', 'Admin\Dashboard::updateConfiguration'); // Add this line


    // --- Reports Routes ---
    $routes->get('reports', 'Admin\Reports::index'); // Main Reports Dashboard
    $routes->get('reports/members', 'Admin\Reports::members');
    $routes->get('reports/sponsored', 'Admin\Reports::sponsored');
    $routes->get('reports/wallet', 'Admin\Reports::wallet');
    $routes->get('reports/earnings', 'Admin\Reports::earnings'); // List for selection
    $routes->get('reports/earnings-detail/(:num)', 'Admin\Reports::earningDetail/$1'); // Individual detail
    $routes->get('reports/winners', 'Admin\Reports::winners');
    $routes->get('reports/defaulters', 'Admin\Reports::defaulters');
});