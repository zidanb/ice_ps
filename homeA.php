<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

/* dummy data (nanti ambil dari database) */
$total_user = 10;
$total_mekanik = 4;
$total_service = 20;
$total_selesai = 15;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f6f9;
}

/* NAVBAR */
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

.nav-right span {
    margin-right: 15px;
}

/* CONTENT */
.container {
    padding: 30px;
}

h2 {
    color: #198754;
}

/* CARD */
.cards {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

.card {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.card h3 {
    margin: 0;
    font-size: 18px;
    color: #555;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    margin-top: 10px;
}

/* warna */
.user { border-left: 5px solid #0d6efd; }
.mekanik { border-left: 5px solid #6f42c1; }
.service { border-left: 5px solid #0dcaf0; }
.selesai { border-left: 5px solid #198754; }

</style>
</head>

<body>

<div class="navbar">
  <div class="nav-left">
    <a href="user.php">Kelola User</a>
    <a href="mekanik.php">Data Mekanik</a>
    <a href="#">Laporan</a>
  </div>

  <div class="nav-right">
    <span>Halo, <?= $_SESSION['user']; ?></span>
    <a href="logout.php" style="color:white;">Logout</a>
  </div>
</div>

<div class="container">
  <h2>Dashboard Admin</h2>
  <p>Kelola sistem bengkel di sini.</p>

  <div class="cards">
    <div class="card user">
      <h3>Total User</h3>
      <p><?= $total_user; ?></p>
    </div>

    <div class="card mekanik">
      <h3>Total Mekanik</h3>
      <p><?= $total_mekanik; ?></p>
    </div>

    <div class="card service">
      <h3>Total Service</h3>
      <p><?= $total_service; ?></p>
    </div>

    <div class="card selesai">
      <h3>Service Selesai</h3>
      <p><?= $total_selesai; ?></p>
    </div>
  </div>

</div>

</body>
</html>