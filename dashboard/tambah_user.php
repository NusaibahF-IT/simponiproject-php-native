<?php
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // cek username
    $cek = mysqli_query($conn, "
        SELECT * FROM users
        WHERE username='$username'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Username sudah digunakan');
            window.location='tambah_user.php';
        </script>
        ";

        exit;
    }

    mysqli_query($conn, "
        INSERT INTO users(
            nama,
            username,
            email,
            password,
            role
        ) VALUES (
            '$nama',
            '$username',
            '$email',
            '$password',
            '$role'
        )
    ");

    echo "
    <script>
        alert('User berhasil ditambahkan');
        window.location='users.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah User</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    padding:30px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.btn-orange{
    background:#f97316;
    border:none;
    color:white;
}

.btn-orange:hover{
    background:#ea580c;
}

.form-control,
.form-select{
    border-radius:12px;
    padding:12px;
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

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="mb-4">

        <h1 class="fw-bold">
            Tambah User
        </h1>

        <p class="text-muted">
            Tambahkan akun baru ke sistem
        </p>

    </div>

    <div class="card-custom">

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nama
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Username
                </label>

                <input type="text"
                       name="username"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <input type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        required>

                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="togglePassword()">

                        <i class="fa fa-eye" id="eyeIcon"></i>

                    </button>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Role
                </label>

                <select name="role"
                        class="form-select"
                        required>

                    <option value="">
                        -- Pilih Role --
                    </option>

                    <option value="admin">
                        Admin
                    </option>

                    <option value="ppk">
                        PPK
                    </option>

                    <option value="ketua_tim">
                        Ketua Tim
                    </option>

                </select>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn btn-orange">

                Simpan User

            </button>

            <a href="users.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </form>

    </div>

</div>
<script>

function togglePassword(){

    const password =
        document.getElementById("password");

    const eye =
        document.getElementById("eyeIcon");

    if(password.type === "password"){

        password.type = "text";

        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");

    }else{

        password.type = "password";

        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}

</script>
</body>
</html>