<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "user"){
  header("Location: ../login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>

<style>
body {
  font-family: Arial, sans-serif;
  margin: 0;
  background: #f4f6f9;
}

.navbar {
  background: #198754;
  color: white;
  padding: 15px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.nav-left a {
  color: white;
  text-decoration: none;
  margin-right: 20px;
  font-weight: bold;
}

.nav-left a:hover {
  text-decoration: underline;
}

.nav-right {
  display: flex;
  align-items: center;
}

.nav-right span {
  margin-right: 15px;
}

.nav-right a {
  color: white;
  text-decoration: none;
}

.nav-right a:hover {
  text-decoration: underline;
}

/* CONTENT */
.container {
  padding: 30px;
}

h2 {
  color: #198754;
}

/* LAYANAN */
.layanan {
  margin-top: 30px;
}

.layanan h3 {
  color: #198754;
}

.layanan-box {
  display: flex;
  gap: 20px;
  margin-top: 15px;
}

.layanan-item {
  flex: 1;
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  text-align: center;
}

.layanan-item h4 {
  margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="nav-left">
    <a href="#">Booking Service</a>
    <a href="#">Riwayat Service</a>
  </div>

  <div class="nav-right">
    <span>Halo, <?= $_SESSION['user']; ?> </span>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <h2>Dashboard User</h2>
  <p>Selamat datang di bengkel Galatama</p>

  <!-- LAYANAN -->
  <div class="layanan">
    <h3>Layanan Bengkel</h3>

    <div class="layanan-box">
      <div class="layanan-item">
        <h4>Service Rutin</h4>
        <p>Perawatan berkala kendaraan agar tetap optimal.</p>
      </div>

      <div class="layanan-item">
        <h4>Ganti Oli</h4>
        <p>Penggantian oli mesin dengan kualitas terbaik.</p>
      </div>

      <div class="layanan-item">
        <h4>Perbaikan Mesin</h4>
        <p>Perbaikan kerusakan mesin oleh mekanik profesional.</p>
      </div>

      <div class="layanan-item">
        <h4>Cek Kendaraan</h4>
        <p>Pengecekan kondisi kendaraan secara menyeluruh.</p>
      </div>
    </div>
  </div>

</div>

</body>
</html>