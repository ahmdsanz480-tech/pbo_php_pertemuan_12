<?php

namespace App\Repositories;

use App\Models\Siswa;
use PDO;

class SiswaRepository implements SiswaRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM siswa ORDER BY id DESC");

        $data = $stmt->fetchAll();

        return array_map(
            fn($item) => $this->buatObjek($item),
            $data
        );
    }

    public function findById(int $id): ?Siswa
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM siswa WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch();

        return $data ? $this->buatObjek($data) : null;
    }

    public function save(string $nis, string $nama, int $nilai): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO siswa (nis, nama, nilai)
             VALUES (:nis, :nama, :nilai)"
        );

        $stmt->execute([
            'nis' => $nis,
            'nama' => $nama,
            'nilai' => $nilai
        ]);
    }

    public function update(
        int $id,
        string $nis,
        string $nama,
        int $nilai
    ): void {
        $stmt = $this->pdo->prepare(
            "UPDATE siswa
             SET nis = :nis, nama = :nama, nilai = :nilai
             WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id,
            'nis' => $nis,
            'nama' => $nama,
            'nilai' => $nilai
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM siswa WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
    }

    public function buatObjek(array $data): Siswa
    {
        return new Siswa(
            (int) $data['id'],
            $data['nis'],
            $data['nama'],
            (int) $data['nilai']
        );
    }
}
