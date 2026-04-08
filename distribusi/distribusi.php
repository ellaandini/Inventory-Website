<?php
include "../auth/cek_login.php";
include "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Distribusi Barang</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="
    background: linear-gradient(135deg,#6f7bd9,#7a5fb8);
    min-height:100vh;
">


<!-- HEADER -->
<nav class="navbar navbar-expand-lg px-4"
     style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
    <span class="navbar-brand text-white fw-bold fs-4">
        Sistem Inventaris Kantor
        <div class="fs-6 fw-normal opacity-75">
            Distribusi barang ke pegawai
        </div>
    </span>

    <div class="ms-auto bg-light bg-opacity-25 text-white px-3 py-2 rounded-3 fw-semibold">
        Admin IT
    </div>
</nav>

<!-- MENU -->
<div class="bg-white py-3 shadow-sm">
    <div class="d-flex justify-content-center gap-5 fw-semibold">

        <a href="../index.php" class="text-dark text-decoration-none">
            📊 Dashboard
        </a>
        <a href="../pegawai/pegawai.php" class="text-dark text-decoration-none">
            👥 Data Pegawai
        </a>
        <a href="../barang/barang.php" class="text-dark text-decoration-none">
            💻 Barang
        </a>
        <a href="../distribusi/distribusi.php"
           class="text-primary border-bottom border-3 pb-1 text-decoration-none">
            🔁 Distribusi Barang
        </a>
        <a href="../histori/histori.php" class="text-dark text-decoration-none">
            📜 Histori Data
        </a>

    </div>
</div>

<!-- CARD -->
<div class="container my-5">
    <div class="card border-0 shadow-lg rounded-4 p-4">

        <!-- TITLE + BUTTON -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">Distribusi Barang</h3>

            <a href="tambah_distribusi.php"
               class="btn btn-warning btn-lg fw-semibold text-white shadow">
                ➕ Distribusi Baru
            </a>
        </div>

                <!-- SEARCH -->
        <form method="get" id="searchForm" class="row mb-4">
            <div class="col-md-4 ms-auto">
                <div class="input-group">
                    <input 
                        type="text"
                        name="keyword"
                        id="searchInput"
                        class="form-control"
                        placeholder="Cari ID / Nama Pegawai"
                        value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
                    <button class="btn btn-primary">
                        Cari
                    </button>
                </div>
            </div>
        </form>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr class="text-secondary">
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Nama Pegawai</th>
                        <th>Spesifikasi Barang</th>
                        <th>Kondisi</th>
                        <th>Tanggal Distribusi</th>
                        <th class="text-center">Aksi</th>

                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$query = "
    SELECT 
        distribusi.*,
        barang.nama_barang,
        pegawai.nama_pegawai,
        pegawai.id_pegawai
    FROM distribusi
    JOIN barang ON distribusi.id_barang = barang.id_barang
    JOIN pegawai ON distribusi.id_pegawai = pegawai.id_pegawai
";

if ($keyword != '') {
    $query .= "
        WHERE 
            pegawai.id_pegawai LIKE '%$keyword%'
            OR pegawai.nama_pegawai LIKE '%$keyword%'
    ";
}

$data = mysqli_query($koneksi, $query);


                while ($d = mysqli_fetch_array($data)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['nama_barang'] ?></td>
                        <td><?= $d['nama_pegawai'] ?></td>
                        <td><?= $d['spesifikasi_barang'] ?></td>
                        <td>
                            <span class="badge bg-<?= $d['kondisi']=='baru'?'success':'secondary' ?>">
                                <?= ucfirst($d['kondisi']) ?>
                            </span>
                        </td>
                        <td><?= $d['tanggal'] ?></td>
                        <td class="text-center">

                            <td>
                            <?php
                            echo '
                                <a href="edit_distribusi.php?id='.$d['id_distribusi'].'"
                            class="btn btn-sm btn-warning text-white me-1">
                            ✏️ Edit
                            </a>

                                <a href="hapus_distribusi.php?id='.$d['id_distribusi'].'"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm(\'Yakin hapus data distribusi ini?\')">
                            🗑 Hapus
                            </a>';
                            ?>
                            </td>

                        </td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- BACK -->
        <div class="mt-3">
            <a href="../index.php" class="text-decoration-none fw-semibold text-secondary">
                ← Kembali ke Menu Utama
            </a>
        </div>

    </div>
</div>

<script>
const input = document.getElementById('searchInput');

input.addEventListener('input', function () {
    if (this.value.trim() === '') {
        window.location.href = 'distribusi.php';
    }
});
</script>


</body>
</html>
