<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

// validasi id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID tidak valid");
}

// ambil data
$data = simponi_query($conn, "SELECT * FROM kegiatan WHERE id='$id'");
$d = simponi_fetch_assoc($data);

if (!$d) {
    die("Data tidak ditemukan");
}

// sementara nonaktifkan validasi
/*
if ($d['status_validasi'] == 'valid') {
    echo "<script>alert('Data sudah divalidasi dan terkunci!'); window.location='kegiatan.php';</script>";
    exit;
}
*/
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Kegiatan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f3f4f6;
}
.container-box {
    max-width: 500px;
    margin: auto;
    margin-top: 60px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.content{
    margin-left:250px;
    padding:30px;
    transition:0.3s;
}

@media(max-width:992px){
    .content{
        margin-left:90px;
    }
}

@media(max-width:768px){
    .content{
        margin-left:0;
        padding:20px;
        padding-bottom:100px;
    }
}
</style>
</head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<body>
<button class="mobile-menu-btn" onclick="toggleSidebar()">
    ☰
</button>

<div class="overlay" onclick="toggleSidebar()"></div>

<div class="container-box">

<h4 class="mb-4">Input Realisasi</h4>

<form action="update_realisasi.php" method="POST">

<input type="hidden" name="id" value="<?= $d['id'] ?>">

<div class="mb-3">
  <label>Volume</label>
  <input type="number" step="0.01" name="volume_realisasi" class="form-control" required>
</div>

<div class="mb-3">
  <label>Satuan</label>
  <input type="text" name="satuan_realisasi" class="form-control" required>
</div>

<div class="mb-3">
  <label>Harga Satuan</label>
  <input type="number" name="harga_realisasi" class="form-control" required>
</div>
<button class="btn btn-success w-100">Simpan Realisasi</button>

<a href="kegiatan.php" class="btn btn-secondary w-100 mt-2">Kembali</a>

</form>

</div>

<script>

function toggleSidebar(){

    document.querySelector(".sidebar")
        .classList.toggle("active");

    document.querySelector(".overlay")
        .classList.toggle("active");
}

</script>
</body>
</html>