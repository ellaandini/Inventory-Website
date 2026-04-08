<?php 
include "../config/koneksi.php"; 

// AMBIL ID dari URL
$id_pegawai = $_GET['id'] ?? '';

// AMBIL DATA pegawai yang akan diedit
$query = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai='$id_pegawai'");
$data = mysqli_fetch_array($query);

if(!$data) {
    echo "<script>alert('❌ Data tidak ditemukan!'); 
    window.location.href='pegawai.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pegawai - <?= htmlspecialchars($data['nama_pegawai']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg px-4 mt-0" style="background:linear-gradient(90deg,#1e40af,#3b82f6);">
        <span class="navbar-brand text-white fw-bold fs-4">
            Sistem Inventaris Kantor
            <div class="fs-6 fw-normal opacity-75">Edit Data Pegawai</div>
        </span>
        <div class="ms-auto bg-light bg-opacity-25 text-white px-3 py-2 rounded-3 fw-semibold">Admin IT</div>
    </nav>

    <!-- MENU -->
    <div class="bg-white py-3 shadow-sm">
        <div class="d-flex justify-content-center gap-5 fw-semibold">
            <a href="../index.php" class="text-dark text-decoration-none">📊 Dashboard</a>
            <a href="pegawai.php" class="text-primary border-bottom border-3 pb-1 text-decoration-none">👥 Data Pegawai</a>
            <a href="../barang/barang.php" class="text-dark text-decoration-none">💻 Barang</a>
            <a href="../distribusi/distribusi.php" class="text-dark text-decoration-none">🔁 Distribusi</a>
            <a href="../histori/histori.php" class="text-dark text-decoration-none">📜 Histori</a>
        </div>
    </div>

    <div class="container my-5">
        <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white text-center py-4">
                <i class="bi bi-pencil-square fs-1 mb-2 d-block"></i>
                <h4 class="mb-0 fw-bold">Edit Data Pegawai</h4>
                <small class="opacity-75">Update informasi <?= htmlspecialchars($data['nama_pegawai']) ?></small>
            </div>
            <div class="card-body p-4">
                <form method="post" action="proses_edit_pegawai.php">
                    <input type="hidden" name="id_pegawai" value="<?= htmlspecialchars($data['id_pegawai']) ?>">
                    
                    <!-- ID PEGAWAI (READONLY) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">ID Pegawai</label>
                        <input type="text" name="id_pegawai_view" class="form-control" 
                               value="<?= htmlspecialchars($data['id_pegawai']) ?>" readonly 
                               style="background-color: #f8f9fa; cursor: not-allowed;">
                        <div class="form-text">ID tidak dapat diubah (Primary Key)</div>
                    </div>

                    <!-- NOMOR PEGAWAI (EDITABLE) ⭐ BARU ⭐ -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Pegawai <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_pegawai" class="form-control" 
                               value="<?= htmlspecialchars($data['nomor_pegawai']) ?>" required 
                               placeholder="Contoh: EMP-001">
                        <div class="form-text">Nomor unik untuk dashboard</div>
                    </div>

                    <!-- NAMA PEGAWAI -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pegawai <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pegawai" class="form-control" 
                               value="<?= htmlspecialchars($data['nama_pegawai']) ?>" required>
                    </div>

                    <!-- PERUSAHAAN -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="perusahaan" class="form-control" 
                               value="<?= htmlspecialchars($data['perusahaan']) ?>" required>
                    </div>

                    <!-- DIVISI -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Divisi <span class="text-danger">*</span></label>
                        <input type="text" name="divisi" class="form-control" 
                               value="<?= htmlspecialchars($data['divisi']) ?>" required>
                    </div>

                    <!-- DEPARTEMEN -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="departemen" class="form-control" 
                               value="<?= htmlspecialchars($data['departemen']) ?>" required>
                    </div>

                    <!-- BUTTONS -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                        <a href="pegawai.php" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>