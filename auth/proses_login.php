<?php
session_start();
include '../config/koneksi.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if($email == '' || $password == ''){

    echo "
    <script>
        alert('Email & Password wajib diisi');
        window.location='../index.php';
    </script>
    ";

    exit;
}

// ambil user
$stmt = $conn->prepare("
SELECT * FROM users 
WHERE email = ?
");

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user){

    // 🔥 PASSWORD VERIFY
    if(password_verify($password, $user['password'])){

        $_SESSION['login'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../dashboard/index.php");
        exit;

    } else {

        echo "
        <script>
            alert('Password salah');
            window.location='../index.php';
        </script>
        ";

    }

} else {

    echo "
    <script>
        alert('Email tidak ditemukan');
        window.location='../index.php';
    </script>
    ";

}
?>