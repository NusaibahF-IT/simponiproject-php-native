<?php
$host = "sql202.infinityfree.com";
$user = "if0_42379498";
$pass = "TJCCJrdTnESvqj";
$db   = "if0_42379498_simponi_bps";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>