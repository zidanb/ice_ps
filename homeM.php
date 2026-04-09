<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "mekanik"){
  header("Location: ../login.php");
  exit;
}

/* sementara (dummy data, nanti bisa dari database) */
$total_service = 12;
$pending = 5;
$proses = 4;
$selesai = 3;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Mekanik</title>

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

/* warna beda */
.total { border-left: 5px solid #0d6efd; }
.pending { border-left: 5px solid #ffc107; }
.proses { border-left: 5px solid #0dcaf0; }
.selesai { border-left: 5px solid #198754; }

</style>
</head>

<body>

<div class="navbar">
  <div class="nav-left">
    <a href="#">Service Masuk</a>
    <a href="#">Stok Sparepart</a>
    <a href="#">Update Status</a>
  </div>

  <div class="nav-right">
    <span>Halo, <?= $_SESSION['user']; ?></span>
    <a href="logout.php" style="color:white;">Logout</a>
  </div>
</div>

<div class="container">
  <h2>Dashboard Mekanik</h2>
  <p>Selamat datang di sistem bengkel</p>

  <div class="cards">
    <div class="card total">
      <h3>Total Service</h3>
      <p><?= $total_service; ?></p>
    </div>

    <div class="card pending">
      <h3>Pending</h3>
      <p><?= $pending; ?></p>
    </div>

    <div class="card proses">
      <h3>Diproses</h3>
      <p><?= $proses; ?></p>
    </div>

    <div class="card selesai">
      <h3>Selesai</h3>
      <p><?= $selesai; ?></p>
    </div>
  </div>

</div>

</body>
</html>