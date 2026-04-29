<?php
$host = 'localhost';
$user = 'root';      // default XAMPP
$pass = '';          // default XAMPP
$db   = 'smks_poncol';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>