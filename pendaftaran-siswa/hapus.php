<?php
include("db.php");
$id = $_GET['id'];
$sql = "DELETE FROM siswa WHERE id='$id'";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("Location: list-siswa.php");
} else {
    echo "Gagal menghapus data.";
}
?>