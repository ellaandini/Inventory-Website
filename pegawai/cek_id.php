<?php
include "../config/koneksi.php";

header('Content-Type: application/json');

if ($_POST['id_pegawai']) {
    $id_pegawai = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
    
    $query = "SELECT id_pegawai FROM pegawai WHERE id_pegawai = '$id_pegawai'";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['exists' => true]);
    } else {
        echo json_encode(['exists' => false]);
    }
} else {
    echo json_encode(['exists' => false]);
}
?>