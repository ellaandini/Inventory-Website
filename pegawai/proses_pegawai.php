<?php 
include "../config/koneksi.php"; 

// Ambil SEMUA data dari form TAMBAH
$id_pegawai = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
$nomor_pegawai = mysqli_real_escape_string($koneksi, $_POST['nomor_pegawai']);
$nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
$perusahaan = mysqli_real_escape_string($koneksi, $_POST['perusahaan']);
$divisi = mysqli_real_escape_string($koneksi, $_POST['divisi']);
$departemen = mysqli_real_escape_string($koneksi, $_POST['departemen']);

// Double cek ID sudah ada atau belum
$cek = mysqli_query($koneksi, "SELECT id_pegawai FROM pegawai WHERE id_pegawai='$id_pegawai'");
if(mysqli_num_rows($cek) == 0) {
    // INSERT DATA BARU
    $insert = mysqli_query($koneksi, "INSERT INTO pegawai 
        (id_pegawai, nomor_pegawai, nama_pegawai, perusahaan, divisi, departemen) 
        VALUES('$id_pegawai','$nomor_pegawai','$nama_pegawai','$perusahaan','$divisi','$departemen')");
    
    if($insert) {
        echo '<script>alert("✅ Pegawai baru berhasil ditambahkan! ID: '.$id_pegawai.'"); 
        window.location.href="pegawai.php";</script>';
    } else {
        echo '<script>alert("❌ Error tambah data: '.mysqli_error($koneksi).'"); 
        window.location.href="tambah_pegawai.php";</script>';
    }
} else {
    echo '<script>alert("❌ ID Pegawai '.$id_pegawai.' sudah digunakan!"); 
    window.location.href="tambah_pegawai.php";</script>';
}
?>