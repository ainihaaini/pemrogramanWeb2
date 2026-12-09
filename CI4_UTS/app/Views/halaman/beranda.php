<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Home -->
<section id="home">

<div id="carouselExampleDark" class="carousel slide">

    <div class="carousel-indicators">
        <?php foreach ($slides as $i => $slide) : ?>
            <button type="button"
                data-bs-target="#carouselExampleDark"
                data-bs-slide-to="<?= $i ?>"
                class="<?= $i === 0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
    </div>

    <div class="carousel-inner">
        <?php foreach ($slides as $i => $slide) : ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= base_url($slide['gambar']) ?>"
                     class="d-block w-100"
                     style="height:380px; object-fit:cover;">

                <div class="carousel-caption <?= $slide['kelas'] ?>">
                    <h2><?= esc($slide['judul']) ?></h2>
                    <p><?= esc($slide['deskripsi']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleDark"
        data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleDark"
        data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

</section>

<?= $this->endSection() ?>
