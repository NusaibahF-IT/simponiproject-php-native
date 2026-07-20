<?php

session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? 0;

if(!$id){
    die("ID tidak ditemukan");
}

// cek data
$cek = mysqli_query($conn,"
SELECT * FROM perencanaan
WHERE id='$id'
");

if(mysqli_num_rows($cek) == 0){
    die("Data tidak ditemukan");
}

// approve
mysqli_query($conn,"
UPDATE perencanaan
SET 
    status='approved',
    approved_at=NOW()
WHERE id='$id'
");

// redirect
header("Location: approve.php?status=approved");
exit;
?>