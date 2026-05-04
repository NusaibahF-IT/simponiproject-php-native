<?php
include '../config/koneksi.php';

$id = $_GET['id']; // dari kegiatan detail
?>

<h4>Input Perencanaan</h4>

<form action="proses_perencanaan.php" method="POST">

<input type="hidden" name="kegiatan_id" value="<?= $id ?>">

<label>Volume</label>
<input type="number" name="volume" class="form-control" required>

<label>Satuan</label>
<input type="text" name="satuan" class="form-control" required>

<label>Harga Satuan</label>
<input type="number" name="harga" class="form-control" required>

<label>Bulan</label>
<select name="bulan" class="form-control">
  <option>Januari</option>
  <option>Februari</option>
  <option>Maret</option>
</select>

<br>
<button class="btn btn-success">Simpan</button>

</form>