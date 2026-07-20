<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

// filter
$search = $_GET['search'] ?? '';
$bulan = $_GET['bulan'] ?? '';

$where = "";

if($search != ''){
    $where = "WHERE nama_kegiatan LIKE '%$search%'";
}

// ambil kegiatan detail
$where = "WHERE k.level='detail'";

if($search != ''){
    $where .= " AND k.nama_kegiatan LIKE '%$search%'";
}

if($bulan != ''){
    $where .= " AND t.bulan='$bulan'";
}

$data = mysqli_query($conn,"
SELECT 
    k.*,

    COALESCE(
        SUM(r.nominal_realisasi),
        0
    ) as total_realisasi

FROM kegiatan k

LEFT JOIN realisasi r
ON k.id = r.kegiatan_id

WHERE k.level='detail'

GROUP BY k.id

ORDER BY k.id ASC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Realisasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    background:#f5f7fb;
    font-family:'Poppins',sans-serif;
}

.content{
    margin-left:250px;
    padding:30px;
    transition:0.3s;
}

.card-ui{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
    overflow-x:auto;
}

.table{
    vertical-align:middle;
    min-width:1100px;
}

.table thead{
    background:#f9fafb;
}

.table-responsive{
    overflow-x:auto;
}

.progress-custom{
    width:100%;
    height:10px;
    background:#e5e7eb;
    border-radius:20px;
    overflow:hidden;
}

.progress-custom div{
    height:10px;
}

.status-danger{
    background:#ef4444;
}

.status-warning{
    background:#facc15;
}

.status-success{
    background:#22c55e;
}

.badge{
    border-radius:10px;
    padding:6px 10px;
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
<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h3 style="font-weight:700;">
                Realisasi Anggaran
            </h3>

            <small style="color:#9ca3af;">
                Monitoring realisasi kegiatan
            </small>

        </div>

        <form method="GET" class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari kegiatan..."
                   value="<?= $search ?>">

            <select name="bulan" class="form-select">

            <option value="">
                Semua Bulan
            </option>

            <?php
            $bulanList = [
                'Januari','Februari','Maret','April',
                'Mei','Juni','Juli','Agustus',
                'September','Oktober','November','Desember'
            ];

            foreach($bulanList as $b):
            ?>

            <option value="<?= $b ?>"
                <?= $bulan == $b ? 'selected' : '' ?>>

                <?= $b ?>

            </option>

            <?php endforeach; ?>

        </select>

        <button class="btn btn-primary">
            Filter
        </button>

        </form>

    </div>

  <div class="card-ui table-responsive">

    <table class="table">

            <thead>

                <tr>
                    <th>Kode</th>
                    <th>Kegiatan</th>
                    <th>Pagu</th>
                    <th>Realisasi</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php while($d=mysqli_fetch_assoc($data)): 

                $pagu = $d['revisi_dipa'] ?? 0;
                $real = $d['realisasi_bulan'] ?? 0;
                $real = $d['total_realisasi'];

                $progress = 0;

                if($pagu > 0){

                    $progress = ($real / $pagu) * 100;
                }

                $progress = min($progress,100);

                if($progress < 60){
                    $warna = 'status-danger';
                    $status = 'Bahaya';
                }elseif($progress < 90){
                    $warna = 'status-warning';
                    $status = 'Waspada';
                }else{
                    $warna = 'status-success';
                    $status = 'Aman';
                }

            ?>

            <tr>

                <td>
                    <strong><?= $d['kode'] ?></strong>
                </td>

                <td>
                    <?= $d['nama_kegiatan'] ?>
                </td>

                <td>
                    Rp <?= number_format($pagu,0,',','.') ?>
                </td>

                <td>
                    <strong>
                    Rp <?= number_format($real,0,',','.') ?>
                    </strong>
                </td>

                <td width="220">

                    <div class="progress-custom">

                        <div class="<?= $warna ?>"
                             style="width:<?= $progress ?>%">
                        </div>

                    </div>

                    <small>
                        <?= round($progress) ?>%
                    </small>

                </td>

                <td>

                    <?php if($status == 'Bahaya'): ?>

                        <span class="badge bg-danger">
                            Bahaya
                        </span>

                    <?php elseif($status == 'Waspada'): ?>

                        <span class="badge bg-warning text-dark">
                            Waspada
                        </span>

                    <?php else: ?>

                        <span class="badge bg-success">
                            Aman
                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <a href="realisasi_detail.php?id=<?= $d['id'] ?>"
                       class="btn btn-warning btn-sm">

                        Detail

                    </a>

                        <?php

                        $cekPerencanaan = mysqli_fetch_assoc(mysqli_query($conn,"
                        SELECT *
                        FROM perencanaan
                        WHERE kegiatan_id='".$d['id']."'
                        AND status='approved'
                        LIMIT 1
                        "));

                        ?>

                        <?php if($cekPerencanaan): ?>

                        <a href="realisasi_tambah.php?id=<?= $cekPerencanaan['id'] ?>"
                        class="btn btn-success btn-sm">

                        Input Realisasi

                        </a>

                        <?php else: ?>

                        <span class="badge bg-secondary">
                        Belum Ada Perencanaan
                        </span>

                        <?php endif; ?>

                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>
    </div>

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