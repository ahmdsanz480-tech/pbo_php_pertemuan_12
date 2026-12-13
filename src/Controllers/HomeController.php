<?php

namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        echo "<h1>Aplikasi Data Siswa</h1>";
        echo "<p>Selamat datang di aplikasi MVC PBO Pertemuan 12.</p>";
        echo '<a href="/siswa">Lihat Data Siswa</a>';
    }
}
