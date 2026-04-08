<?php 
include "../config/koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pegawai</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg px-4" style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
    <span class="navbar-brand text-white fw-bold fs-4">
        Sistem Inventaris Kantor
        <div class="fs-6 fw-normal opacity-75">Data-data seluruh pegawai</div>
    </span>
    <div class="ms-auto bg-light bg-opacity-25 text-white px-3 py-2 rounded-3 fw-semibold">Admin IT</div>
</nav>

<!-- MENU -->
<div class="bg-white py-3 shadow-sm">
    <div class="d-flex justify-content-center gap-5 fw-semibold">
        <a href="../index.php" class="text-dark text-decoration-none">📊 Dashboard</a>
        <a href="../pegawai/pegawai.php" class="text-primary border-bottom border-3 pb-1 text-decoration-none">👥 Data Pegawai</a>
        <a href="../barang/barang.php" class="text-dark text-decoration-none">💻 Barang</a>
        <a href="../distribusi/distribusi.php" class="text-dark text-decoration-none">🔁 Distribusi Barang</a>
        <a href="../histori/histori.php" class="text-dark text-decoration-none">📜 Histori Data</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">
            <h4 class="fw-bold mb-4">Data Pegawai</h4>
            
            <a href="tambah_pegawai.php" class="btn btn-success mb-3 fw-semibold shadow-sm">
                ➕ Tambah Pegawai
            </a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th width="8%">ID</th>
                            <th width="12%">No. Pegawai</th>
                            <th width="20%">Nama</th>
                            <th width="15%">Perusahaan</th>
                            <th width="15%">Divisi</th>
                            <th width="20%">Departemen</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
$q = mysqli_query($koneksi, "SELECT * FROM pegawai ORDER BY id_pegawai ASC");
if(mysqli_num_rows($q) > 0) {
    while($p = mysqli_fetch_array($q)){
?>
                        <tr>
                            <td class="fw-bold text-center"><?= htmlspecialchars($p['id_pegawai']) ?></td>
                            <td class="fw-semibold badge bg-light text-dark px-2 py-1"><?= htmlspecialchars($p['nomor_pegawai']) ?></td>
                            <td><?= htmlspecialchars($p['nama_pegawai']) ?></td>
                            <td><?= htmlspecialchars($p['perusahaan']) ?></td>
                            <td><?= htmlspecialchars($p['divisi']) ?></td>
                            <td><?= htmlspecialchars($p['departemen']) ?></td>
                            <td class="text-center">
                                <a href="edit_pegawai.php?id=<?= $p['id_pegawai'] ?>"
                                   class="btn btn-sm btn-outline-primary border-0 shadow-sm p-1"
                                   title="Edit <?= htmlspecialchars($p['nama_pegawai']) ?>">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        </tr>
<?php 
    }
} else {
?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data pegawai</td></tr>
<?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>