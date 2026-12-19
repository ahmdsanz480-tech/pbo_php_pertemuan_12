<?php

namespace App\Repositories;

interface SiswaRepositoryInterface
{
    public function findAll(): array;

    public function findById(int $id): ?\App\Models\Siswa;

    public function save(string $nis, string $nama, int $nilai): void;

    public function update(int $id, string $nis, string $nama, int $nilai): void;

    public function delete(int $id): void;
}
