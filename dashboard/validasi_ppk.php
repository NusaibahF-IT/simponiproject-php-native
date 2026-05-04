<?php
include '../config/koneksi.php';

// ubah semua data jadi valid
mysqli_query($conn, "UPDATE kegiatan SET status_validasi='valid'");

// redirect
header("Location: kegiatan.php?status=validated");
exit;