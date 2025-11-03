<?php
// koneksi.php
// Detail koneksi database
$host = 'localhost';
$db = 'ksi2025'; // Nama database
$user = 'root'; // Username database
$pass = ''; // Password database
// Buat koneksi MySQLi
$conn = new mysqli($host, $user, $pass, $db);
// Set charset ke UTF-8
$conn->set_charset("utf8");
// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
