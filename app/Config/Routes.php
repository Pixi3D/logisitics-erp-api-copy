<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

// $routes->post('/login', 'Home::index');
$routes->group('login', static function ($routes) {
    $routes->post('', 'Login::index');
});

// $routes->post('/logout', 'Home::index');
$routes->group('logout', static function ($routes) {
    $routes->post('', 'Logout::index');
});

//pages routes
$routes->post('/pages/insert_pages', 'Pages::insert_pages');

//permissions routes
$routes->post('/permissions/insert_permissions', 'Permissions::insert_permissions');

//user routes
$routes->group('users', function($routes){
    $routes->post('show/(:num)', 'Users::show/$1');
});

// Used to add routes to template functions [get, create, update, delete]
function defaultRoutes($routes) {
    $controller_directory = APPPATH . 'Controllers';
    $controller_files = scandir($controller_directory);

    foreach ($controller_files as $file) {
        if (is_file($controller_directory . '/' . $file) && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $controller_name = pathinfo($file, PATHINFO_FILENAME);
            $resourceName = strtolower($controller_name);

            $routes->group($resourceName, function($routes) use ($controller_name) {
                $routes->get('get', $controller_name . '::get');
                $routes->post('create', $controller_name . '::create');
                $routes->post('create_multiple', $controller_name . '::create_multiple');
                $routes->post('update_multiple', $controller_name . '::update_multiple');
                $routes->post('update', $controller_name . '::update');
                $routes->post('delete', $controller_name . '::delete');
                $routes->post('reason', $controller_name . '::reason');
                $routes->post('claim', $controller_name . '::claim');
                $routes->post('change_password', $controller_name . '::change_password');
                $routes->post('change_status', $controller_name . '::change_status');
                $routes->get('get_specializations', $controller_name . '::get_specializations');
                $routes->get('get_cities', $controller_name . '::get_cities');
                $routes->get('get_hospitals', $controller_name . '::get_hospitals');
                $routes->post('validate_tin_or', $controller_name . '::validate_tin_or');
                $routes->post('update_gcash', $controller_name . '::update_gcash');
                $routes->post('update_maya', $controller_name . '::update_maya');
                $routes->post('update_atome', $controller_name . '::update_atome');
                $routes->get('get_patient_transaction', $controller_name . '::get_patient_transaction');
                $routes->get('get_general_reports', $controller_name . '::get_general_reports');
                $routes->get('get_patient_reports', $controller_name . '::get_patient_reports');
                $routes->get('get_gcash_transactions', $controller_name . '::get_gcash_transactions');
                $routes->get('get_medrep_transactions', $controller_name . '::get_medrep_transactions');
                $routes->get('get_hcp_transactions', $controller_name . '::get_hcp_transactions');
                $routes->post('generate_otp', $controller_name . '::generate_otp');
                $routes->post('forgot_password', $controller_name . '::forgot_password');
                $routes->get('get_performance_reports', $controller_name . '::get_performance_reports');
            });
        }
    }
}

// Custom Routes
// $routes->group('resource_name', function($routes) {
//     $routes->get('get', 'Controller_names::get');
//     $routes->post('post', 'Controller_names::post');
// });

// USERS
$routes->get('users/index',   'Users::index');
$routes->post('users/create', 'Users::create');
$routes->post('users/update', 'Users::update');
$routes->post('users/delete', 'Users::delete');
$routes->get('users/get_suggestions', 'Users::get_suggestions');
$routes->get('users/get_drivers_suggestions', 'Users::get_drivers_suggestions');
// SMS inbound webhook — called by MAXXtext when a patient sends an SMS
$routes->group('sms', function ($routes) {
    $routes->post('inbound', 'Sms::inbound');
});

defaultRoutes($routes);


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}