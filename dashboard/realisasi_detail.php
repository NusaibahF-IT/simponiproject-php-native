<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

$id = $_GET['id'] ?? 0;

// ambil kegiatan
$k = simponi_fetch_assoc(simponi_query($conn,"
SELECT * FROM kegiatan
WHERE id='$id'
"));

if(!$k){
    die("Kegiatan tidak ditemukan");
}

// update transaksi
if(isset($_POST['update'])){
    simponi_block_guest_write("realisasi_detail.php?id=$id");

    $id_edit = $_POST['id_edit'];
    $tanggal = $_POST['tanggal'];
    $uraian  = $_POST['uraian'];
    $volume  = $_POST['volume'];
    $harga   = $_POST['harga'];

    mysqli_query($conn,"
    UPDATE transaksi SET
        tanggal='$tanggal',
        uraian='$uraian',
        volume='$volume',
        harga='$harga'
    WHERE id='$id_edit'
    ");

    // update total realisasi
    mysqli_query($conn,"
    UPDATE kegiatan k
    SET nominal_realisasi = (
        SELECT COALESCE(SUM(volume * harga),0)
        FROM transaksi
        WHERE kegiatan_id = k.id
    )
    WHERE k.id='$id'
    ");

    header("Location: realisasi_detail.php?id=$id");
    exit;
}

// ambil transaksi
$data = simponi_query($conn,"
SELECT * FROM transaksi
WHERE kegiatan_id='$id'
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Realisasi</title>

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
}

.table{
    vertical-align:middle;
}

.table thead{
    background:#f9fafb;
}

.table-responsive{
    overflow-x:auto;
}

.btn-edit{
    background:#3b82f6;
    color:white;
    border:none;
}

.btn-delete{
    background:#ef4444;
    color:white;
    border:none;
}

.btn{
    border-radius:10px;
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
            Detail Realisasi
        </h3>

        <small style="color:#9ca3af;">
            <?= $k['kode'] ?> - <?= $k['nama_kegiatan'] ?>
        </small>

    </div>

    <div class="card-ui">
        <div class="table-responsive">
        <table class="table">

            <thead>

                <tr>
                    <th>Tanggal</th>
                    <th>Uraian</th>
                    <th>Volume</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php while($d=simponi_fetch_assoc($data)): 

                $total = $d['volume'] * $d['harga'];

            ?>

            <tr>

                <td>
                    <?= date('d M Y', strtotime($d['tanggal'])) ?>
                </td>

                <td>
                    <?= $d['uraian'] ?>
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

                    <button class="btn btn-edit btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#edit<?= $d['id'] ?>">

                        Edit

                    </button>

                    <a href="hapus_transaksi.php?id=<?= $d['id'] ?>&kegiatan=<?= $id ?>"
                       class="btn btn-delete btn-sm"
                       onclick="return confirm('Hapus transaksi?')">

                        Hapus

                    </a>

                </td>

            </tr>

            <!-- MODAL -->
            <div class="modal fade"
                 id="edit<?= $d['id'] ?>">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">
                            <h5>Edit Transaksi</h5>
                        </div>

                        <form method="POST">

                            <div class="modal-body">

                                <input type="hidden"
                                       name="id_edit"
                                       value="<?= $d['id'] ?>">

                                <div class="mb-3">

                                    <label>Tanggal</label>

                                    <input type="date"
                                           name="tanggal"
                                           class="form-control"
                                           value="<?= $d['tanggal'] ?>">

                                </div>

                                <div class="mb-3">

                                    <label>Uraian</label>

                                    <input type="text"
                                           name="uraian"
                                           class="form-control"
                                           value="<?= $d['uraian'] ?>">

                                </div>

                                <div class="mb-3">

                                    <label>Volume</label>

                                    <input type="number"
                                           name="volume"
                                           class="form-control"
                                           value="<?= $d['volume'] ?>">

                                </div>

                                <div class="mb-3">

                                    <label>Harga</label>

                                    <input type="number"
                                           name="harga"
                                           class="form-control"
                                           value="<?= $d['harga'] ?>">

                                </div>

                            </div>

                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">

                                    Batal

                                </button>

                                <button name="update"
                                        class="btn btn-primary">

                                    Simpan

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>
   </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">

function toggleSidebar(){

    document.querySelector(".sidebar")
        .classList.toggle("active");

    document.querySelector(".overlay")
        .classList.toggle("active");
}

</script>

</body>
</html>