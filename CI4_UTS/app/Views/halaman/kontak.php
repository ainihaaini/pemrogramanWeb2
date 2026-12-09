<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Contact -->
<section id="contact" class="container text-center my-5">

    <h2>Contact</h2>

    <p>Email : <?= esc($email) ?></p>
    <p>Instagram : <?= esc($instagram) ?></p>

</section>

<?= $this->endSection() ?>
