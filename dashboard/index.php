<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

// TOTAL APPROVED
$approved = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT COUNT(*) as total
    FROM perencanaan
    WHERE status='approved'
")
);

// TOTAL PENDING
$pending = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT COUNT(*) as total
    FROM perencanaan
    WHERE status='pending'
")
);

// TOTAL REJECTED
$rejected = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT COUNT(*) as total
    FROM perencanaan
    WHERE status='rejected'
")
);

/* =========================
   TOTAL DATA
========================= */

// TOTAL KEGIATAN
$total_kegiatan = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT COUNT(*) as total
    FROM kegiatan
")
);

// TOTAL PERENCANAAN
$total_perencanaan = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT COUNT(*) as total
    FROM perencanaan
")
);

// TOTAL REALISASI
$total_realisasi = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT SUM(nominal_realisasi) as total
    FROM kegiatan
    WHERE level='detail'
")
);

// TOTAL PAGU
$total_pagu = simponi_fetch_assoc(
    simponi_query($conn,"
    SELECT SUM(pagu_tersedia) as total
    FROM kegiatan
    WHERE level='detail'
")
);

// PERSENTASE SERAPAN
$realisasi = $total_realisasi['total'] ?? 0;
$pagu = $total_pagu['total'] ?? 0;

$serapan = 0;

if($pagu > 0){
    $serapan = ($realisasi / $pagu) * 100;
}


/* =========================
   CHART DATA
========================= */

$labels = [];
$chartData = [];

$chart = simponi_query($conn, "
SELECT 
    nama_kegiatan,
    pagu_tersedia
FROM kegiatan
WHERE level='detail'
LIMIT 8
");

while($c = simponi_fetch_assoc($chart)){

    $labels[] = $c['nama_kegiatan'];
    $chartData[] = $c['pagu_tersedia'];
}

/* =========================
   PERENCANAAN TERBARU
========================= */

$perencanaan = simponi_query($conn, "
SELECT 
    p.*,
    k.nama_kegiatan
FROM perencanaan p
LEFT JOIN kegiatan k ON p.kegiatan_id = k.id
ORDER BY p.id DESC
LIMIT 5
");

$efisiensiData = simponi_query($conn,"
SELECT 
    nama_kegiatan,
    revisi_dipa,
    rencana_revisi,
    efisiensi
FROM kegiatan
WHERE level='detail'
ORDER BY efisiensi DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f6fa;
    font-family:'Poppins', sans-serif;
}

/* ======================
   SIDEBAR SPACE
====================== */

.content{
    margin-left:250px;
    padding:30px;
    transition:0.3s;
}

/* ======================
   TOPBAR
====================== */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.search-box{
    width:320px;
    position:relative;
}

.search-box input{
    border:none;
    background:#fff;
    border-radius:12px;
    padding:12px 16px 12px 40px;
    box-shadow:0 4px 10px rgba(0,0,0,0.04);
}

.search-box i{
    position:absolute;
    left:15px;
    top:14px;
    color:#9ca3af;
}

/* ======================
   CARD
====================== */

.dashboard-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 4px 16px rgba(0,0,0,0.04);
    transition:0.2s;
}

.dashboard-card:hover{
    transform:translateY(-3px);
}

.card-icon{
    width:42px;
    height:42px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:18px;
}

.orange{ background:#f97316; }
.blue{ background:#3b82f6; }
.green{ background:#22c55e; }
.red{ background:#ef4444; }

/* ======================
   TITLE
====================== */

.page-title{
    font-size:28px;
    font-weight:700;
    color:#111827;
}

/* ======================
   CHART CARD
====================== */

.chart-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 4px 16px rgba(0,0,0,0.04);
    margin-bottom:30px;
}

.card-ui{
    margin-top:10px;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-top:30px;
}

.card-stat{
    background:white;
    border-radius:24px;
    padding:24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.card-stat small{
    color:#9ca3af;
    font-size:14px;
}

.card-stat h2{
    margin-top:10px;
    font-weight:700;
    font-size:25px;
}

.icon{
    width:70px;
    height:70px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:28px;
}

.orange{
    background:#f97316;
}

.blue{
    background:#3b82f6;
}

.green{
    background:#22c55e;
}

.red{
    background:#ef4444;
}

canvas{
    max-height:350px;
}

/* ======================
   TABLE
====================== */

.table-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 4px 16px rgba(0,0,0,0.04);
}

.table thead th{
    background:#f9fafb;
    border:none;
    font-size:13px;
}

.table tbody td{
    border:none;
    vertical-align:middle;
}

/* ======================
   STATUS
====================== */

.badge{
    border-radius:8px;
    padding:6px 10px;
    font-size:11px;
}

/* ======================
   USER INFO
====================== */

.user-box{
    display:flex;
    align-items:center;
    gap:10px;
}

.user-box img{
    width:38px;
    height:38px;
    border-radius:50%;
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

/* ======================
   MOBILE SIDEBAR
====================== */

/* MOBILE */
@media(max-width:768px){

    .mobile-menu-btn{
        display:block;
    }

    .sidebar{
        position:fixed;
        top:0;
        left:-280px;
        width:260px;
        height:100%;
        background:white;
        transition:0.3s;
        z-index:99999;
    }

    .sidebar.active{
        left:0;
    }

    .content{
        margin-left:0;
        padding:100px 16px 30px;
    }

    .topbar{
        flex-direction:column;
        align-items:flex-start;
        gap:16px;
    }

    .search-box{
        width:100%;
    }

    .user-box{
        width:100%;
        justify-content:space-between;
    }

    .page-title{
        font-size:32px;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

}

</style>
</head>

<body>
<button class="mobile-menu-btn" onclick="toggleSidebar()">
    ☰
</button>

<div class="overlay" onclick="toggleSidebar()"></div>
<?php include 'sidebar.php'; ?>

<div class="content">

    <?= simponi_guest_banner(); ?>

    <?php if (($_GET['denied'] ?? '') === 'users'): ?>
    <div class="alert alert-danger mb-4" style="border-radius:14px;">
        <strong>Akses Ditolak:</strong> Menu <strong>Users Management</strong> tidak tersedia untuk akun Guest / non-Admin.
    </div>
    <?php endif; ?>

    <!-- TOPBAR -->
    <div class="topbar">

        <div>
            <div class="page-title">Dashboard</div>
            <small class="text-muted">
                Sistem Monitoring Perencanaan & Realisasi
            </small>
        </div>

        <div class="search-box">
            <i class="fa fa-search"></i>
            <input type="text" class="form-control" placeholder="Mencari Sebuah Data...">
        </div>

        <div class="user-box">
            <div>
                <small class="text-muted">
                    <?= $_SESSION['role'] ?>
                </small><br>

                <strong>
                    <?= $_SESSION['nama'] ?>
                </strong>
            </div>

            <img src="https://i.pravatar.cc/100">
        </div>

    </div>

    <!-- CARD -->
     <div class="stats-grid">

    <!-- TOTAL KEGIATAN -->
    <div class="card-stat">
        <div>
            <small>Total Kegiatan</small>
            <h2><?= $total_kegiatan['total'] ?></h2>
        </div>

        <div class="icon orange">
            <i class="fa fa-layer-group"></i>
        </div>
    </div>

    <!-- PERENCANAAN -->
    <div class="card-stat">
        <div>
            <small>Perencanaan</small>
            <h2><?= $total_perencanaan['total'] ?></h2>
        </div>

        <div class="icon blue">
            <i class="fa fa-calendar"></i>
        </div>
    </div>

    <!-- REALISASI -->
    <div class="card-stat">
        <div>
            <small>Total Realisasi</small>

            <h2>
                Rp <?= number_format($realisasi,0,',','.') ?>
            </h2>
        </div>

        <div class="icon green">
            <i class="fa fa-chart-line"></i>
        </div>
    </div>

    <!-- SERAPAN -->
    <div class="card-stat">
        <div>
            <small>Serapan</small>
            <h2><?= round($serapan) ?>%</h2>
        </div>

        <div class="icon red">
            <i class="fa fa-percent"></i>
        </div>
    </div>

</div>

    <!-- CHART -->
     <div class="chart-card mt-4">

    <div class="d-flex justify-content-between mb-4">
        <h4>Serapan Realisasi</h4>
        <small>Monitoring</small>
    </div>

    <canvas id="myChart"></canvas>

    </div>

    <!-- TABLE -->
<div class="row mt-4">

    <!-- PIE CHART -->
    <div class="col-lg-5 mb-4">

        <div class="chart-card">

            <div class="d-flex justify-content-between mb-4">

                <h4>Status Approval</h4>

                <small>Realtime</small>

            </div>

            <canvas id="pieChart"></canvas>

        </div>

    </div>

    <!-- TABLE -->
    <div class="col-lg-7">

        <div class="chart-card mt-4">

            <div class="d-flex justify-content-between mb-4">

                <h5>Perencanaan Terbaru</h5>

                <small>Last Update</small>

            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Kegiatan</th>
                            <th>Volume</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $latest = simponi_query($conn,"
                    SELECT p.*, k.nama_kegiatan
                    FROM perencanaan p
                    LEFT JOIN kegiatan k
                    ON p.kegiatan_id = k.id
                    ORDER BY p.id DESC
                    LIMIT 5
                    ");

                    while($l=simponi_fetch_assoc($latest)):

                    $total = $l['volume'] * $l['harga'];

                    ?>

                    <tr>

                        <td><?= $l['bulan'] ?></td>

                        <td><?= $l['nama_kegiatan'] ?></td>

                        <td><?= $l['volume'] ?></td>

                        <td>
                            Rp <?= number_format($total,0,',','.') ?>
                        </td>

                        <td>

                            <?php if($l['status']=='approved'): ?>

                                <span class="badge bg-success">
                                    Approved
                                </span>

                            <?php elseif($l['status']=='pending'): ?>

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Rejected
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="chart-card mt-4">

            <div class="d-flex justify-content-between mb-4">

                <h4>Monitoring Efisiensi</h4>

                <small>Realtime Analysis</small>

            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>

                        <tr>

                            <th>Kegiatan</th>
                            <th>Revisi</th>
                            <th>Rencana</th>
                            <th>Efisiensi</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php while($e=simponi_fetch_assoc($efisiensiData)): ?>

                    <?php

                    $status = 'Efisien';
                    $badge = 'success';

                    if($e['efisiensi'] < 5){

                        $status = 'Over Budget';
                        $badge = 'danger';

                    }elseif($e['efisiensi'] < 20){

                        $status = 'Waspada';
                        $badge = 'warning';
                    }

                    ?>

                    <tr>

                        <td>
                            <?= $e['nama_kegiatan'] ?>
                        </td>

                        <td>
                            Rp <?= number_format($e['revisi_dipa'],0,',','.') ?>
                        </td>

                        <td>
                            Rp <?= number_format($e['rencana_revisi'],0,',','.') ?>
                        </td>

                        <td>

                            <strong>
                                <?= round($e['efisiensi'],2) ?>%
                            </strong>

                        </td>

                        <td>

                            <span class="badge bg-<?= $badge ?>">

                                <?= $status ?>

                            </span>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: ['Pagu', 'Realisasi'],

        datasets: [{
            label: 'Anggaran',

            data: [
                <?= $pagu ?>,
                <?= $realisasi ?>
            ],

            borderWidth:1
        }]
    }

});

const pie = document.getElementById('pieChart');

new Chart(pie, {

    type:'doughnut',

    data:{

        labels:[
            'Approved',
            'Pending',
            'Rejected'
        ],

        datasets:[{

            data:[
                <?= $approved['total'] ?>,
                <?= $pending['total'] ?>,
                <?= $rejected['total'] ?>
            ],

            backgroundColor:[
                '#22c55e',
                '#facc15',
                '#ef4444'
            ],

            borderWidth:0

        }]
    },

    options:{
        responsive:true,
        plugins:{
            legend:{
                position:'bottom'
            }
        }
    }

});

function toggleSidebar(){

    document.querySelector(".sidebar")
        .classList.toggle("active");

    document.querySelector(".overlay")
        .classList.toggle("active");

}

</script>
</body>
</html>