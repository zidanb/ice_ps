<?php
session_start();
include 'konek.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE email='$email'");
$data = mysqli_fetch_assoc($query);

if($data){
   
    if($password == $data['password']){
        $_SESSION['user'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){
            header("Location: homeA.php");
        } elseif($data['role'] == 'mekanik'){
            header("Location: homeM.php");
        } else {
            header("Location: homeU.php");
        }
        exit;

    } else {
        $_SESSION['error'] = "Password salah!";
    }
} else {
    $_SESSION['error'] = "Email tidak ditemukan!";
}

header("Location: login.php");
exit;
?>