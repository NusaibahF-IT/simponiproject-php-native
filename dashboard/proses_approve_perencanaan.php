<?php
include '../config/koneksi.php';

simponi_block_guest_write('approve.php');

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