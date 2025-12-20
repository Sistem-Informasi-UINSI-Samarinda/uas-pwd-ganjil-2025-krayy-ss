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

<h2 style="text-align: center;">Tambah Data Pasien</h2>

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
