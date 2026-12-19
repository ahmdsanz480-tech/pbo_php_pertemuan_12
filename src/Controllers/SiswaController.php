<?php

namespace App\Controllers;

use App\Core\Database;
use App\Repositories\SiswaRepositoryInterface;

class SiswaController
{
    private SiswaRepositoryInterface $repository;

public function __construct(SiswaRepositoryInterface $repository)
{
    $this->repository = $repository;
}

    private function render(string $view, array $data = []): void
    {
        extract($data);

        ob_start();
        require __DIR__ . '/../../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../../views/layout.php';
    }

    public function index(): void
    {
        $siswa = $this->repository->findAll();

        $this->render('siswa/index', [
            'siswa' => $siswa
        ]);
    }

   public function create(): void
{
    $this->render('siswa/form', [
        'data' => null
    ]);
}
    public function store(): void
    {
        $nis = trim($_POST['nis'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $nilai = filter_var($_POST['nilai'] ?? null, FILTER_VALIDATE_INT);

        if ($nis === '' || $nama === '' || $nilai === false ||
            $nilai === null || $nilai < 0 || $nilai > 100) {
            exit('Data tidak valid. Periksa kembali formulir.');
        }

        $this->repository->save($nis, $nama, $nilai);

        header('Location: /siswa');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = $this->repository->findById($id);

        if (!$data) {
            exit('Data siswa tidak ditemukan.');
        }

        $this->render('siswa/form', [
            'data' => $data
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $nis = trim($_POST['nis'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $nilai = filter_var($_POST['nilai'] ?? null, FILTER_VALIDATE_INT);

        if ($id <= 0 || $nis === '' || $nama === '' ||
            $nilai === false || $nilai === null ||
            $nilai < 0 || $nilai > 100) {
            exit('Data tidak valid. Periksa kembali formulir.');
        }

        $this->repository->update($id, $nis, $nama, $nilai);

        header('Location: /siswa');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            exit('ID siswa tidak valid.');
        }

        $this->repository->delete($id);

        header('Location: /siswa');
        exit;
    }
}
