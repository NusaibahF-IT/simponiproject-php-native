<?php
include '../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT r.*, k.nama_kegiatan 
FROM realisasi_detail r
JOIN kegiatan k ON r.kegiatan_id = k.id
ORDER BY r.created_at DESC
");
?>

<h4>Data Realisasi</h4>

<table class="table">
<tr>
  <th>Kegiatan</th>
  <th>Bulan</th>
  <th>Volume</th>
  <th>Total</th>
  <th>Tanggal</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $d['nama_kegiatan'] ?></td>
<td><?= $d['bulan'] ?></td>
<td><?= $d['volume']." ".$d['satuan'] ?></td>
<td>Rp <?= number_format($d['nominal']) ?></td>
<td><?= $d['created_at'] ?></td>
</tr>
<?php endwhile; ?>

</table>