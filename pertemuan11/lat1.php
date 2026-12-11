<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";

$link = mysqli_connect(
    $servername,
    $dbusername,
    $dbpassword
);

if (!$link) {
    die("Tidak dapat terhubung ke server");
} else {
    echo "ok....koneksi berhasil";
}
?>
