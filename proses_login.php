<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, 
    "SELECT * FROM users 
     WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_array($query);
$cek  = mysqli_num_rows($query);

if ($cek > 0) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    header("location:dashboard.php");
} else {
    echo "<script>
        alert('Username atau Password salah!');
        window.location='login.php';
    </script>";
}
