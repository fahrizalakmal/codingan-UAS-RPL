<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventory_kopi"; // Sesuai dengan nama database di phpMyAdmin kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>