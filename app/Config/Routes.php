<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
//Authentications 
$routes->get('/', 'Auth::index');
$routes->get('apply', 'Auth::apply');
$routes->post('signup', 'Auth::signup');
$routes->post('local_government', 'Auth::load_lgas');
$routes->post('signin', 'Auth::signin');
$routes->get('signin2', 'Auth::signin2');
$routes->get('logout', 'Auth::logout');
$routes->get('staff', 'Auth::staff');
$routes->get('landing', 'Auth::landing');
$routes->post('staff_data', 'Auth::staff_data');

//Payments 
$routes->get('form_payment', 'Payments::form_payment');

//Student Registration
$routes->get('student/register', 'StudentController::index');
$routes->post('student/register', 'StudentController::register');
$routes->get('landing', 'StudentController::landing_page');

//Applicants Accounnts
$routes->get('account', 'Account::index');
$routes->post('olevel', 'Account::olevel');
$routes->post('process_pin', 'Account::process_pin');
$routes->get('doc', 'Account::doc');
$routes->get('drop/(:any)', 'Account::drop_olevel/$1');
$routes->post('upload_doc', 'Account::upload_doc');
$routes->get('drop_doc/(:segment)', 'Account::drop_doc/$1');
$routes->get('receipt', 'Account::receipt');
$routes->get('print_form', 'Account::print_form');
$routes->get('passport', 'Account::passport');
$routes->post('upload_passport', 'Account::upload_passport');
$routes->get('changePassword', 'Account::changePassword');
$routes->post('changePswd', 'Account::changePswd');
$routes->get('contact', 'Account::contact');
$routes->post('save_contact', 'Account::save_contact');
//Admin operations
$routes->get('home', 'Admin::home');
$routes->get('home2', 'Admin::home2');
$routes->get('home3', 'Admin::home3');
$routes->get('pending', 'Admin::pending');
$routes->get('admitted', 'Admin::admitted');
$routes->get('rejected', 'Admin::rejected');
$routes->get('proposed', 'Admin::proposed');
$routes->get('admission_status/(:segment)/(:segment)', 'Admin::admission_status/$1/$2');
$routes->get('settings', 'Admin::settings');
$routes->get('update_session/(:segment)/(:segment)', 'Admin::update_session/$1/$2');
$routes->get('fetch-user', 'Admin::fetch_user');
$routes->post('getUserById', 'Admin::getUserById');
$routes->get('reset_password/(:segment)/(:segment)', 'Admin::reset_password/$1/$2');
$routes->get('change_program/(:segment)', 'Admin::change_program/$1');
$routes->post('update_program', 'Admin::update_program');
$routes->get('payments', 'Admin::payments');
$routes->get('reports', 'Admin::reports');
$routes->get('password', 'Admin::password');
$routes->post('change_password', 'Admin::change_password');
$routes->get('update_dept/(:segment)/(:segment)', 'Admin::update_dept/$1/$2');
$routes->get('pin_status', 'Admin::pin_status');
$routes->post('get_pin_status', 'Admin::get_pin_status');
$routes->post('download', 'Admin::download');
$routes->post('applicant_form', 'Admin::applicant_form');







