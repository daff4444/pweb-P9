<?php
include("db.php");
$id = $_GET['id'];
$sql = "SELECT * FROM siswa WHERE id='$id'";
$query = mysqli_query($koneksi, $sql);
$siswa = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
</head>
<body>
    <h3>Edit Data Siswa</h3>
    <form action="proses-edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">
        <p>Nama: <input type="text" name="nama" value="<?php echo $siswa['nama']; ?>"></p>
        <p>Alamat: <textarea name="alamat"><?php echo $siswa['alamat']; ?></textarea></p>
        <p>Jenis Kelamin: 
            <input type="radio" name="jenis_kelamin" value="laki-laki" <?php if($siswa['jenis_kelamin']=='laki-laki') echo 'checked'; ?>> Laki-laki
            <input type="radio" name="jenis_kelamin" value="perempuan" <?php if($siswa['jenis_kelamin']=='perempuan') echo 'checked'; ?>> Perempuan
        </p>
        <p>Agama: <input type="text" name="agama" value="<?php echo $siswa['agama']; ?>"></p>
        <input type="submit" name="simpan" value="Simpan">
    </form>
</body>
</html>