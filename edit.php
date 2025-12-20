<?php
include "config/koneksi.php";

/* =====================
   AMBIL ID
   ===================== */
if (!isset($_GET['id'])) {
    header("Location: data.php");
    exit;
}

$id = $_GET['id'];

/* =====================
   AMBIL DATA LAMA
   ===================== */
$result = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien='$id'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

/* =====================
   UPDATE DATA
   ===================== */
if (isset($_POST['update'])) {

    $nama    = $_POST['nama'];
    $jk      = $_POST['jenis_kelamin'];
    $tgl     = $_POST['tgl_lahir'];
    $telp    = $_POST['no_telepon'];
    $alamat  = $_POST['alamat'];
    $keluhan = $_POST['keluhan_pasien'];

    $update = mysqli_query($koneksi, "
        UPDATE pasien SET
            nama='$nama',
            jenis_kelamin='$jk',
            tgl_lahir='$tgl',
            no_telepon='$telp',
            alamat='$alamat',
            keluhan_pasien='$keluhan'
        WHERE id_pasien='$id'
    ");

    if ($update) {
        header("Location: data.php");
        exit;
    } else {
        echo "Gagal update data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pasien</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="page-form page-bg">

<nav class="navbar">
    <div class="navbar-brand">Sistem Pasien</div>
    <div class="burger-menu" id="burger">&#9776;</div>
    <ul class="navbar-menu" id="menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="data.php">Data Pasien</a></li>
        <li><a href="tambah.php">Tambah Pasien</a></li>
    </ul>
</nav>

<h2 class="page-title">Edit Data Pasien</h2>

<div class="form-box">
    <form method="post">

        <input type="text" name="nama"
               value="<?= $data['nama']; ?>"
               placeholder="Nama Pasien" required>

        <select name="jenis_kelamin" required>
            <option value="Laki-laki" <?= ($data['jenis_kelamin']=="Laki-laki") ? "selected" : ""; ?>>
                Laki-laki
            </option>
            <option value="Perempuan" <?= ($data['jenis_kelamin']=="Perempuan") ? "selected" : ""; ?>>
                Perempuan
            </option>
        </select>

        <input type="date" name="tgl_lahir"
               value="<?= $data['tgl_lahir']; ?>" required>

        <input type="text" name="no_telepon"
               value="<?= $data['no_telepon']; ?>"
               placeholder="No Telepon" required>

        <textarea name="alamat" placeholder="Alamat"><?= $data['alamat']; ?></textarea>

        <textarea name="keluhan_pasien" placeholder="Keluhan Pasien"><?= $data['keluhan_pasien']; ?></textarea>

        <button type="submit" name="update">Update</button>

    </form>
</div>

</body>
</html>
