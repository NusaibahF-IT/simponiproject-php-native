<?php
include '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) die("ID tidak valid");

mysqli_query($conn, "
    UPDATE perencanaan 
    SET status='rejected' 
    WHERE id='$id'
");

header("Location: perencanaan.php?msg=rejected");
exit;