<?php 
include "../config/koneksi.php"; 

// Ambil SEMUA data dari form EDIT
$id_pegawai = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
$nomor_pegawai = mysqli_real_escape_string($koneksi, $_POST['nomor_pegawai']);  // ⭐ TAMBAH
$nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
$perusahaan = mysqli_real_escape_string($koneksi, $_POST['perusahaan']);
$divisi = mysqli_real_escape_string($koneksi, $_POST['divisi']);
$departemen = mysqli_real_escape_string($koneksi, $_POST['departemen']);

// Update SEMUA field termasuk nomor_pegawai
$update = mysqli_query($koneksi, "UPDATE pegawai SET 
            nomor_pegawai='$nomor_pegawai',     <!-- ⭐ TAMBAH -->
            nama_pegawai='$nama_pegawai',
            perusahaan='$perusahaan',
            divisi='$divisi',
            departemen='$departemen'
        WHERE id_pegawai='$id_pegawai'");

if($update && mysqli_affected_rows($koneksi) > 0) {
    echo '<script>alert("✅ Data berhasil diupdate!\nID: '.$id_pegawai.'\nNo: '.$nomor_pegawai.'"); 
    window.location.href="pegawai.php";</script>';
} else {
    echo '<script>alert("❌ Gagal update:\n'.mysqli_error($koneksi).'"); 
    window.location.href="edit_pegawai.php?id='.$id_pegawai.'";</script>';
}
?>