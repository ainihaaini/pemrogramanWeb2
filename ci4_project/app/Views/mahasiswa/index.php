<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Program Studi</th>
    </tr>
    <tr>
        <td>1</td>
        <td>2025001</td>
        <td>Andi Saputra</td>
        <td>Sistem Informasi</td>
    </tr>
    <tr>
        <td>2</td>
        <td>2025002</td>
        <td>Budi Santoso</td>
        <td>Sistem Informasi</td>
    </tr>
    <tr>
        <td>3</td>
        <td>2025003</td>
        <td>Citra Amelia</td>
        <td>Sistem Informasi</td>
    </tr>
</table>

<?= $this->endSection() ?>