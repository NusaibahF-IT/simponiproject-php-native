<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - SIMPONI BPS</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      margin: 0;
    }

    .left-section {
      background: linear-gradient(135deg, #f97316, #fca5a5);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .right-section {
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f8f9fa;
    }

    .card {
      width: 100%;
      max-width: 400px;
      border: none;
      border-radius: 12px;
    }

    .btn-login {
      background-color: #0d6efd;
      color: white;
    }

    .btn-login:hover {
      background-color: #0b5ed7;
    }

    .divider {
      text-align: center;
      margin: 15px 0;
    }
  </style>
</head>

<body>

<div class="container-fluid h-100">
  <div class="row h-100">

    <!-- LEFT -->
    <div class="col-md-6 left-section text-center">
      <h1>SIMPONI-BPS</h1>
      <p>Sistem Monitoring Anggaran dan Honor Terintegrasi</p>
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="250" class="mt-4">
    </div>

    <!-- RIGHT -->
    <div class="col-md-6 right-section">
      <div class="card p-4 shadow">

        <h4 class="mb-2">Welcome to Simponi-BPS</h4>
        <p class="text-muted">Enter your email and password</p>

        <!-- FORM LOGIN (CONNECT KE PHP) -->
        <form action="auth/proses_login.php" method="POST">

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3 position-relative">
            <label>Password</label>
            <input type="password" name="password" id="password" class="form-control" required>

            <!-- Toggle -->
            <span onclick="togglePassword()" 
              style="position:absolute; right:10px; top:38px; cursor:pointer;">
              👁
            </span>
          </div>

          <div class="text-end mb-3">
            <small><a href="#">Forgot Password?</a></small>
          </div>

          <button type="submit" class="btn btn-login w-100">Login</button>

        </form>

        <div class="divider">OR</div>

        <!-- Google Login -->
        <button class="btn btn-outline-secondary w-100">
          <img src="https://cdn-icons-png.flaticon.com/512/300/300221.png" width="18">
          Sign in with Google
        </button>

      </div>
    </div>

  </div>
</div>

<script>
function togglePassword() {
  let pass = document.getElementById("password");
  pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>

