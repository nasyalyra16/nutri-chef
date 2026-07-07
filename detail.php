<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID dari tombol detail yang diklik
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = "SELECT * FROM resep WHERE id_resep = '$id'";
    $result = mysqli_query($koneksi, $query);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        die("Resep tidak ditemukan!");
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $row['judul_resep']; ?> - NutriChef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 mb-5" style="max-width: 700px;">
    <div class="card shadow">
        <?php if(!empty($row['foto_makanan'])) : ?>
            <img src="uploads/<?= $row['foto_makanan']; ?>" class="card-img-top" style="height: 350px; object-fit: cover;">
        <?php endif; ?>
        
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="text-success m-0"><?= $row['judul_resep']; ?></h2>
                <span class="badge bg-warning text-dark fs-5"><?= $row['estimasi_kalori']; ?> Kcal</span>
            </div>
            <hr>
            
            <h4 class="text-secondary fw-bold">🥦 Bahan-Bahan:</h4>
            <p style="white-space: pre-line; line-height: 1.8;"><?= htmlspecialchars($row['bahan_bahan']); ?></p>
            
            <h4 class="text-secondary fw-bold mt-4">🍳 Cara Membuat:</h4>
            <p style="white-space: pre-line; line-height: 1.8;"><?= htmlspecialchars($row['cara_membuat']); ?></p>
            
            <hr>
            <a href="dashboard.php" class="btn btn-secondary w-100">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>