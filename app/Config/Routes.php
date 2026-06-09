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
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

$routes->get('/', 'Home::index');

$routes->post('login', 'Login::login');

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
                
                // Existing Legacy Auto-Routes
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

// SMS inbound webhook
$routes->group('sms', function ($routes) {
    $routes->post('inbound', 'Sms::inbound');
});

defaultRoutes($routes);

/*
 * --------------------------------------------------------------------
 * Custom Logistics & Finance Routes 
 * (Endpoints not covered by defaultRoutes)
 * --------------------------------------------------------------------
 */

$routes->group('helpers', function($routes) {
    $routes->get('get_attachments', 'Helpers::get_attachments');
    $routes->post('delete_attachment', 'Helpers::delete_attachment');
    $routes->get('get_suggestions', 'Helpers::get_suggestions');
});

$routes->group('drivers', function($routes) {
    $routes->get('get_attachments', 'Drivers::get_attachments');
    $routes->post('delete_attachment', 'Drivers::delete_attachment');
    $routes->get('get_suggestions', 'Drivers::get_suggestions');
});

$routes->group('trucks', function($routes) {
    $routes->get('get_attachments', 'Trucks::get_attachments');
    $routes->post('delete_attachment', 'Trucks::delete_attachment');
    $routes->get('get_suggestions', 'Trucks::get_suggestions');
});

$routes->group('customers', function($routes) {
    $routes->get('get_attachments', 'Customers::get_attachments');
    $routes->post('delete_attachment', 'Customers::delete_attachment');
    $routes->get('get_suggestions', 'Customers::get_suggestions');
});

$routes->group('contracts', function($routes) {
    $routes->get('trip_summary', 'Contracts::trip_summary');
    $routes->get('get_suggestions', 'Contracts::get_suggestions');
    $routes->get('get_authorized_signatory', 'Contracts::get_authorized_signatory');
});

$routes->group('contract_billings', function($routes) {
    $routes->get('preview', 'Contract_billings::preview');
    $routes->get('get_contracts_with_unbilled', 'Contract_billings::get_contracts_with_unbilled');
    $routes->get('get_suggestions', 'Contract_billings::get_suggestions');
    $routes->post('create_batch', 'Contract_billings::create_batch');
});

$routes->group('contract_billing_payments', function($routes) {
    $routes->get('get_attachments', 'Contract_billing_payments::get_attachments');
    $routes->post('delete_attachment', 'Contract_billing_payments::delete_attachment');
});

$routes->group('trips', function($routes) {
    $routes->get('get_contract_trip_info', 'Trips::get_contract_trip_info');
    $routes->get('get_available_assets', 'Trips::get_available_assets');
    $routes->get('compute_billing', 'Trips::compute_billing');
    $routes->get('get_suggestions', 'Trips::get_suggestions');
    $routes->get('get_attachments', 'Trips::get_attachments');
    $routes->post('delete_attachment', 'Trips::delete_attachment');
    $routes->post('start', 'Trips::start');
    $routes->post('complete', 'Trips::complete');
});

$routes->group('cashdeposits', function($routes) {
    $routes->get('get_undeposited', 'CashDeposits::get_undeposited');
    $routes->get('get_attachments', 'CashDeposits::get_attachments');
    $routes->post('delete_attachment', 'CashDeposits::delete_attachment');
});

$routes->group('users', function($routes) {
    $routes->get('get_suggestions', 'Users::get_suggestions');
    $routes->get('get_drivers_suggestions', 'Users::get_drivers_suggestions');
});

$routes->post('test', 'Test::index');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}