<?php
include 'koneksi.php';
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['username']) || !isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Query mengambil data resep
$query = "SELECT * FROM resep WHERE id_user = '$id_user'";
$result = mysqli_query($koneksi, $query);

// Mengambil data untuk fitur Ringkasan (Mini Widgets)
$total_resep = mysqli_num_rows($result);

$query_kalori = mysqli_query($koneksi, "SELECT SUM(estimasi_kalori) as total_kalori FROM resep WHERE id_user = '$id_user'");
$data_kalori = mysqli_fetch_assoc($query_kalori);
$total_kalori = $data_kalori['total_kalori'] ?? 0;

// Batas target kalori harian standar (bisa kamu sesuaikan angkanya)
$target_kalori_harian = 2000; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NutriChef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .card-counter {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        }
        .card-counter:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .card-table {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        }
        .table th {
            font-weight: 600;
            color: #495057;
            text-transform: uppercase;
            font-size: 0.85rem;
            border-bottom: 2px solid #dee2e6;
        }
        .img-recipe {
            width: 80px; 
            height: 60px; 
            object-fit: cover; 
            border-radius: 8px;
        }
        .btn-add {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            color: white;
            font-weight: 600;
        }
        .btn-add:hover {
            color: white;
            transform: translateY(-1px);
        }
        .search-box {
            border-radius: 10px;
        }
        .search-box:focus {
            border-color: #38ef7d;
            box-shadow: 0 0 0 0.25rem rgba(56, 239, 125, 0.25);
        }
        .alert-reminder {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#">
            <i class="bi bi-frying-pan text-light me-1"></i>
            <i class="bi bi-utensils text-warning me-2"></i>NutriChef
        </a>
        <div class="ms-auto d-flex align-items-center">
            <span class="navbar-text text-white me-3 fs-6">
                <i class="bi bi-person-circle me-1"></i> Halo, <strong class="text-warning"><?= htmlspecialchars($_SESSION['username']); ?></strong>!
            </span>
            <a href="logout.php" class="btn btn-sm btn-danger px-3 rounded-pill">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Kelola Menu Diet Sehat</h2>
            <p class="text-muted small m-0">Atur program gizi dan porsi kalori harian Anda</p>
        </div>
        <a href="tambah.php" class="btn btn-add px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Resep Baru
        </a>
    </div>

    <!-- FITUR BARU: PENGINGAT AMBANG BATAS KALORI -->
    <?php 
    // Hitung persentase kalori saat ini dari target
    $persentase = ($total_kalori / $target_kalori_harian) * 100;

    if ($total_kalori >= $target_kalori_harian) : ?>
        <div class="alert alert-danger alert-reminder d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-3 me-3 text-danger"></i>
            <div>
                <strong class="d-block">⚠️ Wah, Batas Kalori Terlewati!</strong>
                Total kalori resep Anda (<span class="fw-bold"><?= number_format($total_kalori, 0, ',', '.'); ?> Kcal</span>) sudah melebihi batas ideal harian sebesar <span class="fw-bold"><?= $target_kalori_harian; ?> Kcal</span>. Kurangi porsi atau ganti dengan menu yang lebih ringan ya!
            </div>
        </div>
    <?php elseif ($persentase >= 85) : ?>
        <div class="alert alert-warning alert-reminder d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-warning"></i>
            <div>
                <strong class="d-block">⚠️ Hati-hati, Kalori Hampir Penuh!</strong>
                Akumulasi energi sudah mencapai <span class="fw-bold"><?= number_format($total_kalori, 0, ',', '.'); ?> Kcal</span> (<?= round($persentase); ?>% dari batas harian). Sedikit lagi resep Anda menyentuh batas maksimum harian.
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-success alert-reminder d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-3 me-3 text-success"></i>
            <div>
                <strong class="d-block">✅ Kalori dalam Batas Aman</strong>
                Menu diet Anda seimbang. Total kalori saat ini baru terpakai <span class="fw-bold"><?= number_format($total_kalori, 0, ',', '.'); ?> Kcal</span> dari kuota <span class="fw-bold"><?= $target_kalori_harian; ?> Kcal</span> hari ini. Keep it up Chef!
            </div>
        </div>
    <?php endif; ?>

    <!-- MINI WIDGETS SUMMARY -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-counter bg-white p-3 border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="bi bi-journal-text text-success fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1 fw-bold">TOTAL KOLEKSI RESEP</h6>
                        <h3 class="fw-bold text-dark mb-0"><?= $total_resep; ?> <span class="fs-6 fw-normal text-muted">Menu</span></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-counter bg-white p-3 border-start border-warning border-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="bi bi-fire text-warning fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1 fw-bold">TOTAL ESTIMASI ENERGI</h6>
                        <h3 class="fw-bold text-dark mb-0"><?= number_format($total_kalori, 0, ',', '.'); ?> <span class="fs-6 fw-normal text-muted">Kcal / <?= $target_kalori_harian; ?> Kcal</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LIVE SEARCH FILTER & TABEL -->
    <div class="card card-table p-4 bg-white mb-5">
        <div class="row mb-3 align-items-center">
            <div class="col-md-4 ms-auto">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control bg-light border-start-0 search-box" placeholder="Cari resep dietmu...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle m-0" id="recipeTable">
                <thead>
                    <tr>
                        <th style="width: 8%;" class="text-center">No</th>
                        <th style="width: 15%;">Foto</th>
                        <th>Judul Resep</th>
                        <th style="width: 18%;">Estimasi Kalori</th>
                        <th style="width: 20%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td class="text-center fw-bold text-muted row-number"><?= $no++; ?></td>
                        <td>
                            <?php if($row['foto_makanan'] != "") : ?>
                                <img src="uploads/<?= htmlspecialchars($row['foto_makanan']); ?>" alt="Foto Resep" class="img-recipe">
                            <?php else : ?>
                                <div class="bg-light text-center rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 60px;">
                                    <i class="bi bi-image text-muted fs-4"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="fw-bold text-dark fs-6 d-block recipe-title"><?= htmlspecialchars($row['judul_resep']); ?></span>
                        </td>
                        <td>
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2 rounded-pill fw-bold">
                                <i class="bi bi-fire me-1"></i><?= htmlspecialchars($row['estimasi_kalori']); ?> Kcal
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm rounded">
                                <a href="detail.php?id=<?= $row['id_resep']; ?>" class="btn btn-light btn-sm text-info fw-bold px-3">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat
                                </a>
                                <a href="hapus.php?id=<?= $row['id_resep']; ?>" class="btn btn-light btn-sm text-danger fw-bold px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus resep sehat ini?');">
                                    <i class="bi bi-trash3-fill me-1"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($result) == 0) : ?>
                    <tr id="noDataRow">
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x display-4 d-block mb-2"></i>
                            Belum ada resep yang ditambahkan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JAVASCRIPT UNTUK LIVE SEARCH -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#recipeTable tbody tr:not(#noDataRow)');
    let hasData = false;

    rows.forEach(row => {
        let title = row.querySelector('.recipe-title').textContent.toLowerCase();
        if (title.includes(filter)) {
            row.style.display = '';
            hasData = true;
        } else {
            row.style.display = 'none';
        }
    });

    let noDataRow = document.getElementById('noDataRow');
    if (!hasData && rows.length > 0) {
        if (!noDataRow) {
            let tbody = document.querySelector('#recipeTable tbody');
            let newRow = document.createElement('tr');
            newRow.id = 'noDataRow';
            newRow.innerHTML = `<td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-search display-4 d-block mb-2"></i>
                                    Resep "${this.value}" tidak ditemukan.
                                </td>`;
            tbody.appendChild(newRow);
        } else {
            noDataRow.style.display = '';
            noDataRow.innerHTML = `<td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-search display-4 d-block mb-2"></i>
                                    Resep "${this.value}" tidak ditemukan.
                                </td>`;
        }
    } else if (noDataRow) {
        if(rows.length === 0) {
            noDataRow.style.display = ''; 
        } else {
            noDataRow.style.display = 'none';
        }
    }
});
</script>

</body>
</html>