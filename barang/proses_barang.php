<?php
include "../auth/cek_login.php";
include "../config/koneksi.php";

$nama   = $_POST['nama_barang'];
$jumlah = $_POST['jumlah_barang'];
$tipe   = $_POST['spesifikasi_barang'];

$query = mysqli_query($koneksi,
    "INSERT INTO barang (nama_barang, jumlah_barang, spesifikasi_barang)
     VALUES ('$nama', '$jumlah', '$tipe')"
);

if (!$query) {
    die("Gagal menyimpan data: " . mysqli_error($koneksi));
}

header("location:barang.php");
