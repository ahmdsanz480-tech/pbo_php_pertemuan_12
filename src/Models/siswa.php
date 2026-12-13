<?php

namespace App\Models;

class Siswa
{
    public function __construct(
        private int $id,
        private string $nis,
        private string $nama,
        private int $nilai
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNis(): string
    {
        return $this->nis;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
