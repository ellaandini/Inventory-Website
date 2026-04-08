<?php
include "../config/koneksi.php";

$id   = $_POST['id_distribusi'];
$spec = $_POST['spesifikasi_barang'];
$kond = $_POST['kondisi'];
$tgl  = $_POST['tanggal'];

mysqli_query($koneksi, "
    UPDATE distribusi SET
        spesifikasi_barang='$spec',
        kondisi='$kond',
        tanggal='$tgl'
    WHERE id_distribusi='$id'
");

header("Location: distribusi.php");
