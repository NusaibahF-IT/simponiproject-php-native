<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php';
simponi_block_guest_write('kegiatan.php');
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

$namaFile = $_FILES['file_excel']['name'];

$ext = pathinfo($namaFile, PATHINFO_EXTENSION);

// VALIDASI FORMAT
if(strtolower($ext) != 'xlsx'){

    die("
    <script>
        alert('File wajib format XLSX');
        window.location='kegiatan.php';
    </script>
    ");
}

// LOAD FILE EXCEL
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

    $revisi = $row[2] ?? 0;
    $revisi = preg_replace('/[^0-9]/', '', $revisi);

    $rencana = $row[3] ?? 0;
    $rencana = preg_replace('/[^0-9]/', '', $rencana);

    $selisih = $revisi - $rencana;

    $efisiensi = 0;

    if($revisi > 0){
        $efisiensi = ($selisih / $revisi) * 100;
    }

    $pagu_tersedia = $selisih;

    if($revisi == '') $revisi = 0;
    if($rencana == '') $rencana = 0;

    // skip baris kosong
    if ($kode == '' && $nama == '') continue;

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
    (
        kode,
        nama_kegiatan,
        level,
        parent_id,
        revisi_dipa,
        rencana_revisi,
        selisih,
        efisiensi,
        pagu_tersedia
    )

    VALUES
    (
        '$kode',
        '$nama',
        '$level',
        ".($parent_id ? $parent_id : "NULL").",
        '$revisi',
        '$rencana',
        '$selisih',
        '$efisiensi',
        '$pagu_tersedia'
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