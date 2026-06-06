<?php
session_start();

// Bersihkan session
$_SESSION = [];

// Matikan cookie session jika ada
if (ini_get("session.use_cookies")) {
  $params = session_get_cookie_params();
  setcookie(session_name(), '', time() - 42000,
    $params['path'], $params['domain'],
    $params['secure'], $params['httponly']
  );
}

session_destroy();

// Redirect ke login agar tidak stuck di halaman lama
header('Location: login.php');
exit;

