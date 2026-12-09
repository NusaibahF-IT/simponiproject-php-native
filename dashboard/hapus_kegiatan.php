<?php
include '../config/koneksi.php';

simponi_block_guest_write('kegiatan.php');

$id = $_GET['id'] ?? 0;

// recursive delete
function hapusChild($conn, $parent){

    // ambil child
    $q = mysqli_query($conn, "
        SELECT id FROM kegiatan
        WHERE parent_id='$parent'
    ");

    while($d = mysqli_fetch_assoc($q)){

        // recursive lagi
        hapusChild($conn, $d['id']);

        // hapus transaksi
        mysqli_query($conn, "
            DELETE FROM transaksi
            WHERE kegiatan_id='{$d['id']}'
        ");

        // hapus perencanaan
        mysqli_query($conn, "
            DELETE FROM perencanaan
            WHERE kegiatan_id='{$d['id']}'
        ");

        // hapus kegiatan
        mysqli_query($conn, "
            DELETE FROM kegiatan
            WHERE id='{$d['id']}'
        ");
    }
}

// hapus child semua
hapusChild($conn, $id);

// hapus parent transaksi
mysqli_query($conn, "
    DELETE FROM transaksi
    WHERE kegiatan_id='$id'
");

// hapus parent perencanaan
mysqli_query($conn, "
    DELETE FROM perencanaan
    WHERE kegiatan_id='$id'
");

// hapus parent kegiatan
mysqli_query($conn, "
    DELETE FROM kegiatan
    WHERE id='$id'
");

header("Location: kegiatan.php");
exit;