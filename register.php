<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Bengkel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f1f3f6, #dfe6e9);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .register-card {
      background: #fff;
      border-radius: 16px;
      padding: 40px 35px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .register-header {
      text-align: center;
      margin-bottom: 20px;
    }

    .register-header h3 {
      color: #198754;
      margin-bottom: 5px;
    }

    .line {
      width: 60px;
      height: 3px;
      background: #198754;
      margin: 0 auto;
      border-radius: 2px;
    }

    .form-control {
      width: 100%;
      border-radius: 10px;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
    }

    .btn-register {
      background: #198754;
      border: none;
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      color: #fff;
      cursor: pointer;
    }

    .btn-register:hover {
      background: #157347;
    }

    .text-center {
      text-align: center;
      margin-top: 15px;
    }

    a {
      color: #198754;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      font-size: 14px;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
<div class="register-card">
  <div class="register-header">
    <h3>Register</h3>
    <div class="line"></div>
  </div>
  <form action="regis_act.php" method="POST">
    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
    <input type="email" name="email" class="form-control" placeholder="Email" required>
    <input type="password" name="password" class="form-control" placeholder="Password" required>
    <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi Password" required>
    
    <button type="submit" class="btn-register">Daftar</button>
  </form>

  <div class="text-center">
    Sudah punya akun? <a href="login.php">Login</a>
  </div>
</div>

</body>
</html>