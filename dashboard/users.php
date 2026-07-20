<?php
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

$data = mysqli_query($conn, "
    SELECT * FROM users
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Users Management</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    background:#f5f7fb;
    font-family:'Poppins',sans-serif;
}

.content{
    margin-left:250px;
    padding:30px;
}

.card-custom{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.btn-orange{
    background:#f97316;
    border:none;
    color:white;
}

.btn-orange:hover{
    background:#ea580c;
    color:white;
}

.table th{
    background:#f9fafb;
    border:none;
}

.table td{
    vertical-align:middle;
}

.badge-admin{
    background:#dc2626;
}

.badge-ppk{
    background:#2563eb;
}

.badge-ketua{
    background:#16a34a;
}

@media(max-width:768px){

    .content{
        margin-left:0;
        padding:20px;
        padding-top:90px;
    }
}

</style>
</head>

<body>
<button class="mobile-menu-btn" onclick="toggleSidebar()">
    ☰
</button>
<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h1 class="fw-bold">Users Management</h1>
            <p class="text-muted">
                Kelola akun pengguna sistem
            </p>
        </div>

        <a href="tambah_user.php"
           class="btn btn-orange">
           + Tambah User
        </a>

    </div>

    <div class="card-custom">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($d = mysqli_fetch_assoc($data)) { ?>

                    <tr>

                        <td>
                            <?= $d['nama'] ?? '-' ?>
                        </td>

                        <td>
                            <?= $d['username'] ?>
                        </td>

                        <td>
                            <?= $d['email'] ?>
                        </td>

                        <td>

                        <?php if($d['role'] == 'admin'){ ?>

                            <span class="badge badge-admin">
                                Admin
                            </span>

                        <?php } elseif($d['role'] == 'ppk'){ ?>

                            <span class="badge badge-ppk">
                                PPK
                            </span>

                        <?php } else { ?>

                            <span class="badge badge-ketua">
                                Ketua Tim
                            </span>

                        <?php } ?>

                        </td>

                        <td>

                            <a href="edit_user.php?id=<?= $d['id'] ?>"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <a href="hapus_user.php?id=<?= $d['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus user ini?')">
                               Hapus
                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<script>
    function toggleSidebar(){

    document.querySelector(".sidebar")
        .classList.toggle("active");

    document.querySelector(".overlay")
        .classList.toggle("active");
}
</script>
</body>
</html>