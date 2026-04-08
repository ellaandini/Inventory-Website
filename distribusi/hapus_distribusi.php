<?php
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "
    DELETE FROM distribusi
    WHERE id_distribusi = '$id'
");

header("Location: distribusi.php");
