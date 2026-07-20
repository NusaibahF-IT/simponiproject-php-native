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
    k.nama_kegiatan
FROM perencanaan p
LEFT JOIN kegiatan k ON p.kegiatan_id = k.id
ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perencanaan</title>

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
    border-radius:18px;
    padding:25px;
    box-shadow:0 4px 20px rgba(0,0,0,0.04);
}

.table th{
    background:#f9fafb;
    border:none;
    font-size:13px;
}

.table td{
    vertical-align:middle;
}

.table-responsive{
    overflow-x:auto;
}

.badge{
    padding:6px 10px;
    border-radius:8px;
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


</style>
</head>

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
                Data Perencanaan
            </h3>

            <small style="color:#9ca3af;">
                Kelola pengajuan perencanaan kegiatan
            </small>
        </div>

        <a href="perencanaan_tambah.php"
           class="btn btn-orange">
           + Tambah Perencanaan
        </a>

    </div>

    
    <div class="card-ui">
      <div class="table-responsive">
        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Volume</th>
                    <th>Total</th>
                    <th>Bulan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php while($d=mysqli_fetch_assoc($data)): 

                $total = ($d['volume'] ?? 0) * ($d['harga'] ?? 0);

            ?>

                <tr>

                    <td>
                        <?= $d['nama_kegiatan'] ?>
                    </td>

                    <td>
                        <?= $d['volume'] ?>
                    </td>

                    <td>
                        Rp <?= number_format($total,0,',','.') ?>
                    </td>

                    <td>
                        <?= $d['bulan'] ?>
                    </td>

                    <td>

                        <?php
                        if($d['status'] == 'pending'){

                            echo "<span class='badge bg-warning text-dark'>Pending</span>";

                        }elseif($d['status'] == 'approved'){

                            echo "<span class='badge bg-success'>Approved</span>";

                        }else{

                            echo "<span class='badge bg-danger'>Rejected</span>";

                        }
                        ?>

                    </td>

                    <td>

                        <?php if($d['status'] == 'pending'){ ?>

                            <a href="proses_perencanaan.php?id=<?= $d['id'] ?>"
                               class="btn btn-sm btn-primary">
                               Edit
                            </a>

                        <?php } else { ?>

                            <span class="text-muted">
                                Locked
                            </span>

                        <?php } ?>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>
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