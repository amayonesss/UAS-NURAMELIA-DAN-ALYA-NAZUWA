<?php
include '../koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM gaji WHERE id_gaji='$id'");

header("location:gaji.php");
