<?php
$cnn = mysqli_connect('localhost', 'root', '', 'db_kampus');
if(!$cnn){
    echo "Koneksi Gagal <br/>";
} else {
    echo "Koneksi Berhasil <br/>";
}
mysqli_select_db($cnn,"db_kampus");
$sql = "UPDATE mahasiswa set nama='Insan Afifah Hasaanah', telp = '081467879889', alamat = 'Jl. Letjen Sutoyo 23' where nim = '23650029';";
$update = mysqli_query($cnn,$sql);
if (!$update){
    echo "Data GAGAL Dirubah <br/>";
} else {
    echo "Data BERHASIL Dirubah <br/>";
}
?>