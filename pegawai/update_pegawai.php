<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$perusahaan = $_POST['perusahaan'];
$divisi = $_POST['divisi'];
$departemen = $_POST['departemen'];

for($i=0; $i<count($id); $i++){
    mysqli_query($koneksi, "
        UPDATE pegawai SET
            nama_pegawai='$nama[$i]',
            perusahaan='$perusahaan[$i]',
            divisi='$divisi[$i]',
            departemen='$departemen[$i]'
        WHERE id_pegawai='$id[$i]'
    ");
}

header("Location: pegawai.php");
