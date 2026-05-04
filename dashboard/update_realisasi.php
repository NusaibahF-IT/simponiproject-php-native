<?php
include '../config/koneksi.php';

$id = $_POST['id'];

$volume = $_POST['volume_realisasi'];
$satuan = $_POST['satuan_realisasi'];
$harga = $_POST['harga_realisasi'];

// 🔥 hitung otomatis
$nominal = $volume * $harga;

// update detail
mysqli_query($conn, "
    UPDATE kegiatan 
    SET 
        volume_realisasi = '$volume',
        satuan_realisasi = '$satuan',
        harga_realisasi = '$harga',
        nominal_realisasi = '$nominal'
    WHERE id = '$id'
");

// 🔁 AUTO SUM KE ATAS (TETAP)
function updateParent($conn, $id) {

    $data = mysqli_query($conn, "SELECT parent_id FROM kegiatan WHERE id='$id'");
    $row = mysqli_fetch_assoc($data);

    $parent_id = $row['parent_id'];

    if (!$parent_id) return;

    $sum = mysqli_query($conn, "
        SELECT SUM(nominal_realisasi) as total 
        FROM kegiatan 
        WHERE parent_id = '$parent_id'
    ");

    $total = mysqli_fetch_assoc($sum)['total'] ?? 0;

    mysqli_query($conn, "
        UPDATE kegiatan 
        SET nominal_realisasi = '$total' 
        WHERE id = '$parent_id'
    ");

    updateParent($conn, $parent_id);
}

updateParent($conn, $id);

header("Location: kegiatan.php");
exit;