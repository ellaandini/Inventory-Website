<?php
include "../auth/cek_login.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "
    SELECT * FROM distribusi WHERE id_distribusi='$id'
");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Distribusi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow rounded-4">
<div class="card-body">

<h4 class="mb-4 fw-bold">Edit Distribusi Barang</h4>

<form method="post" action="update_distribusi.php">

<input type="hidden" name="id_distribusi" value="<?= $d['id_distribusi'] ?>">

<div class="mb-3">
    <label class="form-label">Spesifikasi Barang</label>
    <input type="text" name="spesifikasi_barang"
           value="<?= $d['spesifikasi_barang'] ?>"
           class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Kondisi</label><br>
    <input type="radio" name="kondisi" value="baru"
        <?= $d['kondisi']=='baru'?'checked':'' ?>> Baru
    <input type="radio" name="kondisi" value="lama"
        <?= $d['kondisi']=='lama'?'checked':'' ?>> Lama
</div>

<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal"
           value="<?= $d['tanggal'] ?>"
           class="form-control">
</div>

<button class="btn btn-success">💾 Simpan</button>
<a href="distribusi.php" class="btn btn-secondary">Kembali</a>

</form>
</div>
</div>
</div>

</body>
</html>
