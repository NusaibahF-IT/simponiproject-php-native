<?php

include '../config/koneksi.php';

simponi_block_guest_write('realisasi.php');

$kegiatan_id = $_POST['id'];

$volume = $_POST['volume_realisasi'];
$satuan = $_POST['satuan_realisasi'];
$harga = $_POST['harga_realisasi'];

$nominal = $volume * $harga;

$bulan = date('F');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/*
|--------------------------------------------------------------------------
| INSERT HISTORI REALISASI
|--------------------------------------------------------------------------
*/

mysqli_query($conn,"
INSERT INTO realisasi_detail
(
    kegiatan_id,
    volume,
    satuan,
    harga,
    nominal,
    bulan,
    created_at
)

VALUES
(
    '$kegiatan_id',
    '$volume',
    '$satuan',
    '$harga',
    '$nominal',
    '$bulan',
    NOW()
)
");

/*
|--------------------------------------------------------------------------
| UPDATE TOTAL REALISASI KEGIATAN
|--------------------------------------------------------------------------
*/

mysqli_query($conn,"
UPDATE kegiatan
SET

    volume_realisasi = (
        SELECT COALESCE(SUM(volume),0)
        FROM realisasi_detail
        WHERE kegiatan_id='$kegiatan_id'
    ),

    nominal_realisasi = (
        SELECT COALESCE(SUM(nominal),0)
        FROM realisasi_detail
        WHERE kegiatan_id='$kegiatan_id'
    )

WHERE id='$kegiatan_id'
");

/*
|--------------------------------------------------------------------------
| AUTO SUM KE PARENT
|--------------------------------------------------------------------------
*/

function updateParent($conn, $id){

    $data = mysqli_query($conn,"
    SELECT parent_id
    FROM kegiatan
    WHERE id='$id'
    ");

    $row = mysqli_fetch_assoc($data);

    $parent_id = $row['parent_id'];

    if(!$parent_id) return;

    $sum = mysqli_query($conn,"
    SELECT SUM(nominal_realisasi) as total
    FROM kegiatan
    WHERE parent_id='$parent_id'
    ");

    $total = mysqli_fetch_assoc($sum)['total'] ?? 0;

    mysqli_query($conn,"
    UPDATE kegiatan
    SET nominal_realisasi='$total'
    WHERE id='$parent_id'
    ");

    updateParent($conn, $parent_id);
}

updateParent($conn, $kegiatan_id);

header("Location: realisasi.php");
exit;
?>