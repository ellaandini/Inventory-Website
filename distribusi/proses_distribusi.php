<?php
include "../config/koneksi.php";

$id_barang          = $_POST['id_barang'];
$id_pegawai         = $_POST['id_pegawai'];
$spesifikasi_barang = $_POST['spesifikasi_barang'];
$kondisi            = $_POST['kondisi'];
$tanggal            = $_POST['tanggal'];

$query = "INSERT INTO distribusi
(id_barang, id_pegawai, spesifikasi_barang, kondisi, tanggal)
VALUES
('$id_barang', '$id_pegawai', '$spesifikasi_barang', '$kondisi', '$tanggal')";

mysqli_query($koneksi, $query);

header("location: distribusi.php");
