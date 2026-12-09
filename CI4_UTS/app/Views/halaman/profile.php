<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- About Me -->
<section id="about" class="container my-5">

    <div class="row align-items-center">

        <div class="col-md-6">
            <img src="<?= base_url('image/ainiha.jpeg') ?>"
                 class="img-fluid rounded shadow"
                 style="max-height:380px; width:100%; object-fit:cover;"
                 alt="Foto Saya">
        </div>

        <div class="col-md-6">

            <h2 class="fw-bold mb-3">About Me</h2>

            <p>
                Halo, nama saya Ainiha. Saya seorang mahasiswa Program Studi
                Sistem Informasi yang sedang belajar membuat website menggunakan
                HTML, CSS, PHP, dan Bootstrap.
            </p>

            <p>
                Saya tertarik mempelajari desain website, coding, dan teknologi
                agar bisa membuat tampilan web yang menarik dan responsif.
            </p>

            <table class="table">
                <?php foreach ($biodata as $label => $isi) : ?>
                    <tr>
                        <th><?= esc($label) ?></th>
                        <td><?= esc($isi) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <a href="<?= base_url('kontak') ?>" class="btn btn-danger">
                Contact Me
            </a>

        </div>

    </div>

</section>

<?= $this->endSection() ?>
