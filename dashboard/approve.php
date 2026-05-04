<?php
include '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) die("ID tidak valid");

// ambil data perencanaan
$p = mysqli_query($conn, "SELECT * FROM perencanaan WHERE id='$id'");
$plan = mysqli_fetch_assoc($p);

if (!$plan) die("Data tidak ditemukan");

// hindari double apply
if ($plan['is_applied'] == 1) {
    header("Location: perencanaan.php?msg=already");
    exit;
}

$kegiatan_id = $plan['kegiatan_id'];
$volume = $plan['volume'];
$satuan = $plan['satuan'];
$harga = $plan['harga_satuan'];
$nominal = $plan['total'];
$bulan = $plan['bulan'];

// 1. set approved
mysqli_query($conn, "
UPDATE perencanaan 
SET status='approved', approved_at=NOW()
WHERE id='$id'
");

// 2. insert ke realisasi_detail (tidak overwrite!)
mysqli_query($conn, "
INSERT INTO realisasi_detail 
(kegiatan_id, volume, satuan, harga, nominal, bulan)
VALUES
('$kegiatan_id','$volume','$satuan','$harga','$nominal','$bulan')
");

// 3. update nominal_realisasi di kegiatan (SUM dari detail)
$sum = mysqli_query($conn, "
SELECT SUM(nominal) as total 
FROM realisasi_detail 
WHERE kegiatan_id='$kegiatan_id'
");

$total = mysqli_fetch_assoc($sum)['total'] ?? 0;

mysqli_query($conn, "
UPDATE kegiatan 
SET nominal_realisasi = '$total' 
WHERE id='$kegiatan_id'
");

// 4. roll-up ke parent
function updateParent($conn, $id) {
    $q = mysqli_query($conn, "SELECT parent_id FROM kegiatan WHERE id='$id'");
    $r = mysqli_fetch_assoc($q);

    $parent = $r['parent_id'];
    if (!$parent) return;

    $sum = mysqli_query($conn, "
        SELECT SUM(nominal_realisasi) as total 
        FROM kegiatan 
        WHERE parent_id='$parent'
    ");

    $total = mysqli_fetch_assoc($sum)['total'] ?? 0;

    mysqli_query($conn, "
        UPDATE kegiatan 
        SET nominal_realisasi='$total'
        WHERE id='$parent'
    ");

    updateParent($conn, $parent);
}

updateParent($conn, $kegiatan_id);

// 5. tandai sudah apply
mysqli_query($conn, "
UPDATE perencanaan 
SET is_applied=1 
WHERE id='$id'
");

header("Location: perencanaan.php?msg=approved");
exit;