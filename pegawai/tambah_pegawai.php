<?php 
include "../config/koneksi.php"; 

// Ambil SEMUA data termasuk nomor_pegawai
$id_pegawai = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
$nomor_pegawai = mysqli_real_escape_string($koneksi, $_POST['nomor_pegawai']);
$nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
$perusahaan = mysqli_real_escape_string($koneksi, $_POST['perusahaan']);
$divisi = mysqli_real_escape_string($koneksi, $_POST['divisi']);
$departemen = mysqli_real_escape_string($koneksi, $_POST['departemen']);

// Double cek ID
$cek = mysqli_query($koneksi, "SELECT id_pegawai FROM pegawai WHERE id_pegawai='$id_pegawai'");
if(mysqli_num_rows($cek) == 0) {
    // Insert dengan nomor_pegawai
    $insert = mysqli_query($koneksi, "INSERT INTO pegawai 
        (id_pegawai, nomor_pegawai, nama_pegawai, perusahaan, divisi, departemen) 
        VALUES('$id_pegawai','$nomor_pegawai','$nama_pegawai','$perusahaan','$divisi','$departemen')");
    
    if($insert) {
        echo '<script>alert("✅ Pegawai baru berhasil ditambahkan!"); 
        window.location.href="pegawai.php";</script>';
    } else {
        echo '<script>alert("❌ Error: '.mysqli_error($koneksi).'"); 
        window.location.href="tambah_pegawai.php";</script>';
    }
} else {
    echo '<script>alert("❌ ID Pegawai sudah digunakan!"); 
    window.location.href="tambah_pegawai.php";</script>';
}
?>