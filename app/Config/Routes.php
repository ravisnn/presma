<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', static fn () => redirect()->to('index'));
$routes->get('/php', 'Public\HomeController::php');
$routes->get('/index', 'Public\HomeController::index', ['filter' => 'alreadyLoggedIn']);
$routes->get('/prestasi', 'Public\HomeController::prestasi');
$routes->get('/contact', 'Public\HomeController::contact');
$routes->get('/login', 'Auth\LoginController::login', ['filter' => 'alreadyLoggedIn']);
$routes->post('/login_action', 'Auth\LoginController::login_action');
$routes->get('forgot_password', 'Auth\ForgotPasswordController::index');
$routes->post('forgot_password/sendResetLink', 'Auth\ForgotPasswordController::sendResetLink');
$routes->get('reset_password/(:any)', 'Auth\ForgotPasswordController::resetPassword/$1');
$routes->post('forgot_password/updatePassword', 'Auth\ForgotPasswordController::updatePassword');
$routes->get('/dashboard_admin', 'Admin\DashboardController::dashboard_admin', ['filter' => 'auth']);
$routes->get('/dashboard_mahasiswa', 'Mahasiswa\DashboardController::dashboard_mahasiswa', ['filter' => 'auth']);
$routes->get('/cek_prestasi', 'Mahasiswa\DashboardController::cek_prestasi', ['filter' => 'auth']);
$routes->get('/report', 'Mahasiswa\ReportController::report', ['filter' => 'auth']);
$routes->post('/report_submit', 'Mahasiswa\ReportController::report_submit');
$routes->get('/logout', 'Auth\LoginController::logout');
$routes->get('/form', 'Admin\PrestasiController::form', ['filter' => 'auth']);
$routes->post('/form_submit', 'Admin\PrestasiController::submit');
$routes->post('/update_prestasi', 'Admin\PrestasiController::update');
$routes->post('/update_dashboard', 'Admin\DashboardController::update_dashboard');
$routes->post('/update_mahasiswa', 'Mahasiswa\DashboardController::update_mahasiswa');
$routes->post('/update_admin', 'Admin\UserController::update_admin');
$routes->post('/delete_prestasi', 'Admin\PrestasiController::delete');
$routes->post('/delete_admin', 'Admin\UserController::delete_admin');
$routes->get('/table', 'Admin\PrestasiController::table', ['filter' => 'auth']);
$routes->get('/blog/(:num)', 'Public\HomeController::blog/$1');
$routes->get('/form_admin', 'Admin\UserController::form_admin', ['filter' => 'auth']);
$routes->post('/form_submit_admin', 'Admin\UserController::form_submit_admin');
$routes->get('/table_admin', 'Admin\UserController::table_admin', ['filter' => 'auth']);
