<?php
include '../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT p.*, k.nama_kegiatan 
FROM perencanaan p
JOIN kegiatan k ON p.kegiatan_id = k.id
ORDER BY p.id DESC
");
?>

<h4>Data Perencanaan</h4>

<table class="table">
<tr>
  <th>Kegiatan</th>
  <th>Volume</th>
  <th>Total</th>
  <th>Bulan</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)): ?>

<tr>
<td><?= $d['nama_kegiatan'] ?></td>
<td><?= $d['volume']." ".$d['satuan'] ?></td>
<td>Rp <?= number_format($d['total']) ?></td>
<td><?= $d['bulan'] ?></td>
<td><?= $d['status'] ?></td>

<td>
<?php if($d['status']=='draft'): ?>
<a href="approve.php?id=<?= $d['id'] ?>" class="btn btn-success btn-sm">Approve</a>
<a href="reject.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
<?php endif; ?>

<?php if(isset($_GET['msg'])): ?>
  <div class="alert alert-info">
    <?php
      if($_GET['msg']=='approved') echo "Perencanaan disetujui & masuk ke realisasi.";
      elseif($_GET['msg']=='already_applied') echo "Data sudah pernah diaplikasikan.";
      elseif($_GET['msg']=='rejected') echo "Perencanaan ditolak.";
    ?>
  </div>
<?php endif; ?>
</td>

</tr>

<?php endwhile; ?>
</table>