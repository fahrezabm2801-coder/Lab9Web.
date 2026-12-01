<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'latihan 1';

$conn = mysqli_connect($host, $user, $pass, $db);

if ($conn === false) {
    die('Koneksi ke database latihan1 gagal: ' .
        htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8'));
}

mysqli_set_charset($conn, 'utf8mb4');
