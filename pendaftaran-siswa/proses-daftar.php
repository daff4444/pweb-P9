<?php
include("db.php");

if (isset($_POST['daftar'])) {
    $nama          = $_POST['nama'];
    $alamat        = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama         = $_POST['agama'];

    $sql = "INSERT INTO siswa (nama, alamat, jenis_kelamin, agama) VALUES ('$nama', '$alamat', '$jenis_kelamin', '$agama')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        header("Location: list-siswa.php?status=sukses");
    } else {
        header("Location: list-siswa.php?status=gagal");
    }
}
?>