<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'AuthController::login');

// ==================== AUTH ====================
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::doLogin');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::doRegister');

$routes->get('logout', 'AuthController::logout');


$routes->group('admin', function ($routes) {
    // Form input email
    $routes->get('forgot-password', 'AdminForgotPasswordController::index');
    $routes->post('forgot-password', 'AdminForgotPasswordController::sendOtp');

    // Form verifikasi OTP
    $routes->get('verify-otp', 'AdminForgotPasswordController::verifyOtpForm');
    $routes->post('verify-otp', 'AdminForgotPasswordController::checkOtp');

    // Form reset password
    $routes->get('reset-password', 'AdminForgotPasswordController::resetPasswordForm');
    $routes->post('reset-password', 'AdminForgotPasswordController::saveNewPassword');
});


// ==================== ADMIN APPROVAL ====================
$routes->get('pending-users', 'UserController::pending', ['filter' => 'auth']);
$routes->post('approve-user/(:num)', 'UserController::approve/$1', ['filter' => 'auth']);
$routes->post('reject-user/(:num)', 'UserController::reject/$1', ['filter' => 'auth']);

$routes->get('users', 'UserController::index', ['filter' => 'auth']);
$routes->post('users/delete/(:num)', 'UserController::delete/$1', ['filter' => 'auth']);

// ==================== DASHBOARD ====================
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);


// ==================== SISWA ====================
$routes->get('siswa', 'SiswaController::index', ['filter' => 'auth']);
$routes->get('siswa/create', 'SiswaController::create', ['filter' => 'auth']);
$routes->post('siswa/store', 'SiswaController::store', ['filter' => 'auth']);
$routes->get('siswa/edit/(:num)', 'SiswaController::edit/$1', ['filter' => 'auth']);
$routes->post('siswa/update/(:num)', 'SiswaController::update/$1', ['filter' => 'auth']);
$routes->get('siswa/delete/(:num)', 'SiswaController::delete/$1', ['filter' => 'auth']);
$routes->get('siswa/detail/(:num)', 'SiswaController::detail/$1', ['filter' => 'auth']);
$routes->get('siswa/export-excel', 'SiswaController::exportExcel', ['filter' => 'auth']);
$routes->get('siswa/export-pdf', 'SiswaController::exportPdf', ['filter' => 'auth']);


// ==================== ORANG TUA ====================
$routes->get('orangtua', 'OrangTuaController::index', ['filter' => 'auth']);
$routes->get('orangtua/create', 'OrangTuaController::create', ['filter' => 'auth']);
$routes->post('orangtua/store', 'OrangTuaController::store', ['filter' => 'auth']);
$routes->get('orangtua/edit/(:num)', 'OrangTuaController::edit/$1', ['filter' => 'auth']);
$routes->post('orangtua/update/(:num)', 'OrangTuaController::update/$1', ['filter' => 'auth']);
$routes->get('orangtua/delete/(:num)', 'OrangTuaController::delete/$1', ['filter' => 'auth']);
$routes->get('orangtua/detail/(:num)', 'OrangTuaController::detail/$1', ['filter' => 'auth']);
$routes->get('orangtua/export-excel', 'OrangTuaController::exportExcel', ['filter' => 'auth']);
$routes->get('orangtua/export-pdf', 'OrangTuaController::exportPdf', ['filter' => 'auth']);


// ==================== GURU ====================
$routes->get('guru', 'GuruController::index', ['filter' => 'auth']);
$routes->get('guru/create', 'GuruController::create', ['filter' => 'auth']);
$routes->post('guru/store', 'GuruController::store', ['filter' => 'auth']);
$routes->get('guru/edit/(:num)', 'GuruController::edit/$1', ['filter' => 'auth']);
$routes->post('guru/update/(:num)', 'GuruController::update/$1', ['filter' => 'auth']);
$routes->get('guru/delete/(:num)', 'GuruController::delete/$1', ['filter' => 'auth']);
$routes->get('guru/detail/(:num)', 'GuruController::detail/$1', ['filter' => 'auth']);
$routes->get('guru/export-excel', 'GuruController::exportExcel', ['filter' => 'auth']);
$routes->get('guru/export-pdf', 'GuruController::exportPdf', ['filter' => 'auth']);


// ==================== STAFF ====================
$routes->get('staff', 'StaffController::index', ['filter' => 'auth']);
$routes->get('staff/create', 'StaffController::create', ['filter' => 'auth']);
$routes->post('staff/store', 'StaffController::store', ['filter' => 'auth']);
$routes->get('staff/edit/(:num)', 'StaffController::edit/$1', ['filter' => 'auth']);
$routes->post('staff/update/(:num)', 'StaffController::update/$1', ['filter' => 'auth']);
$routes->get('staff/delete/(:num)', 'StaffController::delete/$1', ['filter' => 'auth']);
$routes->get('staff/detail/(:num)', 'StaffController::detail/$1', ['filter' => 'auth']);
$routes->get('staff/export-excel', 'StaffController::exportExcel', ['filter' => 'auth']);
$routes->get('staff/export-pdf', 'StaffController::exportPdf', ['filter' => 'auth']);



// ==================== ABSENSI ====================
$routes->get('absensi', 'AbsensiController::index', ['filter' => 'auth']);

// CREATE
$routes->get('absensi/create', 'AbsensiController::create', ['filter' => 'auth']);
$routes->post('absensi/store', 'AbsensiController::store', ['filter' => 'auth']);

// DETAIL & EDIT
$routes->get('absensi/detail/(:num)', 'AbsensiController::detail/$1', ['filter' => 'auth']);
$routes->get('absensi/edit/(:num)', 'AbsensiController::edit/$1', ['filter' => 'auth']);
$routes->post('absensi/update/(:num)', 'AbsensiController::update/$1', ['filter' => 'auth']);

// DELETE
$routes->post('absensi/delete-bulanan', 'AbsensiController::deleteBulanan', ['filter' => 'auth']);
$routes->get('absensi/delete-harian/(:num)', 'AbsensiController::deleteHarian/$1', ['filter' => 'auth']);

// EXPORT PDF
$routes->get('absensi/export/(:num)/(:any)', 'AbsensiController::export/$1/$2', ['filter' => 'auth']);


// ==================== SURAT PENGALAMAN ====================
$routes->get('surat-pengalaman', 'SuratPengalamanController::index', ['filter' => 'auth']);
$routes->get('surat-pengalaman/create', 'SuratPengalamanController::create', ['filter' => 'auth']);
$routes->post('surat-pengalaman/store', 'SuratPengalamanController::store', ['filter' => 'auth']);
$routes->get('surat-pengalaman/cetak/(:num)', 'SuratPengalamanController::cetak/$1', ['filter' => 'auth']);
$routes->post('surat-pengalaman/delete/(:num)', 'SuratPengalamanController::delete/$1', ['filter' => 'auth']);



// ==================== SURAT PERINGATAN ====================
$routes->get('surat-peringatan', 'SuratPeringatanController::index', ['filter' => 'auth']);
$routes->get('surat-peringatan/create', 'SuratPeringatanController::create', ['filter' => 'auth']);
$routes->post('surat-peringatan/store', 'SuratPeringatanController::store', ['filter' => 'auth']);
$routes->get('surat-peringatan/cetak/(:num)', 'SuratPeringatanController::cetak/$1', ['filter' => 'auth']);
$routes->post('surat-peringatan/delete/(:num)', 'SuratPeringatanController::delete/$1', ['filter' => 'auth']);


// ==================== KELAS ====================
$routes->get('kelas', 'KelasController::index', ['filter' => 'auth']);
$routes->get('kelas/create', 'KelasController::create', ['filter' => 'auth']);
$routes->post('kelas/store', 'KelasController::store', ['filter' => 'auth']);
$routes->get('kelas/edit/(:num)', 'KelasController::edit/$1', ['filter' => 'auth']);
$routes->post('kelas/update/(:num)', 'KelasController::update/$1', ['filter' => 'auth']);
$routes->get('kelas/delete/(:num)', 'KelasController::delete/$1', ['filter' => 'auth']);

// ==================== Mapel ====================
$routes->get('mapel', 'MapelController::index', ['filter' => 'auth']);
$routes->get('mapel/create', 'MapelController::create', ['filter' => 'auth']); // <-- tambahkan ini
$routes->post('mapel/store', 'MapelController::store', ['filter' => 'auth']);
$routes->get('mapel/edit/(:num)', 'MapelController::edit/$1', ['filter' => 'auth']);
$routes->post('mapel/update/(:num)', 'MapelController::update/$1', ['filter' => 'auth']);
$routes->get('mapel/delete/(:num)', 'MapelController::delete/$1', ['filter' => 'auth']);

// ==================== Tahun Ajaran ====================
$routes->get('tahun-ajaran', 'TahunAjaranController::index', ['filter' => 'auth']);
$routes->get('tahun-ajaran/create', 'TahunAjaranController::create', ['filter' => 'auth']);
$routes->post('tahun-ajaran/store', 'TahunAjaranController::store', ['filter' => 'auth']);
$routes->get('tahun-ajaran/edit/(:num)', 'TahunAjaranController::edit/$1', ['filter' => 'auth']);
$routes->post('tahun-ajaran/update/(:num)', 'TahunAjaranController::update/$1', ['filter' => 'auth']);
$routes->get('tahun-ajaran/delete/(:num)', 'TahunAjaranController::delete/$1', ['filter' => 'auth']);


// ==================== RAPOR ====================
$routes->get('rapor', 'RaporController::index', ['filter' => 'auth']);

// PILIH SISWA PER KELAS & SEMESTER
$routes->get('rapor/siswa', 'RaporController::siswa', ['filter' => 'auth']);

// CREATE / INPUT RAPOR
$routes->get('rapor/create/(:num)', 'RaporController::create/$1', ['filter' => 'auth']);
$routes->post('rapor/store', 'RaporController::store', ['filter' => 'auth']);

// EDIT RAPOR
$routes->get('rapor/edit/(:num)', 'RaporController::edit/$1', ['filter' => 'auth']);
$routes->post('rapor/update/(:num)', 'RaporController::update/$1', ['filter' => 'auth']);

// PREVIEW
$routes->get('rapor/preview/(:num)', 'RaporController::preview/$1', ['filter' => 'auth']);

// CETAK PDF
$routes->get('rapor/cetak/(:num)', 'RaporController::cetak/$1', ['filter' => 'auth']);

// HAPUS RAPOR
$routes->post('rapor/delete/(:num)', 'RaporController::delete/$1', ['filter' => 'auth']);
