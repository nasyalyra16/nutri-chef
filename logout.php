<?php
session_start();

// 1. Hancurkan semua data Sesi (Session)
$_SESSION = array();
if (ini_get("session_use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// 2. Hancurkan Cookie login secara paksa dengan waktu mundur dan path global "/"
if (isset($_COOKIE['user_login'])) {
    unset($_COOKIE['user_login']);
    setcookie('user_login', '', time() - 3600, '/');
}

// 3. Alihkan kembali ke halaman login utama
header("Location: login.php");
exit;
?>