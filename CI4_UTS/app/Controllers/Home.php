<?php

namespace App\Controllers;

/**
 * Controller halaman utama aplikasi.
 *
 * Setiap method mengatur satu halaman: menyiapkan data lalu memanggil View.
 * Semua View memakai satu layout yang sama (app/Views/layouts/main.php).
 */
class Home extends BaseController
{
    /** Beranda */
    public function index(): string
    {
        return view('halaman/beranda', [
            'title'  => 'Beranda',
            'slides' => [
                [
                    'gambar'    => 'image/background.png',
                    'judul'     => 'Website Portfolio Ainiha',
                    'deskripsi' => 'Kumpulan tugas dan praktikum Pemrograman Web',
                    'kelas'     => 'text-black',
                ],
                [
                    'gambar'    => 'image/background.png',
                    'judul'     => 'Profil Mahasiswa',
                    'deskripsi' => 'Mahasiswa Sistem Informasi',
                    'kelas'     => '',
                ],
                [
                    'gambar'    => 'image/ainiha.jpeg',
                    'judul'     => 'Portfolio Tugas',
                    'deskripsi' => 'Dokumentasi tugas dari awal hingga akhir semester',
                    'kelas'     => '',
                ],
            ],
        ]);
    }

    /** Profile / About Me */
    public function profile(): string
    {
        return view('halaman/profile', [
            'title' => 'Profile',
            'biodata' => [
                'Nama'          => 'Ainiha Qurrotul Aini',
                'NIM'           => '202457201009',
                'Program Studi' => 'Sistem Informasi',
            ],
        ]);
    }

    /** Portofolio: daftar modul beserta praktikum dan tugasnya */
    public function portofolio(): string
    {
        return view('halaman/portofolio', [
            'title' => 'Portofolio',
            'modul' => [
                'MODUL 1' => [
                    'Praktikum 1' => 'Prakt1_ainiha.html',
                    'Praktikum 2' => 'Prakt2_ainiha.html',
                    'Praktikum 3' => 'Prakt3_ainiha.html',
                    'Tugas 1'     => 'foodcourt.html',
                ],
                'MODUL 2' => [
                    'Praktikum 1' => 'index.html',
                ],
                'MODUL 3' => [
                    'Praktikum 1' => 'pertama.php',
                    'Praktikum 2' => 'biodata.php',
                    'Praktikum 3' => 'ketiga.php',
                    'Tugas 1'     => 'tugas1.php',
                    'Tugas 2'     => 'tugas2.php',
                ],
                'MODUL 4' => [
                    'Praktikum 1' => 'kondisi.php',
                    'Praktikum 2' => 'kondisi_1.php',
                    'Praktikum 3' => 'kondisi_2.php',
                    'Praktikum 4' => 'kondisi_3.php',
                ],
                'MODUL 5' => [
                    'Praktikum 1' => 'perulangan.php',
                    'Praktikum 2' => 'perulangan_2.php',
                    'Praktikum 3' => 'perulangan_3.php',
                    'Praktikum 4' => 'perulangan_4.php',
                    'Praktikum 5' => 'perulangan_5.php',
                    'Praktikum 6' => 'perulangan_6.php',
                    'Praktikum 7' => 'perulangan_7.php',
                    'Tugas 1'     => 'tugas1_modul5.php',
                    'Tugas 2'     => 'tugas2_modul5.php',
                    'Tugas 3'     => 'tugas3_modul5.php',
                ],
                'MODUL 6' => [
                    'Praktikum 1' => 'array1.php',
                    'Praktikum 2' => 'array2.php',
                    'Praktikum 3' => 'array3.php',
                    'Tugas 1'     => 'tugas1_modul6.php',
                ],
                'MODUL 7' => [
                    'Praktikum 1' => 'form_text.php',
                    'Praktikum 2' => 'proses_text.php',
                ],
            ],
        ]);
    }

    /** Artikel: catatan belajar seputar web, database, dan desain */
    public function artikel(): string
    {
        return view('halaman/artikel', [
            'title'   => 'Artikel',
            'catatan' => [
                [
                    'topik'     => 'Web',
                    'deskripsi' => 'Konsep MVC dan dasar membangun aplikasi web dengan CodeIgniter 4.',
                    'poin'      => [
                        [
                            'judul' => 'Konsep MVC',
                            'isi'   => 'MVC memisahkan aplikasi menjadi tiga bagian: Model mengelola data dan aturan bisnis, View menampilkan informasi ke pengguna, dan Controller mengatur alur permintaan serta menghubungkan Model dengan View. Dengan pemisahan ini kode lebih rapi, mudah diperbaiki, dan mudah dikembangkan.',
                        ],
                        [
                            'judul' => 'Alur kerja MVC',
                            'isi'   => 'Pengguna membuka URL, permintaan diarahkan ke Controller, Controller meminta data ke Model, lalu data dikirim ke View untuk disusun menjadi halaman HTML dan ditampilkan di browser.',
                        ],
                        [
                            'judul' => 'Struktur folder CodeIgniter 4',
                            'isi'   => 'app/ berisi kode aplikasi (Config, Controllers, Models, Views), public/ adalah satu-satunya folder yang diakses browser, writable/ menyimpan cache, log, dan session, vendor/ berisi framework dari Composer, .env menyimpan konfigurasi, dan spark adalah perintah CLI.',
                        ],
                        [
                            'judul' => 'File .env dan environment',
                            'isi'   => 'File .env menyimpan pengaturan yang bisa berbeda tiap lingkungan: development, testing, dan production. Contohnya CI_ENVIRONMENT dan app.baseURL. Informasi rahasia seperti password database tidak boleh dibagikan ke repositori publik.',
                        ],
                        [
                            'judul' => 'Routing',
                            'isi'   => 'Routing menghubungkan URL dengan Controller dan method yang dijalankan. Route ditulis di app/Config/Routes.php, dan daftarnya bisa dilihat dengan perintah php spark routes.',
                            'kode'  => "\$routes->get('/profile', 'Home::profile');",
                        ],
                        [
                            'judul' => 'Controller dan View',
                            'isi'   => 'Controller adalah class yang mewarisi BaseController, dan setiap method mengatur satu halaman. Method memanggil view() untuk menampilkan file di app/Views dan dapat mengirim data ke View. Di View, data ditampilkan dengan esc() agar aman.',
                            'kode'  => "return view('halaman/profile', ['title' => 'Profile']);",
                        ],
                    ],
                ],
                [
                    'topik'     => 'Database',
                    'deskripsi' => 'Menghubungkan aplikasi dengan MySQL dan mengelola data lewat Model.',
                    'poin'      => [
                        [
                            'judul' => 'Membuat database',
                            'isi'   => 'Database dan tabel dibuat lewat phpMyAdmin setelah MySQL dinyalakan (XAMPP atau Laragon). Satu tabel memiliki kolom-kolom dan satu primary key, misalnya tabel mahasiswa dengan kolom nim, nama, dan prodi.',
                        ],
                        [
                            'judul' => 'Konfigurasi koneksi',
                            'isi'   => 'Koneksi database di CodeIgniter 4 diatur lewat file .env (atau app/Config/Database.php): hostname, nama database, username, password, dan driver MySQLi.',
                            'kode'  => "database.default.hostname = localhost\ndatabase.default.database = db_web\ndatabase.default.DBDriver = MySQLi",
                        ],
                        [
                            'judul' => 'Model',
                            'isi'   => 'Model mengelola data dan dibuat dengan mewarisi CodeIgniter\\Model. Properti $table menentukan tabel, $primaryKey menentukan kunci utama, dan $allowedFields menentukan kolom yang boleh diisi.',
                            'kode'  => "class MahasiswaModel extends Model\n{\n    protected \$table = 'mahasiswa';\n    protected \$primaryKey = 'id';\n    protected \$allowedFields = ['nim', 'nama', 'prodi'];\n}",
                        ],
                        [
                            'judul' => 'Query Builder',
                            'isi'   => 'Query Builder membangun perintah SQL memakai method PHP, misalnya table(), select(), where(), orderBy(), get(), insert(), update(), dan delete(). SELECT * FROM mahasiswa sama dengan table(\'mahasiswa\')->get().',
                        ],
                        [
                            'judul' => 'CRUD',
                            'isi'   => 'CRUD adalah empat operasi dasar data: Create (tambah), Read (tampil), Update (ubah), dan Delete (hapus). Method bawaan Model untuk CRUD adalah findAll(), find($id), insert($data), update($id, $data), dan delete($id).',
                        ],
                        [
                            'judul' => 'Alur Read dengan database',
                            'isi'   => 'Pengguna membuka daftar, Routing mengarahkan ke Controller index(), Controller memanggil findAll() pada Model, Model mengambil data dari database, lalu Controller mengirimnya ke View untuk ditampilkan sebagai tabel.',
                        ],
                    ],
                ],
                [
                    'topik'     => 'Desain',
                    'deskripsi' => 'Layout, template, dan tampilan yang konsisten antarhalaman.',
                    'poin'      => [
                        [
                            'judul' => 'Layout dan template',
                            'isi'   => 'Layout adalah kerangka tampilan yang dipakai bersama oleh beberapa halaman. Header, menu navigasi, dan footer cukup dibuat satu kali, sehingga kode tidak berulang dan tampilan semua halaman konsisten.',
                        ],
                        [
                            'judul' => 'Layout di CodeIgniter 4',
                            'isi'   => 'Layout disimpan di app/Views/layouts/main.php dan memakai renderSection(\'content\') sebagai tempat isi halaman. Setiap View memakai extend() untuk memilih layout dan section() untuk mengisi bagian content.',
                            'kode'  => "<?= \$this->extend('layouts/main') ?>\n<?= \$this->section('content') ?>\n  ... isi halaman ...\n<?= \$this->endSection() ?>",
                        ],
                        [
                            'judul' => 'Navigasi',
                            'isi'   => 'Menu navigasi di layout berisi tautan ke tiap halaman memakai base_url() atau site_url(), dan menu halaman yang sedang dibuka diberi tanda aktif agar pengguna tahu posisinya.',
                        ],
                        [
                            'judul' => 'Bagian tampilan dan CSS',
                            'isi'   => 'Halaman umumnya terdiri dari header, nav, main, dan footer. Warna, jarak, dan gaya tabel diatur lewat CSS di layout, atau memakai framework seperti Bootstrap supaya tampilan rapi dan responsif di berbagai ukuran layar.',
                        ],
                        [
                            'judul' => 'Desain yang konsisten',
                            'isi'   => 'Pakai warna, jenis huruf, dan susunan yang sama di semua halaman, beri jarak yang cukup antarbagian, dan pastikan isi mudah dibaca. Tambahkan meta viewport agar halaman menyesuaikan layar ponsel.',
                        ],
                    ],
                ],
            ],
        ]);
    }

    /** Kontak */
    public function kontak(): string
    {
        return view('halaman/kontak', [
            'title'     => 'Kontak',
            'email'     => 'ahqnrrrr@gmail.com',
            'instagram' => '@ahqnrrrr',
        ]);
    }
}
