<?php 
include "auth/cek_login.php"; 
include "config/koneksi.php"; 

// STATISTIK PEGAWAI
$total_pegawai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pegawai"));
$pegawai_baru = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pegawai WHERE nomor_pegawai LIKE '%NEW%' OR nomor_pegawai LIKE '%001%'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            min-height: 100vh;
            background: linear-gradient(135deg, #5f7cff, #7b5dbb);
            font-family: Arial, sans-serif;
        }
        .dashboard-container{ padding: 40px; }
        .dashboard-card{
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .dashboard-title{ font-weight: bold; color: #3b5bdb; }
        .stat-card{
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 18px;
            color: white;
            padding: 25px;
            text-align: center;
            height: 120px;
            transition: 0.3s;
        }
        .stat-card:hover{ transform: translateY(-5px); }
        .stat-number{ font-size: 2.2rem; font-weight: bold; margin-bottom: 5px; }
        .stat-label{ font-size: 0.95rem; opacity: 0.95; }
        .menu-card{
            border-radius: 18px;
            padding: 25px;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            display: block;
            transition: 0.3s;
            height: 100%;
        }
        .menu-card:hover{ transform: translateY(-6px); opacity: 0.95; }
        .menu-barang{ background: linear-gradient(135deg, #4c6ef5, #5f3dc4); }
        .menu-pegawai{ background: linear-gradient(135deg, #15aabf, #0b7285); }
        .menu-distribusi{ background: linear-gradient(135deg, #82c91e, #5c940d); }
        .menu-histori{ background: linear-gradient(135deg, #fa5252, #c92a2a); }
        .logout-btn{
            background: linear-gradient(135deg, #ff6b6b, #c92a2a);
            border-radius: 12px;
            padding: 10px 20px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        .logout-btn:hover{ opacity: 0.9; color: #fff; }
        .pegawai-list{ max-height: 300px; overflow-y: auto; }
        .pegawai-item{ 
            padding: 12px; 
            border-bottom: 1px solid #eee; 
            display: flex; 
            justify-content: space-between;
            align-items: center;
        }
        .pegawai-item:last-child{ border-bottom: none; }
        .pegawai-no{ font-weight: bold; color: #3b5bdb; }
    </style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg px-4" style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
    <span class="navbar-brand text-white fw-bold fs-4">
        Sistem Inventaris Kantor
        <div class="fs-6 fw-normal opacity-75">
            Sistem Inventori Kantor Dalam Mengelola Barang Perusahaan
        </div>
    </span>
    <div class="ms-auto bg-light bg-opacity-25 text-white px-3 py-2 rounded-3 fw-semibold">Admin IT</div>
</nav>

<div class="container dashboard-container">
    <!-- STATISTIK CARD -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number"><?= $total_pegawai ?></div>
                <div class="stat-label">👥 Total Pegawai</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number"><?= $pegawai_baru ?></div>
                <div class="stat-label">👤 Pegawai Baru</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-box-seam fs-1 mb-3"></i>
                <div class="stat-label">📦 Total Barang</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-arrow-right-circle fs-1 mb-3"></i>
                <div class="stat-label">🚚 Distribusi</div>
            </div>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="dashboard-title">📦 Dashboard Inventori</h3>
                <p class="text-muted mb-0">Admin IT – Sistem Manajemen Barang</p>
            </div>
            <a href="auth/logout.php" class="logout-btn">Logout</a>
        </div>

        <!-- LIST PEGAWAI TERBARU -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-people"></i> Pegawai Terbaru</h6>
                    </div>
                    <div class="card-body p-0 pegawai-list">
<?php
$q_pegawai = mysqli_query($koneksi, "SELECT nomor_pegawai, nama_pegawai FROM pegawai ORDER BY id_pegawai DESC LIMIT 5");
if(mysqli_num_rows($q_pegawai) > 0) {
    while($p = mysqli_fetch_array($q_pegawai)) {
?>
                        <div class="pegawai-item">
                            <div>
                                <div class="pegawai-no"><?= $p['nomor_pegawai'] ?></div>
                                <small class="text-muted"><?= $p['nama_pegawai'] ?></small>
                            </div>
                            <a href="pegawai/pegawai.php" class="btn btn-sm btn-outline-primary">Lihat</a>
                        </div>
<?php 
    }
} else {
?>
                        <div class="text-center py-4 text-muted">
                            Belum ada pegawai
                        </div>
<?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-graph-up"></i> Aktivitas</h6>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="bi bi-activity fs-1 text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada aktivitas</h5>
                        <small class="text-muted">Distribusi & histori akan muncul disini</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- MENU UTAMA -->
        <div class="row g-4">
            <div class="col-md-3">
                <a href="barang/barang.php" class="menu-card menu-barang">
                    📦<br>Data Barang
                </a>
            </div>
            <div class="col-md-3">
                <a href="pegawai/pegawai.php" class="menu-card menu-pegawai">
                    👨‍💼<br>Data Pegawai
                </a>
            </div>
            <div class="col-md-3">
                <a href="distribusi/distribusi.php" class="menu-card menu-distribusi">
                    🚚<br>Distribusi Barang
                </a>
            </div>
            <div class="col-md-3">
                <a href="histori/histori.php" class="menu-card menu-histori">
                    🕒<br>Histori Barang
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>