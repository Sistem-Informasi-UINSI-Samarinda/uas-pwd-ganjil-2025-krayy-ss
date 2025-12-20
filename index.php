<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Layanan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="home">
<nav class="navbar">
    <div class="navbar-brand">Sistem Pasien</div>
    <div class="burger-menu" id="burger">&#9776;</div>
    <ul class="navbar-menu" id = "menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="data.php">Data Pasien</a></li>
        <li><a href="tambah.php">Tambah Pasien</a></li>
    </ul>
</nav>

<div class="hero">
    <div class="hero-text">
        <h1>Layanan Kesehatan</h1>
        <p>
            Sistem Informasi Pelayanan Pasien untuk membantu proses
            pencatatan dan pengelolaan data secara terstruktur dan aman
        </p>
    </div>
</div>

<div class="info-container">

    <div class="info-box">
        <h3>Profil Layanan</h3>
        <p>
            Sistem Informasi Pasien ini dirancang untuk membantu fasilitas
            pelayanan kesehatan dalam mencatat, menyimpan, dan mengelola
            data pasien secara digital. Dengan sistem ini, proses pelayanan
            menjadi lebih cepat, rapi, dan mengurangi kesalahan pencatatan
            manual.
        </p>
        <p>
            Data pasien disimpan dalam basis data terpusat sehingga mudah
            diakses oleh petugas yang berwenang dan dapat digunakan sebagai
            dasar pengambilan keputusan pelayanan.
        </p>
    </div>

    <div class="info-box">
        <h3>Jenis Layanan</h3>
        <ul>
            <li>Pemeriksaan kesehatan umum</li>
            <li>Konsultasi keluhan pasien</li>
            <li>Pencatatan identitas dan riwayat pasien</li>
            <li>Pelayanan administrasi pasien</li>
        </ul>
    </div>

    <div class="info-box">
        <h3>Alur Pelayanan Pasien</h3>
        <ol>
            <li>Pasien datang ke lokasi pelayanan</li>
            <li>Petugas mencatat data pasien melalui sistem</li>
            <li>Pasien mendapatkan pelayanan kesehatan</li>
            <li>Data pasien tersimpan dalam database</li>
        </ol>
    </div>

    <div class="info-box">
        <h3>Jam Operasional & Kontak</h3>
        <p>
            <strong>Jam Operasional:</strong><br>
            Senin – Jumat (08.00 – 16.00 WITA)
        </p>
        <p>
            <strong>Kontak:</strong><br>
            Telepon: 08xxxxxxxxxx<br>
            Email: layanan@klinik.com
        </p>
    </div>

</div>

<script>
document.getElementById("burger").onclick = function(){
    document.getElementById("menu").classList.toggle("active");
};
</script>

</body>
</html>
