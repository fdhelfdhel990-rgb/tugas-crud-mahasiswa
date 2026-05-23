<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard CRUD Mahasiswa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .btn-hover:hover { transform: scale(1.05); transition: 0.3s; }
        body { background-color: #f8f9fa; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-mortarboard-fill"></i> Sistem Mahasiswa</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 text-primary"><i class="bi bi-people-fill"></i> Data Mahasiswa</h5>
            <a href="tambah.php" class="btn btn-success btn-sm btn-hover"><i class="bi bi-plus-circle"></i> Tambah Data</a>
        </div>
        <div class="card-body">
            
            <!-- Alert Notifikasi -->
            <?php if(isset($_SESSION['pesan'])): ?>
                <div class="alert alert-<?= $_SESSION['tipe']; ?> alert-dismissible fade show" role="alert">
                    <?= $_SESSION['pesan']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php session_destroy(); endif; ?>

            <!-- Form Pencarian -->
            <form method="GET" action="index.php" class="mb-3 d-flex">
                <input type="text" name="cari" class="form-control me-2" placeholder="Cari berdasarkan Nama atau NIM..." value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                <?php if(isset($_GET['cari'])): ?>
                    <a href="index.php" class="btn btn-outline-danger ms-2"><i class="bi bi-x-circle"></i> Reset</a>
                <?php endif; ?>
            </form>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if(isset($_GET['cari'])) {
                            $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                            $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE '%$cari%' OR nim LIKE '%$cari%' ORDER BY id DESC");
                        } else {
                            $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
                        }

                        if(mysqli_num_rows($query) > 0) {
                            while($data = mysqli_fetch_array($query)) {
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <!-- Penggunaan htmlspecialchars untuk mencegah XSS -->
                            <td><?= htmlspecialchars($data['nim']); ?></td>
                            <td><?= htmlspecialchars($data['nama']); ?></td>
                            <td><?= htmlspecialchars($data['jurusan']); ?></td>
                            <td><?= htmlspecialchars($data['email']); ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-warning btn-sm btn-hover text-white"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="hapus.php?id=<?= $data['id']; ?>" class="btn btn-danger btn-sm btn-hover" onclick="return confirm('Apakah Anda yakin ingin menghapus data <?= htmlspecialchars($data['nama']); ?>?');"><i class="bi bi-trash-fill"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-danger'>Data tidak ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-auto fixed-bottom">
    <p class="mb-0">&copy; <?= date('Y'); ?> Project Praktikum Web. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>