<?php 
include "../auth/cek_login.php"; 
include "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background: linear-gradient(135deg, #5f7cff, #7b5dbb);
            font-family: Arial, sans-serif;
        }
        /* HEADER */
        .topbar{
            background: linear-gradient(135deg, #1c4fd7, #3b82f6);
            color: #fff;
            padding: 25px 40px;
        }
        .topbar h2{
            margin:0;
            font-weight:bold;
        }
        .topbar p{
            margin:0;
            opacity:0.9;
        }

        /* CARD */
        .content{
            padding:40px;
        }
        .card-custom{
            background:#fff;
            border-radius:20px;
            padding:30px;
            box-shadow:0 20px 40px rgba(0,0,0,0.15);
        }

        /* BUTTON */
        .btn-add{
            background: linear-gradient(135deg, #10b981, #059669);
            color:#fff;
            border:none;
            border-radius:14px;
            padding:12px 20px;
            font-weight:bold;
            text-decoration:none;
        }
        .btn-add:hover{
            opacity:0.9;
            color:#fff;
        }

        /* TABLE */
        table th{
            background:#f1f5f9;
            color:#334155;
        }
        table th, table td{
            vertical-align:middle;
        }

        /* BACK */
        .btn-back{
            display:inline-block;
            margin-top:20px;
            color:#2563eb;
            font-weight:bold;
            text-decoration:none;
        }
        .btn-back:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg px-4"
     style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
    <span class="navbar-brand text-white fw-bold fs-4">
        Sistem Inventaris Kantor
        <div class="fs-6 fw-normal opacity-75">
            Mengelola Barang untuk di Distribusikan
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
        <a href="../barang/barang.php" 
            class="text-primary border-bottom border-3 pb-1 text-decoration-none">
            💻 Barang
        </a>
        <a href="../distribusi/distribusi.php"class="text-dark text-decoration-none">
            🔁 Distribusi Barang
        </a>
        <a href="../histori/histori.php" class="text-dark text-decoration-none">
            📜 Histori Data
        </a>

    </div>
</div>


<!-- CONTENT -->
<div class="content">
    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Data Barang</h4>
    <div class="d-flex gap-2">
        <input type="text" id="searchInput" class="form-control"
               placeholder="Cari / Spesifikasi Barang" style="max-width:250px;">
        <a href="tambah_barang.php" class="btn-add">➕ Tambah Barang</a>
    </div>
</div>


        <div class="table-responsive">
            <table class="table table-borderless table-hover" id="barangTable">
                <thead>
                    <tr>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Spesifikasi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM barang");
                while ($b = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td><?= $b['id_barang']; ?></td>
                        <td><?= $b['nama_barang']; ?></td>
                        <td><?= $b['jumlah_barang']; ?></td>
                        <td><?= $b['spesifikasi_barang']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#barangTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>


</body>
</html>
