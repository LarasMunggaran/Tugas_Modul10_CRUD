<?php
session_start();
include "config.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$q = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($q)==1){
    $_SESSION['user']=$username;
    header("Location: matakuliah.php");
} else {
    echo "Login gagal";
}
?>