<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "lat_dbase"
);

if (!$koneksi) {
    die("Koneksi gagal");
}

$sql = "INSERT INTO tbl_mhs (FirstName, LastName, Age)
        VALUES ('Karina', 'Suwandi', 29)";

mysqli_query($koneksi, $sql);

$sql = "INSERT INTO tbl_mhs (FirstName, LastName, Age)
        VALUES ('Glenn', 'Gandari', 32)";

mysqli_query($koneksi, $sql);

echo "Data Karina Suwandi dan Glenn Gandari berhasil ditambahkan";

mysqli_close($koneksi);
?>