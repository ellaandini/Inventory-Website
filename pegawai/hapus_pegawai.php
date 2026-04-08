<?php
include "../config/koneksi.php";

// Ambil ID dari URL
$id = $_GET['id'];

// Cek apakah pegawai sudah dipakai di distribusi
$cek = mysqli_query($koneksi, "SELECT * FROM distribusi WHERE id_pegawai = '$id'");

// Kalau ADA → TAMPILKAN NOTIF
if (mysqli_num_rows($cek) > 0) {echo "
    <script>
        alert(' Maaf, pegawai ini tidak dapat dihapus karena sudah terdaftar dengan data distribusi.');
        window.location.href='edit_pegawai.php';
    </script>
    ";

    exit; //  STOP, jangan lanjut hapus
}

// Kalau TIDAK ADA → HAPUS
mysqli_query(
    $koneksi, "DELETE FROM pegawai WHERE id_pegawai = '$id'");

// Notif sukses
echo "
<script>
    alert('Data pegawai berhasil dihapus.');
    window.location.href='edit_pegawai.php';
</script>
";
