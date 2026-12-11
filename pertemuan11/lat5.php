<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "lat_dbase"
);

$hasil = mysqli_query($koneksi, "SELECT * FROM tbl_mhs");

while ($data = mysqli_fetch_row($hasil)) {
    echo "$data[0] $data[1] $data[2] $data[3]<br>";
}

mysqli_close($koneksi);
?>