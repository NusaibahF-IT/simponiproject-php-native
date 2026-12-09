<?php
require_once __DIR__ . '/../config/koneksi.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo "
    <script>
        alert('Email & Password wajib diisi');
        window.location='../index.php';
    </script>
    ";
    exit;
}

if (!$conn) {
    echo "
    <script>
        alert('Database MySQL belum terhubung. Gunakan tombol Login as Guest (Demo Mode) untuk melihat aplikasi.');
        window.location='../index.php';
    </script>
    ";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    if (password_verify($password, $user['password'])) {
        simponi_set_auth_session($user);
        header("Location: ../dashboard/index.php");
        exit;
    }

    echo "
    <script>
        alert('Password salah');
        window.location='../index.php';
    </script>
    ";
    exit;
}

echo "
<script>
    alert('Email tidak ditemukan');
    window.location='../index.php';
</script>
";
