<?php
// app/Config/Routes.php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// -----------------------------------------------
// AUTH - Login & Logout
// -----------------------------------------------
$routes->get('/',           'AuthController::login');
$routes->get('/login',      'AuthController::login');
$routes->post('/login',     'AuthController::prosesLogin');
$routes->get('/logout',     'AuthController::logout');

// -----------------------------------------------
// DASHBOARD
// -----------------------------------------------
$routes->get('/dashboard',  'DashboardController::index');

// -----------------------------------------------
// PELANGGAN
// -----------------------------------------------
$routes->get('/pelanggan',              'PelangganController::index');
$routes->get('/pelanggan/tambah',       'PelangganController::tambah');
$routes->post('/pelanggan/simpan',      'PelangganController::simpan');
$routes->get('/pelanggan/edit/(:num)',  'PelangganController::edit/$1');
$routes->post('/pelanggan/update/(:num)', 'PelangganController::update/$1');
$routes->get('/pelanggan/hapus/(:num)', 'PelangganController::hapus/$1');

// -----------------------------------------------
// TRANSAKSI (Barang Masuk)
// -----------------------------------------------
$routes->get('/transaksi',                  'TransaksiController::index');
$routes->get('/transaksi/tambah',           'TransaksiController::tambah');
$routes->post('/transaksi/simpan',          'TransaksiController::simpan');
$routes->get('/transaksi/detail/(:num)',    'TransaksiController::detail/$1');
$routes->post('/transaksi/updateStatus/(:num)', 'TransaksiController::updateStatus/$1');
$routes->get('/transaksi/konfirmasi/(:num)', 'TransaksiController::konfirmasi/$1');
$routes->get('/transaksi/cetak/(:num)',     'TransaksiController::cetak/$1');

// -----------------------------------------------
// LAPORAN
// -----------------------------------------------
$routes->get('/laporan',    'LaporanController::index');
$routes->post('/laporan',   'LaporanController::filter');

// -----------------------------------------------
// RAK
// -----------------------------------------------
$routes->get('/rak',         'RakController::index');
$routes->post('/rak/simpan', 'RakController::simpan');
$routes->get('/rak/hapus/(:num)', 'RakController::hapus/$1');

