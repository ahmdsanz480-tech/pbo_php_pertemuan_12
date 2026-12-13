<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\SiswaController;

$router = new Router();

// Halaman utama
$router->get('/', [HomeController::class, 'index']);

// Menampilkan data siswa
$router->get('/siswa', [SiswaController::class, 'index']);

// Menampilkan form tambah siswa
$router->get('/siswa/create', [SiswaController::class, 'create']);

// Menyimpan data siswa
$router->post('/siswa/store', [SiswaController::class, 'store']);

// Menampilkan form edit siswa
$router->get('/siswa/edit', [SiswaController::class, 'edit']);

// Memperbarui data siswa
$router->post('/siswa/update', [SiswaController::class, 'update']);

// Menghapus data siswa
$router->post('/siswa/delete', [SiswaController::class, 'delete']);

// Menjalankan router
$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);
