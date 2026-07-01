<?php
// ============================================
// KONEKSI DATABASE
// Sesuaikan host, username, password jika perlu
// ============================================

$host     = "localhost";
$user     = "root";
$pass     = "";
$dbname   = "db_uas";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}