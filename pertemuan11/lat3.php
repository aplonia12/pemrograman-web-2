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

$sql = "CREATE TABLE IF NOT EXISTS tbl_mhs (
    mhsID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    FirstName VARCHAR(15),
    LastName VARCHAR(15),
    Age INT
)";

if (mysqli_query($koneksi, $sql)) {
    echo "Tabel berhasil dibuat<br>";
}

$sql = "INSERT INTO tbl_mhs (FirstName, LastName, Age)
        VALUES ('Anjar', 'Prabowo', 25)";

if (mysqli_query($koneksi, $sql)) {
    echo "Data Anjar Prabowo berhasil ditambahkan";
}

mysqli_close($koneksi);
?>