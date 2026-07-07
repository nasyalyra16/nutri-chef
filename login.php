<?php
include 'koneksi.php';
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek apakah ada Cookie "remember_username" untuk auto-fill nama pengguna di form
$saved_username = "";
if (isset($_COOKIE['remember_username'])) {
    $saved_username = htmlspecialchars($_COOKIE['remember_username']);
}

// Cek apakah ada Cookie "user_login" (Remember Me versi masuk otomatis)
if (!isset($_SESSION['username']) && isset($_COOKIE['user_login'])) {
    $username_cookie = mysqli_real_escape_string($koneksi, $_COOKIE['user_login']);
    $query_cookie = mysqli_query($koneksi, "SELECT id_user, username FROM users WHERE username='$username_cookie'");
    if ($query_cookie && mysqli_num_rows($query_cookie) > 0) {
        $data_cookie = mysqli_fetch_assoc($query_cookie);
        $_SESSION['username'] = $data_cookie['username'];
        $_SESSION['id_user'] = $data_cookie['id_user'];
    }
}

// Jika sudah ada session aktif, langsung lempar ke dashboard tanpa muter-muter cookie lagi
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";

// 1. LOGIKA PROSES MASUK (LOGIN)
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Username dan Password tidak boleh kosong!";
    } else {
        $password_md5 = md5($password);
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password_md5'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['username'] = $row['username'];
            $_SESSION['id_user'] = $row['id_user'];

            // Jika tombol 'Ingat Saya' dicentang
            if (isset($_POST['remember'])) {
                // Simpan cookie login otomatis (30 hari)
                setcookie('user_login', $row['username'], time() + (3600 * 24 * 30), "/");
                // Simpan cookie teks username untuk auto-fill (30 hari)
                setcookie('remember_username', $row['username'], time() + (3600 * 24 * 30), "/");
            } else {
                // Jika tidak dicentang, bersihkan cookie yang tertinggal
                if (isset($_COOKIE['user_login'])) {
                    setcookie('user_login', '', time() - 3600, "/");
                }
                if (isset($_COOKIE['remember_username'])) {
                    setcookie('remember_username', '', time() - 3600, "/");
                }
            }

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau Password salah!";
        }
    }
}

// 2. LOGIKA PROSES DAFTAR (REGISTER)
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username_reg']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password_reg']);
    $confirm_password = mysqli_real_escape_string($koneksi, $_POST['confirm_password_reg']);

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Semua kolom pendaftaran wajib diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            $error = "Username sudah terdaftar! Gunakan nama lain.";
        } else {
            $password_secure = md5($password);
            $query_reg = "INSERT INTO users (username, password) VALUES ('$username', '$password_secure')";
            
            if (mysqli_query($koneksi, $query_reg)) {
                $new_id = mysqli_insert_id($koneksi);
                
                $_SESSION['username'] = $username;
                $_SESSION['id_user'] = $new_id;
                
                // Set cookie pendaftaran awal
                setcookie('user_login', $username, time() + (3600 * 24 * 30), "/");
                setcookie('remember_username', $username, time() + (3600 * 24 * 30), "/");

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth - NutriChef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            background: #ffffff;
        }
        .btn-custom {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(56, 239, 125, 0.4);
            color: white;
        }
        .form-control:focus {
            border-color: #38ef7d;
            box-shadow: 0 0 0 0.25rem rgba(56, 239, 125, 0.25);
        }
        .logo-section {
            font-size: 3rem;
            line-height: 1;
        }
        .toggle-link {
            color: #11998e;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
        }
        .toggle-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4 px-4">
            <div class="card login-card p-4">
                <div class="card-body">
                    <div class="text-center mb-2 logo-section text-dark">
                        <i class="bi bi-frying-pan"></i>
                        <div style="font-size: 1.5rem; margin-top: -12px;"><i class="bi bi-utensils text-warning"></i></div>
                    </div>
                    <h3 class="text-center fw-bold text-dark mb-1">NutriChef</h3>
                    <p class="text-center text-muted small mb-4">Manajemen Kalori & Diet Sehat</p>
                    
                    <?php if (!empty($error)) : ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div id="loginForm">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label text-secondary small fw-bold">Username</label>
                                <input type="text" id="username" name="username" class="form-control" autocomplete="username" placeholder="Masukkan username" value="<?= $saved_username; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label text-secondary small fw-bold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" placeholder="••••••••" required>
                            </div>
                            <div class="mb-4 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember" <?= !empty($saved_username) ? 'checked' : ''; ?>>
                                <label class="form-check-label text-secondary small" for="remember">Ingat Saya</label>
                            </div>
                            <button type="submit" name="login" class="btn btn-custom w-100 py-2 mb-3">Masuk ke Dashboard</button>
                        </form>
                        <p class="text-center small text-muted">Belum punya akun? <span class="toggle-link" onclick="toggleForm()">Daftar Disini</span></p>
                    </div>

                    <div id="registerForm" style="display: none;">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="username_reg" class="form-label text-secondary small fw-bold">Username Baru</label>
                                <input type="text" id="username_reg" name="username_reg" class="form-control" autocomplete="username" placeholder="Buat username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_reg" class="form-label text-secondary small fw-bold">Password</label>
                                <input type="password" id="password_reg" name="password_reg" class="form-control" autocomplete="new-password" placeholder="Buat password" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-secondary small fw-bold">Konfirmasi Password</label>
                                <input type="password" name="confirm_password_reg" class="form-control" autocomplete="new-password" placeholder="Ulangi password" required>
                            </div>
                            <button type="submit" name="register" class="btn btn-custom w-100 py-2 mb-3">Daftar Akun Baru</button>
                        </form>
                        <p class="text-center small text-muted">Sudah punya akun? <span class="toggle-link" onclick="toggleForm()">Masuk Disini</span></p>
                    </div>

                </div>
            </div>
            <div class="text-center mt-3">
                <p class="text-white-50 small">&copy; 2026 NutriChef.</p>
            </div>
        </div>
    </div>
</div>

<script>
function toggleForm() {
    var loginForm = document.getElementById("loginForm");
    var registerForm = document.getElementById("registerForm");
    if (loginForm.style.display === "none") {
        loginForm.style.display = "block";
        registerForm.style.display = "none";
    } else {
        loginForm.style.display = "none";
        registerForm.style.display = "block";
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>