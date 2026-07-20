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

<title>Laporan</title>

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
}

.card-ui{
    background:white;
    border-radius:24px;
    padding:24px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.table{
    vertical-align:middle;
}

.table th{
    font-weight:600;
}

.btn-orange{
    background:#f97316;
    color:white;
    border:none;
}

.btn-orange:hover{
    background:#ea580c;
    color:white;
}

@media(max-width:768px){

    .content{
        margin-left:0;
        padding:100px 16px 30px;
    }

}

</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 style="font-weight:700;">
                Laporan Monitoring
            </h2>

            <small style="color:#9ca3af;">
                Monitoring data perencanaan & realisasi
            </small>

        </div>

        <div class="d-flex gap-2">

            <!-- EXPORT PDF -->
            <a href="export_pdf.php"
               class="btn btn-danger">

                <i class="fa fa-file-pdf"></i>
                Export PDF

            </a>

        </div>

    </div>

    <!-- TABLE -->

    <div class="card-ui">

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>Kode</th>
                        <th>Kegiatan</th>
                        <th>Bulan</th>
                        <th>Volume</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($d=mysqli_fetch_assoc($data)):

                    $total = $d['volume'] * $d['harga'];

                ?>

                    <tr>

                        <td>
                            <?= $d['kode'] ?>
                        </td>

                        <td>
                            <?= $d['nama_kegiatan'] ?>
                        </td>

                        <td>
                            <?= $d['bulan'] ?>
                        </td>

                        <td>
                            <?= $d['volume'] ?>
                        </td>

                        <td>
                            Rp <?= number_format($d['harga'],0,',','.') ?>
                        </td>

                        <td>
                            <strong>
                            Rp <?= number_format($total,0,',','.') ?>
                            </strong>
                        </td>

                        <td>

                            <?php if($d['status']=='approved'): ?>

                                <span class="badge bg-success">
                                    Approved
                                </span>

                            <?php elseif($d['status']=='pending'): ?>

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

</div>

</body>
</html>