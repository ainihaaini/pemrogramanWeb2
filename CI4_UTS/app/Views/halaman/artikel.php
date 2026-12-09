<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Artikel: catatan belajar -->
<section id="artikel" class="container my-5">

    <h2 class="text-center fw-bold mb-3">Artikel</h2>

    <p class="text-center text-muted mb-4">
        Catatan belajar saya seputar web, database, dan desain.
    </p>

    <!-- Pilihan topik -->
    <ul class="nav nav-pills justify-content-center mb-4" role="tablist">
        <?php foreach ($catatan as $i => $topik) : ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $i === 0 ? 'active' : '' ?>"
                        data-bs-toggle="pill"
                        data-bs-target="#topik<?= $i ?>"
                        type="button" role="tab">
                    <?= esc($topik['topik']) ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="tab-content">
        <?php foreach ($catatan as $i => $topik) : ?>
            <div class="tab-pane fade <?= $i === 0 ? 'show active' : '' ?>" id="topik<?= $i ?>" role="tabpanel">

                <p class="text-center text-muted mb-4"><?= esc($topik['deskripsi']) ?></p>

                <div class="row g-3">
                    <?php foreach ($topik['poin'] as $poin) : ?>
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= esc($poin['judul']) ?></h5>
                                    <p class="card-text"><?= esc($poin['isi']) ?></p>
                                    <?php if (! empty($poin['kode'])) : ?>
                                        <pre class="bg-light border rounded p-2 mb-0 small"><code><?= esc($poin['kode']) ?></code></pre>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

</section>

<?= $this->endSection() ?>
