<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// fungsi deteksi level
function getLevel($kode) {
    if (preg_match('/^\d{3}\.\d{2}\.[A-Z]{2}$/', $kode)) return 'program';
    if (preg_match('/^\d{4}$/', $kode)) return 'kegiatan';
    if (preg_match('/^\d{4}\.[A-Z]+$/', $kode)) return 'kro';
    if (preg_match('/^\d{4}\.[A-Z]+\.\d{3}$/', $kode)) return 'ro';
    if (preg_match('/^\d{3}$/', $kode)) return 'komponen';
    if (preg_match('/^\d{6}$/', $kode)) return 'detail';
    return 'unknown';
}

// validasi file
if (!isset($_FILES['file_excel'])) {
    die("File tidak ditemukan");
}

$file = $_FILES['file_excel']['tmp_name'];
$spreadsheet = IOFactory::load($file);
$data = $spreadsheet->getActiveSheet()->toArray();

// simpan last id tiap level
$last = [
    'program' => null,
    'kegiatan' => null,
    'kro' => null,
    'ro' => null,
    'komponen' => null
];

foreach ($data as $index => $row) {

    if ($index == 0) continue;

    $kode = trim($row[0] ?? '');
    $nama = trim($row[1] ?? '');

    // skip baris kosong
    if ($kode == '' && $nama == '') continue;

    // ===== CLEAN DATA =====
    $volume = $row[2] ?? 0;
    $volume = preg_replace('/[^0-9.]/', '', $volume);
    if ($volume == '') $volume = 0;

    $satuan = trim($row[3] ?? '');

    $nominal = $row[5] ?? 0;
    $nominal = preg_replace('/[^0-9]/', '', $nominal);
    if ($nominal == '') $nominal = 0;

    $level = getLevel($kode);

    // ❗ skip kalau tidak dikenali
    if ($level == 'unknown') {
    echo "Kode tidak dikenali: $kode <br>";
    continue;
    }

    // ===== PARENT LOGIC =====
    $parent_id = null;

    if ($level == 'kegiatan') $parent_id = $last['program'];
    elseif ($level == 'kro') $parent_id = $last['kegiatan'];
    elseif ($level == 'ro') $parent_id = $last['kro'];
    elseif ($level == 'komponen') $parent_id = $last['ro'];
    elseif ($level == 'detail') $parent_id = $last['komponen'];

    // ===== QUERY (FIX UTAMA DI SINI) =====
    $query = "
    INSERT INTO kegiatan 
    (kode, nama_kegiatan, level, parent_id, volume_rka, satuan_rka, nominal_rka)
    VALUES
    (
        '$kode',
        '$nama',
        '$level',
        ".($parent_id ? $parent_id : "NULL").",
        '$volume',
        '$satuan',
        '$nominal'
    )
    ";

    $insert = mysqli_query($conn, $query);

    // debug kalau gagal
    if (!$insert) {
        die("Error: " . mysqli_error($conn) . "<br>Query: " . $query);
    }

    $id = mysqli_insert_id($conn);

    // simpan id terakhir
    if ($level != 'detail') {
        $last[$level] = $id;
    }
}

header("Location: kegiatan.php?status=upload_sukses");
exit;