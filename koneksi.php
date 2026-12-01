<?php
$host     = "127.0.0.1";
$user     = "root";
$password = "12345678";
$database = "NusaLesCalistung_db";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>