<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

// simpan
if(isset($_POST['simpan'])){
    simponi_block_guest_write('perencanaan.php');

    $kegiatan_id = $_POST['kegiatan_id'];
    $volume      = $_POST['volume'];
    $harga       = $_POST['harga'];
    $bulan       = $_POST['bulan'];

    mysqli_query($conn,"
    INSERT INTO perencanaan(
        kegiatan_id,
        volume,
        harga,
        bulan,
        status,
        created_at
    ) VALUES (
        '$kegiatan_id',
        '$volume',
        '$harga',
        '$bulan',
        'pending',
        NOW()
    )
    ");

    header("Location: perencanaan.php");
    exit;
}

// ambil kegiatan detail
$kegiatan = simponi_query($conn,"
SELECT * FROM kegiatan
WHERE level='detail'
ORDER BY nama_kegiatan ASC
");

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Perencanaan</title>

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
    padding:30px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.form-control,
.form-select{
    height:48px;
    border-radius:12px;
}

.btn-orange{
    background:#f97316;
    color:white;
    border:none;
    padding:12px 24px;
    border-radius:12px;
}

.btn-orange:hover{
    background:#ea580c;
    color:white;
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

<body>
<button class="mobile-menu-btn" onclick="toggleSidebar()">
    ☰
</button>

<div class="overlay" onclick="toggleSidebar()"></div>
<?php include 'sidebar.php'; ?>

<div class="content">

    <?= simponi_guest_banner(); ?>

    <div class="mb-4">

        <h3 style="font-weight:700;">
            Tambah Perencanaan
        </h3>

        <small style="color:#9ca3af;">
            Input rencana kebutuhan kegiatan
        </small>

    </div>

    <div class="card-ui">

        <form method="POST">

            <div class="mb-3">

                <label class="mb-2">
                    Pilih Kegiatan
                </label>

                <select name="kegiatan_id"
                        class="form-select"
                        required>

                    <option value="">
                        -- Pilih Kegiatan --
                    </option>

                    <?php while($k=simponi_fetch_assoc($kegiatan)): ?>

                        <option value="<?= $k['id'] ?>">

                            <?= $k['kode'] ?>
                            -
                            <?= $k['nama_kegiatan'] ?>

                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="mb-2">
                        Volume
                    </label>

                    <input type="number"
                           name="volume"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="mb-2">
                        Harga Satuan
                    </label>

                    <input type="number"
                           name="harga"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="mb-2">
                        Bulan
                    </label>

                    <select name="bulan"
                            class="form-select"
                            required>

                        <option>Januari</option>
                        <option>Februari</option>
                        <option>Maret</option>
                        <option>April</option>
                        <option>Mei</option>
                        <option>Juni</option>
                        <option>Juli</option>
                        <option>Agustus</option>
                        <option>September</option>
                        <option>Oktober</option>
                        <option>November</option>
                        <option>Desember</option>

                    </select>

                </div>

            </div>

            <button name="simpan"
                    class="btn btn-orange">

                Simpan Perencanaan

            </button>

        </form>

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