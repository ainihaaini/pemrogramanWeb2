<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Portfolio -->
<section id="portfolio" class="container my-5">

    <h2 class="text-center fw-bold mb-3">
        Portfolio Tugas Pemrograman Web
    </h2>

    <p class="text-center text-muted mb-5">
        Berikut merupakan kumpulan tugas yang telah saya kerjakan selama perkuliahan.
    </p>

    <div class="row g-4">

    <?php foreach ($modul as $namaModul => $daftar) : ?>
        <?php $id = 'modul' . preg_replace('/\D/', '', $namaModul); ?>
        <div class="col-md-4">
            <div class="card h-100 shadow">
                <img src="<?= base_url('image/SistemInformasi.png') ?>" class="card-img-top">

                <div class="card-body text-center">

                    <h5 class="card-title fw-bold">
                        <?= esc($namaModul) ?>
                    </h5>

                    <p class="card-text">
                        Berikut hasil praktikum dan tugas yang telah saya selesaikan.
                    </p>

                    <button class="btn btn-danger"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#<?= $id ?>">

                        Lihat Tugas
                    </button>

                    <div class="collapse mt-3" id="<?= $id ?>">

                        <div class="list-group">
                            <?php foreach ($daftar as $label => $berkas) : ?>
                                <a href="<?= base_url($berkas) ?>"
                                   class="list-group-item list-group-item-action">
                                    <?= esc($label) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    <?php endforeach; ?>

    </div>

</section>

<?= $this->endSection() ?>
