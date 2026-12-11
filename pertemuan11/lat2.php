<?php
$koneksi = mysqli_connect("localhost", "root", "");

if (!$koneksi) {
    die("Koneksi gagal");
}

$dbname = "lat_dbase";

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";

if (mysqli_query($koneksi, $sql)) {
    echo "Database $dbname berhasil dibuat";
} else {
    echo "Database gagal dibuat";
}

mysqli_close($koneksi);
?>