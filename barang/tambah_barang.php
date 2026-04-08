<?php include "../auth/cek_login.php"; ?>
<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== BACKGROUND UNGU BIRU ===== */
body{
    min-height:100vh;
    margin:0;
    font-family: 'Inter', system-ui, sans-serif;
    background: linear-gradient(135deg,
        #3b82f6 0%,
        #6366f1 40%,
        #7c3aed 100%);
}

/* ===== WRAPPER TENGAH ===== */
.page-wrapper{
    max-width:1100px;
    margin:80px auto;
    padding:0 20px;
}

/* ===== CARD PUTIH BESAR ===== */
.card-custom{
    background:#fff;
    border-radius:28px;
    box-shadow:
        0 30px 60px rgba(0,0,0,.18),
        0 12px 24px rgba(0,0,0,.1);
    overflow:hidden;
}

/* ===== HEADER BIRU ===== */
.card-header-custom{
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    padding:28px 36px;
    color:#fff;
}

.card-header-custom h5{
    margin:0;
    font-size:22px;
    font-weight:600;
}

/* ===== BODY ===== */
.card-body-custom{
    padding:40px;
}

/* ===== INPUT ===== */
.form-control{
    height:52px;
    border-radius:14px;
    border:1px solid #e5e7eb;
}

/* ===== BUTTON ===== */
.btn-success{
    background:linear-gradient(90deg,#16a34a,#22c55e);
    border:none;
    border-radius:14px;
    padding:12px 32px;
}

.btn-secondary{
    border-radius:14px;
    padding:12px 32px;
}
</style>
</head>

<body>

<div class="page-wrapper">
    <div class="card-custom">

        <div class="card-header-custom">
            <h5>Tambah Barang</h5>
        </div>

        <div class="card-body-custom">
            <form method="post" action="proses_barang.php">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Barang</label>
                    <input type="number" name="jumlah_barang" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Spesifikasi Barang</label>
                    <input type="text" name="spesifikasi_barang" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="barang.php" class="btn btn-secondary ms-2">Kembali</a>

            </form>
        </div>

    </div>
</div>

</body>
</html>
