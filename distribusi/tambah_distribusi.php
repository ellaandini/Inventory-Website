<?php
include "../config/koneksi.php";
include "../auth/cek_login.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Distribusi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="
    background: linear-gradient(135deg,#6f7bd9,#7a5fb8);
    min-height:100vh;
">

<!-- HEADER -->
<nav class="navbar px-4"
     style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
    <span class="navbar-brand text-white fw-bold fs-4">
        Sistem Inventaris Kantor
        <div class="fs-6 fw-normal opacity-75">
            Form Distribusi Barang
        </div>
    </span>

    <div class="ms-auto bg-light bg-opacity-25 text-white px-3 py-2 rounded-3 fw-semibold">
        👤 Administrator
    </div>
</nav>

<!-- FORM CARD -->
<div class="container my-5">
    <div class="card border-0 shadow-lg rounded-4 p-4">

        <h3 class="fw-bold mb-4">Tambah Distribusi Barang</h3>

        <form method="post" action="proses_distribusi.php">

            <!-- BARANG -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Barang</label>
                <select name="id_barang" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php
                    $b = mysqli_query($koneksi, "SELECT * FROM barang");
                    while($br = mysqli_fetch_array($b)){
                        echo "<option value='{$br['id_barang']}'>{$br['nama_barang']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- PEGAWAI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Pegawai</label>
                <select name="id_pegawai" class="form-select" required>
                    <option value="">-- Pilih Pegawai --</option>
                    <?php
                    $p = mysqli_query($koneksi, "SELECT * FROM pegawai");
                    while($pg = mysqli_fetch_array($p)){
                        echo "<option value='{$pg['id_pegawai']}'>{$pg['nama_pegawai']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- SPESIFIKASI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Spesifikasi Barang</label>
                <select name="spesifikasi_barang" class="form-select" required>
                    <option value="">-- Pilih Spesifikasi --</option>
                    <?php
                    $s = mysqli_query($koneksi, "
                        SELECT spesifikasi_barang 
                        FROM barang 
                        GROUP BY spesifikasi_barang
                    ");
                    while($sp = mysqli_fetch_array($s)){
                        echo "<option value='{$sp['spesifikasi_barang']}'>{$sp['spesifikasi_barang']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- KONDISI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kondisi Barang</label>
                <div class="d-flex gap-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="kondisi" value="baru" required>
                        <label class="form-check-label">Baru</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="kondisi" value="lama">
                        <label class="form-check-label">Lama</label>
                    </div>
                </div>
            </div>

            <!-- TANGGAL -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Distribusi</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-3">
                <button type="submit"
                        class="btn btn-warning btn-lg text-white fw-semibold shadow">
                    Simpan Distribusi
                </button>

                <a href="distribusi.php"
                   class="btn btn-secondary btn-lg">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
