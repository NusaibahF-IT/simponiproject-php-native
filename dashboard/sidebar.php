<?php
$halaman = basename($_SERVER['PHP_SELF']);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="sidebar">

  <div class="logo-box">
  <img src="../assets/logo.png" alt="logo">
  </div>

  <!-- Dashboard -->
  <a href="index.php" class="<?= ($halaman == 'index.php') ? 'active' : '' ?>">
    <i class="bi bi-house"></i>
    Dashboard
  </a>

  <!-- Data Kegiatan -->
  <a href="data_kegiatan.php" class="<?= ($halaman == 'data_kegiatan.php') ? 'active' : '' ?>">
    <i class="bi bi-folder"></i>
    Data Kegiatan
  </a>

  <!-- Realisasi -->
  <a href="realisasi.php" class="<?= ($halaman == 'realisasi.php') ? 'active' : '' ?>">
    <i class="bi bi-bar-chart"></i>
    Realisasi
  </a>

  <!-- Petugas -->
  <a href="petugas.php" class="<?= ($halaman == 'petugas.php' || $halaman == 'petugas_detail.php') ? 'active' : '' ?>">
    <i class="bi bi-person"></i>
    Petugas
  </a>

  <!-- Tracking Honor -->
  <a href="tracking_honor.php" class="<?= ($halaman == 'tracking_honor.php') ? 'active' : '' ?>">
    <i class="bi bi-cash"></i>
    Tracking Honor
  </a>

  <!-- Laporan -->
  <a href="laporan.php" class="<?= ($halaman == 'laporan.php') ? 'active' : '' ?>">
    <i class="bi bi-file-earmark-text"></i>
    Laporan
  </a>

  <br><br>

  <a href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i>
    Logout
  </a>

</div>

<style>
.sidebar {
  width: 240px;
  height: 100vh;
  position: fixed;
  background: #ffffff;
  padding: 25px 20px;
  border-right: 1px solid #eee;
}

.sidebar h4 {
  font-weight: 600;
  margin-bottom: 30px;
}

.sidebar a:hover {
  background: #fff7ed;
  color: #f97316;
}

.sidebar a {
  transition: all 0.2s ease-in-out;
}

/* MENU */
.sidebar a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 14px;
  border-radius: 12px;
  color: #555;
  text-decoration: none;
  margin-bottom: 10px;
  transition: 0.2s;
  font-size: 14px;
}

.sidebar a:hover {
  background: #f3f4f6;
}

/* ACTIVE */
.sidebar a.active {
  background: #f97316;
  color: white;
  font-weight: 500;
}

/* ICON */
.sidebar a i {
  font-size: 18px;
}

/* LOGOUT */
.sidebar a:last-child {
  position: absolute;
  bottom: 30px;
  left: 20px;
  right: 20px;
}

/* LOGO */
.logo-box {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 10px;
}

.logo-box img {
  width: 185px;
  object-fit: contain;
}

.logo-box {
  background: #fff;
  padding: 10px;
  border-radius: 12px;
}
</style>