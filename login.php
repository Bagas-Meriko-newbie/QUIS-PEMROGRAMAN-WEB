<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,
    "SELECT * FROM users 
     WHERE username='$username' AND password='$password'");

$data = mysqli_num_rows($query);

if ($data > 0) {
    $_SESSION['username'] = $username;
    header("location:dashboard.php");
} else {
    echo "<script>
            alert('Login gagal!');
            window.location='index.php';
          </script>";
}
?>
