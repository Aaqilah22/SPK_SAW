<?php
$host = "localhost";
$user = "root";     // default XAMPP
$pass = "";         // default: kosong
$db   = "saw_laptop";  // nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
