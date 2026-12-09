<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

if(!isset($_GET['id'])){
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$query = simponi_query($conn,"
SELECT 
    p.*,
    k.nama_kegiatan,
    k.kode
FROM perencanaan p
LEFT JOIN kegiatan k
ON p.kegiatan_id = k.id
WHERE p.id = '$id'
");

$detail = simponi_fetch_assoc($query);

if(!$detail){
    die("Data perencanaan tidak ditemukan");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Input Realisasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f7fb;
    font-family:'Poppins',sans-serif;
}

.content{
    margin-left:250px;
    padding:30px;
}

.card-ui{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.form-control{
    border-radius:12px;
    height:50px;
}

textarea.form-control{
    height:auto;
}

.btn-save{
    background:#f97316;
    border:none;
    color:white;
    border-radius:12px;
    padding:12px 24px;
}

.info-box{
    background:#fff7ed;
    border-radius:16px;
    padding:20px;
    margin-bottom:20px;
}

</style>

</head>
<body>


<?php include 'sidebar.php'; ?>

<div class="content">

<?= simponi_guest_banner(); ?>

<h3 class="mb-4" style="font-weight:700;">
    Input Realisasi
</h3>

<div class="card-ui">

    <div class="info-box">

        <h5>
            <?= $detail['kode'] ?>
        </h5>

        <p>
            <?= $detail['nama_kegiatan'] ?>
        </p>

        <small>
            Perencanaan:
            Rp <?= number_format($detail['harga'] * $detail['volume'],0,',','.') ?>
        </small>

    </div>

    <form method="POST" action="update_realisasi.php">

        <input type="hidden"
        name="id"
        value="<?= $detail['kegiatan_id'] ?>">

        <div class="mb-3">
            <label>Volume Realisasi</label>

            <input type="number"
            name="volume_realisasi"
            class="form-control"
            required>
        </div>

        <div class="mb-3">

        <label>Satuan</label>

        <input type="text"
            name="satuan_realisasi"
            class="form-control"
            required>

        </div>

        <div class="mb-3">
            <label>Nominal Realisasi</label>

            <input type="number"
            name="harga_realisasi"
            class="form-control"
            required>
        </div>

        <div class="mb-3">
            <label>Tanggal Realisasi</label>

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   required>
        </div>

        <div class="mb-4">
            <label>Keterangan</label>

            <textarea name="keterangan"
                      class="form-control"
                      rows="4"></textarea>
        </div>

        <button class="btn btn-save"
                name="simpan">

            Simpan Realisasi

        </button>

    </form>

</div>

</div>

</body>
</html>