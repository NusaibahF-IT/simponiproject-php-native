<?php
include '../config/koneksi.php';

// ambil semua kegiatan
$search = $_GET['search'] ?? '';
$tahun  = $_GET['tahun'] ?? '';

$where = "WHERE 1=1";

if($search != ''){
  $where .= " AND nama_kegiatan LIKE '%$search%'";
}

if($tahun != ''){
  $where .= " AND tahun = '$tahun'";
}

$data = mysqli_query($conn, "
SELECT * FROM kegiatan
$where
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Realisasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body { background:#f3f4f6; font-family:'Poppins'; }

.content { margin-left:260px; padding:30px; }

.card-custom {
  background:#fff;
  border-radius:16px;
  padding:25px;
  box-shadow:0 4px 10px rgba(0,0,0,0.05);
}

.btn-view {
  background:#f59e0b;
  color:white;
  border-radius:8px;
}
</style>
</head>

<body>
<?php include 'sidebar.php'; ?>
<div class="content">

<h4>Realisasi</h4>

<div class="card-custom">

<form method="GET" class="d-flex gap-2 mb-3">

  <input type="text" name="search" class="form-control" 
         placeholder="Cari kegiatan..."
         value="<?= $_GET['search'] ?? '' ?>">

  <input type="number" name="tahun" class="form-control" 
         placeholder="Tahun"
         value="<?= $_GET['tahun'] ?? '' ?>">

  <button class="btn btn-primary">Filter</button>

  <a href="realisasi.php" class="btn btn-secondary">Reset</a>

</form>

<table class="table">

<thead>
<tr>
  <th>No</th>
  <th>Nama Kegiatan</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>

<tr>
  <td><?= $no++ ?></td>
  <td><?= $d['nama_kegiatan'] ?></td>
  <td>
    <a href="realisasi_detail.php?id=<?= $d['id'] ?>" class="btn btn-view btn-sm">
      View
    </a>
  </td>
</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</body>
</html>