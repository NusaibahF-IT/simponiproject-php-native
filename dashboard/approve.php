<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

$data = mysqli_query($conn,"
SELECT 
    p.*,
    k.nama_kegiatan,
    k.kode
FROM perencanaan p
LEFT JOIN kegiatan k
ON p.kegiatan_id = k.id
ORDER BY p.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Approval Perencanaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    background:#f5f7fb;
    font-family:'Poppins',sans-serif;
    overflow-x:hidden;
}

/* CONTENT */
.content{
    margin-left:250px;
    padding:30px;
    transition:0.3s;
}

/* CARD */
.card-ui{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
    overflow-x:auto;
}

/* TABLE */
.table{
    vertical-align:middle;
    min-width:1100px;
}

.table thead{
    background:#f9fafb;
}

.table th{
    font-weight:600;
    white-space:nowrap;
}

.table td{
    white-space:nowrap;
}

/* BADGE */
.badge-pending{
    background:#facc15;
    color:#000;
}

.badge-approved{
    background:#22c55e;
}

.badge-rejected{
    background:#ef4444;
}

/* BUTTON */
.btn-approve{
    background:#22c55e;
    color:white;
    border:none;
}

.btn-reject{
    background:#ef4444;
    color:white;
    border:none;
}

.btn{
    border-radius:10px;
}

/* MOBILE MENU */
.mobile-menu-btn{
    display:none;
    position:fixed;
    top:20px;
    left:20px;
    width:55px;
    height:55px;
    border:none;
    border-radius:16px;
    background:#f97316;
    color:white;
    font-size:24px;
    z-index:99999;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

/* OVERLAY */
.overlay{
    display:none;
}

/* TABLE RESPONSIVE */
.table-responsive{
    overflow-x:auto;
    width:100%;
}

/* ===== TABLET ===== */

@media(max-width:992px){

    .content{
        margin-left:90px;
    }

}

/* ===== MOBILE ===== */

@media(max-width:768px){

    .mobile-menu-btn{
        display:block;
    }

    .content{
        margin-left:0;
        padding:100px 16px 30px;
    }

    .card-ui{
        padding:15px;
        border-radius:16px;
    }

    h3{
        font-size:28px;
    }

    .table{
        font-size:13px;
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

    <div class="mb-4">

        <h3 style="font-weight:700;">
            Approval Perencanaan
        </h3>

        <small style="color:#9ca3af;">
            Validasi pengajuan perencanaan dari Ketua Tim
        </small>

    </div>

<div class="card-ui table-responsive">
    <table class="table">

            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Bulan</th>
                    <th>Volume</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php while($d=mysqli_fetch_assoc($data)): 

                $total = $d['volume'] * $d['harga'];

            ?>

            <tr>

                <td>
                    <strong><?= $d['kode'] ?></strong><br>
                    <small><?= $d['nama_kegiatan'] ?></small>
                </td>

                <td><?= $d['bulan'] ?></td>

                <td><?= $d['volume'] ?></td>

                <td>
                    Rp <?= number_format($d['harga'],0,',','.') ?>
                </td>

                <td>
                    <strong>
                    Rp <?= number_format($total,0,',','.') ?>
                    </strong>
                </td>

                <td>

                    <?php if($d['status']=='pending'): ?>

                        <span class="badge badge-pending">
                            Pending
                        </span>

                    <?php elseif($d['status']=='approved'): ?>

                        <span class="badge badge-approved">
                            Approved
                        </span>

                    <?php else: ?>

                        <span class="badge badge-rejected">
                            Rejected
                        </span>

                    <?php endif; ?>

                </td>

                <td>
                    <?= date('d M Y H:i', strtotime($d['created_at'])) ?>
                </td>

                <td>

                    <?php if($d['status']=='pending'): ?>

                        <a href="proses_approve_perencanaan.php?id=<?= $d['id'] ?>"
                           class="btn btn-approve btn-sm">

                            Approve

                        </a>

                        <a href="reject.php?id=<?= $d['id'] ?>"
                           class="btn btn-reject btn-sm">

                            Reject

                        </a>

                    <?php else: ?>

                        <span class="text-muted">
                            Selesai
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