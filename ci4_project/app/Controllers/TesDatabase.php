<?php

namespace App\Controllers;

class TesDatabase extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            return "Koneksi Database Berhasil!";
        }

        return "Koneksi Database Gagal!";
    }
}