<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        try {
            $db->connect();
            echo "Koneksi Database Berhasil!";
        } catch (\Exception $e) {
            echo "Gagal Koneksi: " . $e->getMessage();
        }
    }
}
