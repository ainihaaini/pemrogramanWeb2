<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nim',
        'nama',
        'prodi'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    // Praktikum 3: Mengambil semua data
    public function getAll()
    {
        return $this->findAll();
    }

    // Praktikum 3: Mengambil data berdasarkan ID
    public function getById($id)
    {
        return $this->find($id);
    }

    // Praktikum 4: Mengambil data menggunakan Query Builder
    public function getDataMahasiswa()
    {
        return $this->db
            ->table('mahasiswa')
            ->get()
            ->getResultArray();
    }

    // Praktikum 4: Mengambil data berdasarkan Program Studi
    public function getByProdi($prodi)
    {
        return $this->db
            ->table('mahasiswa')
            ->where('prodi', $prodi)
            ->get()
            ->getResultArray();
    }

    // Praktikum 4: Mengurutkan data berdasarkan nama
    public function getDataUrut()
    {
        return $this->db
            ->table('mahasiswa')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();
    }
}