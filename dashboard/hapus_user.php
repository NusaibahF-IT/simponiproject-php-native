<?php
session_start();
include '../config/koneksi.php';

// proteksi admin
if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// ambil user
$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id'
"));

// cek user ada
if(!$user){

    echo "
    <script>
        alert('User tidak ditemukan');
        window.location='users.php';
    </script>
    ";

    exit;
}

// cegah hapus akun sendiri
if($user['id'] == $_SESSION['id']){

    echo "
    <script>
        alert('Tidak bisa menghapus akun sendiri');
        window.location='users.php';
    </script>
    ";

    exit;
}

// hapus user
mysqli_query($conn,"
DELETE FROM users
WHERE id='$id'
");

echo "
<script>
    alert('User berhasil dihapus');
    window.location='users.php';
</script>
";
?>