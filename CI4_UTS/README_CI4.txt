UTS PEMROGRAMAN WEB 2 - APLIKASI WEB PRIBADI DENGAN CODEIGNITER 4

CARA MENJALANKAN
  1. Nyalakan MySQL (Laragon: Start All) - hanya perlu untuk halaman database di praktikum.
  2. Klik dua kali jalankan.bat   ATAU di terminal:  php spark serve
  3. Buka http://localhost:8080
  (Butuh internet karena Bootstrap dimuat dari CDN.)

HALAMAN APLIKASI (Routing -> Controller -> View -> Layout)
  /            Beranda      Home::index        views/halaman/beranda.php
  /profile     Profile      Home::profile      views/halaman/profile.php
  /portofolio  Portofolio   Home::portofolio   views/halaman/portofolio.php
  /artikel     Artikel      Home::artikel      views/halaman/artikel.php (catatan belajar: web, database, desain)
  /kontak      Contact      Home::kontak       views/halaman/kontak.php
  Semua View memakai layout yang sama: app/Views/layouts/main.php (navbar + footer).

FILE PENTING
  app/Config/Routes.php          daftar routing
  app/Controllers/Home.php       controller 5 halaman utama
  app/Controllers/Praktikum.php  controller halaman tugas/praktikum lama
  app/Views/layouts/main.php     layout/template bersama + navigasi
  app/Views/halaman/             view tiap halaman
  app/Views/praktikum/           file tugas/praktikum lama (dibuka dari menu Portofolio)
  public/                        gambar, css, pdf
  .env                           konfigurasi environment

DATABASE (hanya untuk halaman praktikum yang memakainya)
  db_web (tabel user) dan db_kampus (tabel mahasiswa).
