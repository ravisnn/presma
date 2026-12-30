<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Definisi route aplikasi Presma.
 * - Route publik: bisa diakses tanpa login.
 * - Route dengan filter 'alreadyLoggedIn': hanya untuk guest (sudah login akan diarahkan).
 * - Route dengan filter 'auth': wajib login.
 */

// -----------------------------------------------------------------------------
// Halaman publik
// -----------------------------------------------------------------------------
$routes->get('/', static fn () => redirect()->to('index')); // Root URL diarahkan ke halaman index
$routes->get('/php', 'Public\HomeController::php'); // Halaman info PHP (publik)
$routes->get('/index', 'Public\HomeController::index'); // Halaman beranda publik
$routes->get('/prestasi', 'Public\HomeController::prestasi'); // Daftar prestasi publik
$routes->get('/contact', 'Public\HomeController::contact'); // Halaman kontak publik
$routes->get('/blog/(:num)', 'Public\HomeController::blog/$1'); // Detail blog/prestasi berdasarkan ID

// -----------------------------------------------------------------------------
// Autentikasi (login/logout)
// -----------------------------------------------------------------------------
$routes->get('/login', 'Auth\LoginController::login', ['filter' => 'alreadyLoggedIn']); // Form login (guest only)
$routes->post('/login_action', 'Auth\LoginController::login_action', ['filter' => 'alreadyLoggedIn']); // Proses login
$routes->get('/logout', 'Auth\LoginController::logout'); // Logout dan hapus session

// -----------------------------------------------------------------------------
// Lupa password / reset password
// -----------------------------------------------------------------------------
$routes->get('forgot_password', 'Auth\ForgotPasswordController::index'); // Form lupa password
$routes->post('forgot_password/sendResetLink', 'Auth\ForgotPasswordController::sendResetLink'); // Kirim link reset ke email
$routes->get('reset_password/(:any)', 'Auth\ForgotPasswordController::resetPassword/$1'); // Form reset password dengan token
$routes->post('forgot_password/updatePassword', 'Auth\ForgotPasswordController::updatePassword'); // Simpan password baru

// -----------------------------------------------------------------------------
// Dashboard (wajib login)
// -----------------------------------------------------------------------------
$routes->get('/dashboard_admin', 'Admin\DashboardController::dashboard_admin', ['filter' => 'auth']); // Dashboard admin
$routes->get('/dashboard_mahasiswa', 'Mahasiswa\DashboardController::dashboard_mahasiswa', ['filter' => 'auth']); // Dashboard mahasiswa
$routes->get('/cek_prestasi', 'Mahasiswa\DashboardController::cek_prestasi', ['filter' => 'auth']); // Halaman cek prestasi mahasiswa

// -----------------------------------------------------------------------------
// Laporan mahasiswa
// -----------------------------------------------------------------------------
$routes->get('/report', 'Mahasiswa\ReportController::report', ['filter' => 'auth']); // Form laporan mahasiswa
$routes->post('/report_submit', 'Mahasiswa\ReportController::report_submit'); // Proses submit laporan

// -----------------------------------------------------------------------------
// Manajemen prestasi (admin)
// -----------------------------------------------------------------------------
$routes->get('/form', 'Admin\PrestasiController::form', ['filter' => 'auth']); // Form tambah prestasi
$routes->post('/form_submit', 'Admin\PrestasiController::submit'); // Simpan prestasi baru
$routes->post('/update_prestasi', 'Admin\PrestasiController::update'); // Update data prestasi
$routes->post('/delete_prestasi', 'Admin\PrestasiController::delete'); // Hapus data prestasi
$routes->get('/table', 'Admin\PrestasiController::table', ['filter' => 'auth']); // Tabel/list data prestasi

// -----------------------------------------------------------------------------
// Update profil/data dashboard
// -----------------------------------------------------------------------------
$routes->post('/update_dashboard', 'Admin\DashboardController::update_dashboard'); // Update data dari dashboard admin
$routes->post('/update_mahasiswa', 'Mahasiswa\DashboardController::update_mahasiswa'); // Update data profil mahasiswa
$routes->post('/update_admin', 'Admin\UserController::update_admin'); // Update data akun admin/user

// -----------------------------------------------------------------------------
// Manajemen akun admin/user
// -----------------------------------------------------------------------------
$routes->get('/form_admin', 'Admin\UserController::form_admin', ['filter' => 'auth']); // Form tambah akun admin/user
$routes->post('/form_submit_admin', 'Admin\UserController::form_submit_admin'); // Simpan akun admin/user baru
$routes->get('/table_admin', 'Admin\UserController::table_admin', ['filter' => 'auth']); // Tabel/list akun admin/user
$routes->post('/delete_admin', 'Admin\UserController::delete_admin'); // Hapus akun admin/user
