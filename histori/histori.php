<?php 
include "../config/koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Histori Distribusi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="
    background: linear-gradient(135deg,#6f7bd9,#7a5fb8);
    min-height:100vh;">

<!-- HEADER -->
<nav class="navbar px-4"
     style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
    <span class="navbar-brand text-white fw-bold fs-4">
        Sistem Inventaris Kantor
        <div class="fs-6 fw-normal opacity-75">
            Histori Distribusi Barang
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
        <a href="../distribusi/distribusi.php"class="text-dark text-decoration-none">
            🔁 Distribusi Barang
        </a>
        <a href="../histori/histori.php" 
            class="text-primary border-bottom border-3 pb-1 text-decoration-none">
            📜 Histori Data
        </a>

    </div>
</div>

<!-- CONTENT -->
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Histori Distribusi Barang</h4>

            <form method="get" id="searchForm" class="row mb-3">
                <div class="col-md-4 ms-auto">
                    <div class="input-group">
                        <input 
                            type="text" 
                            name="id_barang"
                            id="searchInput"
                            class="form-control"
                            placeholder="Cari Barang"
                            value="<?= isset($_GET['id_barang']) ? $_GET['id_barang'] : '' ?>"
                        >
                        <button class="btn btn-primary" type="submit">
                            Cari
                        </button>
                    </div>
                </div>
            </form>


            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Barang</th>
                            <th>Pegawai</th>
                            <th>Divisi</th>
                            <th>Departemen</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    $id_barang = isset($_GET['id_barang']) ? $_GET['id_barang'] : '';

                    $sql = "
                        SELECT 
                            barang.id_barang,
                            barang.nama_barang, 
                            pegawai.nama_pegawai, 
                            pegawai.divisi, 
                            pegawai.departemen, 
                            distribusi.tanggal
                        FROM distribusi
                        JOIN barang ON distribusi.id_barang = barang.id_barang
                        JOIN pegawai ON distribusi.id_pegawai = pegawai.id_pegawai
                    ";

                    if ($id_barang != '') {
                        $sql .= " WHERE barang.id_barang LIKE '%$id_barang%'";
                    }

                    $q = mysqli_query($koneksi, $sql);


                    while($h = mysqli_fetch_array($q)){
                    ?>
                        <tr>
                            <td><?= $h['nama_barang'] ?></td>
                            <td><?= $h['nama_pegawai'] ?></td>
                            <td><?= $h['divisi'] ?></td>
                            <td><?= $h['departemen'] ?></td>
                            <td><?= date('d-m-Y', strtotime($h['tanggal'])) ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
const input = document.getElementById('searchInput');

input.addEventListener('input', function () {
    if (this.value.trim() === '') {
        window.location.href = 'histori.php';
    }
});
</script>

</body>
</html>
