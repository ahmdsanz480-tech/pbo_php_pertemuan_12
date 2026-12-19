<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Database;
use App\Controllers\HomeController;
use App\Controllers\SiswaController;
use App\Repositories\SiswaRepository;

$router = new Router();

// Membuat repository dan memberikan dependensi ke controller
$siswaRepository = new SiswaRepository(Database::connect());
$siswaController = new SiswaController($siswaRepository);
$homeController = new HomeController();

$router->get('/', [$homeController, 'index']);
$router->get('/siswa', [$siswaController, 'index']);
$router->get('/siswa/create', [$siswaController, 'create']);
$router->post('/siswa/store', [$siswaController, 'store']);
$router->get('/siswa/edit', [$siswaController, 'edit']);
$router->post('/siswa/update', [$siswaController, 'update']);
$router->post('/siswa/delete', [$siswaController, 'delete']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);
