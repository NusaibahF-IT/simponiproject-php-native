<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;

// UPDATE (HANYA UNTUK DATA LAMA)
if(isset($_POST['update'])){

  $id_edit = $_POST['id_edit'];
  $tgl = $_POST['tanggal'];
  $uraian = $_POST['uraian'];
  $volume = $_POST['volume'];
  $harga = $_POST['harga'];

  mysqli_query($conn, "UPDATE transaksi SET
    tanggal='$tgl',
    uraian='$uraian',
    volume='$volume',
    harga='$harga'
    WHERE id='$id_edit'
  ");

  echo "<script>location='realisasi_detail.php?id=$id'</script>";
}

// ambil nama kegiatan
$k = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kegiatan WHERE id='$id'"));

// 🔥 CEK MODE (BARU / LAMA)
$cek = mysqli_query($conn, "SELECT * FROM realisasi_detail WHERE kegiatan_id='$id'");

if(mysqli_num_rows($cek) > 0){
    $mode = 'baru';
    $data = mysqli_query($conn, "
        SELECT * FROM realisasi_detail 
        WHERE kegiatan_id='$id'
        ORDER BY created_at DESC
    ");
} else {
    $mode = 'lama';
    $data = mysqli_query($conn, "
        SELECT * FROM transaksi 
        WHERE kegiatan_id='$id'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Realisasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f3f4f6; font-family:'Poppins'; }
.content { margin-left:260px; padding:30px; }

.card-custom {
  background:#fff;
  border-radius:16px;
  padding:25px;
  box-shadow:0 4px 10px rgba(0,0,0,0.05);
}

.btn-edit { background:#3b82f6; color:white; }
.btn-delete { background:#ef4444; color:white; }
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

<h4>Realisasi - <?= $k['nama_kegiatan'] ?></h4>

<div class="card-custom">

<table class="table">

<thead>
<tr>
  <th>No</th>
  <th><?= $mode == 'baru' ? 'Bulan' : 'Tanggal' ?></th>
  <th>Uraian</th>
  <th>Jumlah (Rp)</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; while($d=mysqli_fetch_assoc($data)):

if($mode == 'baru'){
    $total = $d['nominal'];
} else {
    $total = ($d['volume'] ?? 0) * ($d['harga'] ?? 0);
}
?>

<?php if($mode == 'lama'): ?>
<!-- MODAL EDIT HANYA UNTUK DATA LAMA -->
<div class="modal fade" id="modalEdit<?= $d['id'] ?>">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5>Edit Transaksi</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST">
      <div class="modal-body">

        <input type="hidden" name="id_edit" value="<?= $d['id'] ?>">

        <input type="date" name="tanggal" value="<?= $d['tanggal'] ?>" class="form-control mb-2">

        <input type="text" name="uraian" value="<?= $d['uraian'] ?>" class="form-control mb-2">

        <input type="number" name="volume" value="<?= $d['volume'] ?>" class="form-control mb-2">

        <input type="number" name="harga" value="<?= $d['harga'] ?>" class="form-control mb-2">

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button name="update" class="btn btn-primary">Simpan</button>
      </div>
      </form>

    </div>
  </div>
</div>
<?php endif; ?>

<tr>
  <td><?= $no++ ?></td>

  <td>
    <?= $mode == 'baru' ? $d['bulan'] : $d['tanggal'] ?>
  </td>

  <td>
    <?= $mode == 'baru' ? 'Realisasi dari Perencanaan' : $d['uraian'] ?>
  </td>

  <td>Rp <?= number_format($total,0,',','.') ?></td>

  <td>
    <?php if($mode == 'lama'): ?>
      <button class="btn btn-edit btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalEdit<?= $d['id'] ?>">
        Edit
      </button>

      <a href="hapus_transaksi.php?id=<?= $d['id'] ?>&kegiatan=<?= $id ?>" 
         class="btn btn-delete btn-sm"
         onclick="return confirm('Yakin?')">
         Hapus
      </a>
    <?php else: ?>
      <span class="text-muted">Auto (PPK)</span>
    <?php endif; ?>
  </td>
</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>