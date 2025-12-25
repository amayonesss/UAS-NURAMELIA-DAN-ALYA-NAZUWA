<?php
include '../koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jabatan WHERE id_jabatan='$id'");

header("location:jabatan.php");
