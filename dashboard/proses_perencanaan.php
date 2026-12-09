<?php
include '../config/koneksi.php';

simponi_block_guest_write('perencanaan.php');

$kegiatan_id = $_POST['kegiatan_id'];
$volume = $_POST['volume'];
$satuan = $_POST['satuan'];
$harga = $_POST['harga'];
$bulan = $_POST['bulan'];

$total = $volume * $harga;

mysqli_query($conn, "
INSERT INTO perencanaan 
(kegiatan_id, volume, satuan, harga_satuan, total, bulan)
VALUES
('$kegiatan_id','$volume','$satuan','$harga','$total','$bulan')
");

header("Location: perencanaan.php");