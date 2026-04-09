<?php
include 'konek.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = "user";

mysqli_query($conn, "INSERT INTO tb_user (nama,email,password,role)
VALUES ('$nama','$email','$password','$role')");

header("Location: login.php"); ?>