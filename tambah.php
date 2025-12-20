<?php
include "config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama    = $_POST['nama'];
    $jk      = $_POST['jenis_kelamin'];
    $tgl     = $_POST['tgl_lahir'];
    $telp    = $_POST['no_telepon'];
    $alamat  = $_POST['alamat'];
    $keluhan = $_POST['keluhan_pasien'];

    $query = mysqli_query($koneksi, "
        INSERT INTO pasien
        (nama, jenis_kelamin, tgl_lahir, no_telepon, alamat, keluhan_pasien)
        VALUES
        ('$nama','$jk','$tgl','$telp','$alamat','$keluhan')
    ");

    if ($query) {
        header("Location: data.php");
        exit;
    } else {
        echo "Gagal menyimpan data!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pasien</title>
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

<h2 class="page-title">Tambah Data Pasien</h2>

<div class="form-box">
    <form method="post">

        <input type="text" name="nama" placeholder="Nama Pasien" required>

        <select name="jenis_kelamin" required>
            <option value="">-- Jenis Kelamin --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <input type="date" name="tgl_lahir" required>

        <input type="text" name="no_telepon" placeholder="No Telepon" required>

        <textarea name="alamat" placeholder="Alamat"></textarea>

        <textarea name="keluhan_pasien" placeholder="Keluhan Pasien"></textarea>

        <button type="submit" name="simpan">Simpan</button>

    </form>
</div>

<script>
    const burger = document.getElementById("burger");
    const menu   = document.getElementById("menu");

    burger.addEventListener("click", () => {
        menu.classList.toggle("active");
    });
</script>

</body>
</html>
