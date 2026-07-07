<?php
include 'koneksi.php';
session_start();

// Aktifkan laporan error bawaan PHP agar tidak jadi layar putih lagi jika ada salah ketik
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Validasi Error Handling: Cek apakah ada ID data yang dikirim di URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Ambil nama file foto lama sebelum datanya dihapus dari database
    $query_foto = "SELECT foto_makanan FROM resep WHERE id_resep = '$id'";
    $result_foto = mysqli_query($koneksi, $query_foto);
    
    if ($result_foto && mysqli_num_rows($result_foto) > 0) {
        $data_foto = mysqli_fetch_assoc($result_foto);
        $nama_file_foto = $data_foto['foto_makanan'];
        
        // Hapus file foto fisik di folder uploads jika file tersebut ada
        if ($nama_file_foto != "" && file_exists("uploads/" . $nama_file_foto)) {
            unlink("uploads/" . $nama_file_foto);
        }
    }

    // Jalankan perintah hapus data di database
    $query_hapus = "DELETE FROM resep WHERE id_resep = '$id'";
    
    if (mysqli_query($koneksi, $query_hapus)) {
        // Jika sukses hapus, lempar balik ke dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        // Jika gagal hapus karena error database, tampilkan errornya
        die("Gagal menghapus data dari database: " . mysqli_error($koneksi));
    }
} else {
    die("Error: Tidak ada ID resep yang dipilih untuk dihapus.");
}
?>