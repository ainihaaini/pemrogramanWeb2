<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Daftar routing aplikasi.
 * Setiap halaman diakses lewat Routing, lalu diteruskan ke Controller,
 * dan Controller menampilkan View yang memakai satu layout yang sama.
 */

// ---------------------------------------------------------------
// Halaman utama aplikasi (Controller: Home)
// ---------------------------------------------------------------
$routes->get('/', 'Home::index');            // Beranda
$routes->get('index.php', 'Home::index');    // Beranda (alamat alternatif)
$routes->get('beranda', 'Home::index');      // Beranda (alamat alternatif)
$routes->get('profile', 'Home::profile');    // Profile / About Me
$routes->get('portofolio', 'Home::portofolio'); // Portofolio
$routes->get('artikel', 'Home::artikel');    // Artikel
$routes->get('kontak', 'Home::kontak');      // Kontak

// ---------------------------------------------------------------
// Halaman tugas/praktikum (dibuka dari menu Portofolio)
// Controller: Praktikum, file ada di app/Views/praktikum/
// ---------------------------------------------------------------
// -- File PHP --
$routes->match(['GET', 'POST'], 'aksi_edit_user.php', 'Praktikum::show/aksi_edit_user.php');
$routes->match(['GET', 'POST'], 'aksi_hapus_user.php', 'Praktikum::show/aksi_hapus_user.php');
$routes->match(['GET', 'POST'], 'aksi_tambah_user.php', 'Praktikum::show/aksi_tambah_user.php');
$routes->match(['GET', 'POST'], 'array1.php', 'Praktikum::show/array1.php');
$routes->match(['GET', 'POST'], 'array2.php', 'Praktikum::show/array2.php');
$routes->match(['GET', 'POST'], 'array3.php', 'Praktikum::show/array3.php');
$routes->match(['GET', 'POST'], 'biodata.php', 'Praktikum::show/biodata.php');
$routes->match(['GET', 'POST'], 'buat_tabel.php', 'Praktikum::show/buat_tabel.php');
$routes->match(['GET', 'POST'], 'delete.php', 'Praktikum::show/delete.php');
$routes->match(['GET', 'POST'], 'editUser.php', 'Praktikum::show/editUser.php');
$routes->match(['GET', 'POST'], 'form_text.php', 'Praktikum::show/form_text.php');
$routes->match(['GET', 'POST'], 'ketiga.php', 'Praktikum::show/ketiga.php');
$routes->match(['GET', 'POST'], 'kondisi.php', 'Praktikum::show/kondisi.php');
$routes->match(['GET', 'POST'], 'kondisi_1.php', 'Praktikum::show/kondisi_1.php');
$routes->match(['GET', 'POST'], 'kondisi_2.php', 'Praktikum::show/kondisi_2.php');
$routes->match(['GET', 'POST'], 'kondisi_3.php', 'Praktikum::show/kondisi_3.php');
$routes->match(['GET', 'POST'], 'koneksi.php', 'Praktikum::show/koneksi.php');
$routes->match(['GET', 'POST'], 'login.php', 'Praktikum::show/login.php');
$routes->match(['GET', 'POST'], 'logout.php', 'Praktikum::show/logout.php');
$routes->match(['GET', 'POST'], 'pertama.php', 'Praktikum::show/pertama.php');
$routes->match(['GET', 'POST'], 'perulangan.php', 'Praktikum::show/perulangan.php');
$routes->match(['GET', 'POST'], 'perulangan_2.php', 'Praktikum::show/perulangan_2.php');
$routes->match(['GET', 'POST'], 'perulangan_3.php', 'Praktikum::show/perulangan_3.php');
$routes->match(['GET', 'POST'], 'perulangan_4.php', 'Praktikum::show/perulangan_4.php');
$routes->match(['GET', 'POST'], 'perulangan_5.php', 'Praktikum::show/perulangan_5.php');
$routes->match(['GET', 'POST'], 'perulangan_6.php', 'Praktikum::show/perulangan_6.php');
$routes->match(['GET', 'POST'], 'perulangan_7.php', 'Praktikum::show/perulangan_7.php');
$routes->match(['GET', 'POST'], 'prakt1modul3.php', 'Praktikum::show/prakt1modul3.php');
$routes->match(['GET', 'POST'], 'prakt2_modul7.php', 'Praktikum::show/prakt2_modul7.php');
$routes->match(['GET', 'POST'], 'praktikum1_modul7.php', 'Praktikum::show/praktikum1_modul7.php');
$routes->match(['GET', 'POST'], 'praktikumModul5_1.php', 'Praktikum::show/praktikumModul5_1.php');
$routes->match(['GET', 'POST'], 'proses_login.php', 'Praktikum::show/proses_login.php');
$routes->match(['GET', 'POST'], 'proses_text.php', 'Praktikum::show/proses_text.php');
$routes->match(['GET', 'POST'], 'prosesLogin.php', 'Praktikum::show/prosesLogin.php');
$routes->match(['GET', 'POST'], 'simpan.php', 'Praktikum::show/simpan.php');
$routes->match(['GET', 'POST'], 'tambah_data.php', 'Praktikum::show/tambah_data.php');
$routes->match(['GET', 'POST'], 'tambah_user.php', 'Praktikum::show/tambah_user.php');
$routes->match(['GET', 'POST'], 'tampil.php', 'Praktikum::show/tampil.php');
$routes->match(['GET', 'POST'], 'tampil_user.php', 'Praktikum::show/tampil_user.php');
$routes->match(['GET', 'POST'], 'tugas1.php', 'Praktikum::show/tugas1.php');
$routes->match(['GET', 'POST'], 'tugas1_modul5.php', 'Praktikum::show/tugas1_modul5.php');
$routes->match(['GET', 'POST'], 'tugas1_modul6.php', 'Praktikum::show/tugas1_modul6.php');
$routes->match(['GET', 'POST'], 'tugas2.php', 'Praktikum::show/tugas2.php');
$routes->match(['GET', 'POST'], 'tugas2_modul5.php', 'Praktikum::show/tugas2_modul5.php');
$routes->match(['GET', 'POST'], 'tugas3_modul5.php', 'Praktikum::show/tugas3_modul5.php');
$routes->match(['GET', 'POST'], 'tugasIndex.php', 'Praktikum::show/tugasIndex.php');
$routes->match(['GET', 'POST'], 'update_data.php', 'Praktikum::show/update_data.php');

// -- File HTML --
$routes->match(['GET', 'POST'], 'ai.html', 'Praktikum::show/ai.html');
$routes->match(['GET', 'POST'], 'belajarCSS.html', 'Praktikum::show/belajarCSS.html');
$routes->match(['GET', 'POST'], 'foodcourt.html', 'Praktikum::show/foodcourt.html');
$routes->match(['GET', 'POST'], 'index.html', 'Praktikum::show/index.html');
$routes->match(['GET', 'POST'], 'kalkulator.html', 'Praktikum::show/kalkulator.html');
$routes->match(['GET', 'POST'], 'output.html', 'Praktikum::show/output.html');
$routes->match(['GET', 'POST'], 'Portofolio.html', 'Praktikum::show/Portofolio.html');
$routes->match(['GET', 'POST'], 'Prakt1_ainiha.html', 'Praktikum::show/Prakt1_ainiha.html');
$routes->match(['GET', 'POST'], 'Prakt2_ainiha.html', 'Praktikum::show/Prakt2_ainiha.html');
$routes->match(['GET', 'POST'], 'Prakt3_ainiha.html', 'Praktikum::show/Prakt3_ainiha.html');
$routes->match(['GET', 'POST'], 'Profile.html', 'Praktikum::show/Profile.html');

// Cadangan: nama file dengan huruf besar/kecil berbeda (mis. Proses_text.php)
// dan halaman yang tidak ada (menampilkan 404).
$routes->match(['GET', 'POST'], '(:any)', 'Praktikum::show/$1');
