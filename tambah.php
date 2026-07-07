<?php
include 'koneksi.php';
session_start();

// Aktifkan laporan error agar tidak menjadi layar putih jika ada typo
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $judul   = mysqli_real_escape_string($koneksi, $_POST['judul_resep']);
    $bahan   = mysqli_real_escape_string($koneksi, $_POST['bahan_bahan']);
    $cara    = mysqli_real_escape_string($koneksi, $_POST['cara_membuat']);
    $kalori  = mysqli_real_escape_string($koneksi, $_POST['estimasi_kalori']);
    $id_user = $_SESSION['id_user'];

    // Error Handling di Sisi PHP (Validasi Angka)
    if (!is_numeric($kalori)) {
        echo "<script>alert('Error: Kalori harus berupa angka!'); window.history.back();</script>";
        exit;
    }

    // --- PROSES UPLOAD GAMBAR ---
    $foto_name = $_FILES['foto_makanan']['name'];
    $foto_tmp  = $_FILES['foto_makanan']['tmp_name'];
    $foto_size = $_FILES['foto_makanan']['size'];
    
    // Default jika tidak upload gambar
    $foto_final = ""; 

    if (!empty($foto_name)) {
        $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
        $x = explode('.', $foto_name);
        $ekstensi = strtolower(end($x));

        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            if ($foto_size < 2044070) {
                // Berikan nama unik agar tidak bentrok
                $foto_final = time() . '_' . $foto_name;
                
                // Proses pemindahan file ke folder uploads
                if (!move_uploaded_file($foto_tmp, 'uploads/' . $foto_final)) {
                    echo "<script>alert('Gagal memindahkan gambar! Pastikan folder uploads sudah Anda buat di dalam folder nutri-chef.'); window.history.back();</script>";
                    exit;
                }
            } else {
                echo "<script>alert('Error: Ukuran file terlalu besar! Maksimal 2MB'); window.history.back();</script>";
                exit;
            }
        } else {
            echo "<script>alert('Error: Ekstensi file harus JPG, JPEG, atau PNG!'); window.history.back();</script>";
            exit;
        }
    }
    // ----------------------------

    $query = "INSERT INTO resep (judul_resep, bahan_bahan, cara_membuat, estimasi_kalori, id_user, foto_makanan) 
              VALUES ('$judul', '$bahan', '$cara', '$kalori', '$id_user', '$foto_final')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboard.php");
        exit;
    } else {
        die("Gagal menambahkan data ke database: " . mysqli_error($koneksi));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep - NutriChef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 mb-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="text-center text-success mb-3">Tambah Resep Sehat Baru</h3>
            <p class="text-muted text-center small">Kelola menu diet harian dengan gizi seimbang</p>
            <hr>
            
            <form action="" method="POST" enctype="multipart/form-data" id="formResep">
                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Resep</label>
                    <input type="text" name="judul_resep" class="form-control" placeholder="Contoh: Salad Ayam Panggang Saus Lemon" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Bahan-Bahan</label>
                    <textarea name="bahan_bahan" class="form-control" rows="4" placeholder="Contoh:&#10;- 150g Dada ayam fillet&#10;- 1 Ikat selada segar" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Cara Membuat</label>
                    <textarea name="cara_membuat" class="form-control" rows="4" placeholder="Contoh:&#10;1. Panggang dada ayam di teflon anti lengket..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Estimasi Kalori (Kcal)</label>
                    <input type="text" name="estimasi_kalori" id="kalori" class="form-control" placeholder="Contoh: 320" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Foto Masakan Sehat</label>
                    <input type="file" name="foto_makanan" class="form-control" accept="image/*">
                    <div class="form-text">Format: JPG/JPEG/PNG. Maksimal 2MB.</div>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="dashboard.php" class="btn btn-secondary px-4">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-success px-4">Simpan Resep</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('formResep').addEventListener('submit', function(event) {
    var inputKalori = document.getElementById('kalori').value;
    if (isNaN(inputKalori)) {
        alert('Gagal mengirim! Kolom Estimasi Kalori wajib diisi dengan ANGKA saja.');
        event.preventDefault(); 
    }
});
</script>
</body>
</html>