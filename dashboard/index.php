<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

// ambil data kegiatan + realisasi
$data = mysqli_query($conn, "
SELECT 
  k.*,
  COALESCE(SUM(t.volume * t.harga),0) as realisasi
FROM kegiatan k
LEFT JOIN transaksi t ON k.id = t.kegiatan_id
GROUP BY k.id
");

// total honor
$qHonor = mysqli_query($conn, "
SELECT SUM(jumlah) as total 
FROM honor 
WHERE LOWER(status) = 'dibayar'
");
$rowHonor = mysqli_fetch_assoc($qHonor);
$totalHonor = $rowHonor['total'] ?? 0;

// inisialisasi
$labels = [];
$serapan = []; // ✅ FIX penting

$total_realisasi = 0;
$total_anggaran = 0;

// looping data
while ($d = mysqli_fetch_assoc($data)) {
    $labels[] = $d['nama_kegiatan'];
    $serapan[] = $d['realisasi'] ?? 0;

    $realisasi = $d['realisasi'] ?? 0;
    $anggaran = $d['pagu_anggaran'] ?? 0;

    $persen = ($anggaran > 0) ? ($realisasi / $anggaran) * 100 : 0;

    // status otomatis
    if ($persen < 30) {
        $status = 'Bahaya';
        $warna = 'danger';
    } elseif ($persen < 70) {
        $status = 'Waspada';
        $warna = 'warning';
    } else {
        $status = 'Aman';
        $warna = 'success';
    }

    $kegiatan_list[] = [
        'nama' => $d['nama_kegiatan'],
        'realisasi' => $realisasi,
        'anggaran' => $anggaran,
        'persen' => $persen,
        'status' => $status,
        'warna' => $warna
    ];

    $total_realisasi += $realisasi;
    $total_anggaran += $anggaran;
}

$sisa = $total_anggaran - $total_realisasi;

// total anggaran
$qTotal = mysqli_query($conn, "SELECT SUM(pagu_anggaran) as total FROM kegiatan");
$rowTotal = mysqli_fetch_assoc($qTotal);
$total = $rowTotal['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
  background: #f4f6f9;
  font-family: 'Poppins', sans-serif;
}

/* CONTENT */
.content {
  margin-left: 260px;
  padding: 30px;
  width: calc(100% - 260px);
}

/* CARD */
.card-box {
  border-radius: 16px;
  border: none;
  background: #ffffff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  transition: 0.2s;
}

.card-box:hover {
  transform: translateY(-4px);
}

.card {
  border-radius: 16px;
}

/* ICON */
.icon-box {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  color: white;
}

/* COLORS */
.bg-orange { background: #f97316; }
.bg-blue { background: #3b82f6; }
.bg-yellow { background: #facc15; }
.bg-green { background: #22c55e; }

/* TABLE */
.table {
  background: white;
  border-radius: 12px;
  overflow: hidden;
}

.table th {
  background: #f9fafb;
}

/* INPUT */
input:focus {
  box-shadow: none !important;
}
</style>
</head>

<body>
<?php include 'sidebar.php'; ?>

<!-- CONTENT -->
<div class="content">

  <!-- TOPBAR -->
  <div class="d-flex justify-content-between align-items-center mb-4">

    <h4>Dashboard</h4>

    <div style="width: 300px;">
      <input type="text" class="form-control rounded-pill px-3"
        placeholder="🔍 Mencari Sebuah Data"
        style="background:#f3f4f6; border:none;">
    </div>

    <div class="d-flex align-items-center gap-2">
      <img src="https://i.pravatar.cc/40"
        style="width:35px; height:35px; border-radius:50%;">
      <div>
        <small>User Name</small><br>
        <strong>Admin</strong>
      </div>
    </div>

  </div> <!-- ✅ FIX: PENUTUP TOPBAR -->

  <!-- KPI -->
  <div class="row mb-4">

    <div class="col-md-3">
      <div class="card card-box p-3">
        <div class="d-flex justify-content-between">
          <div>
            <small>Total Anggaran</small>
            <h5>Rp <?= number_format($total_anggaran,0,',','.') ?></h5>
          </div>
          <div class="icon-box bg-orange">💰</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card card-box p-3">
        <div class="d-flex justify-content-between">
          <div>
            <small>Total Realisasi</small>
            <h5>Rp <?= number_format($total_realisasi,0,',','.') ?></h5>
          </div>
          <div class="icon-box bg-blue">📊</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card card-box p-3">
        <div class="d-flex justify-content-between">
          <div>
            <small>Sisa Anggaran</small>
            <h5>Rp <?= number_format($sisa,0,',','.') ?></h5>
          </div>
          <div class="icon-box bg-yellow">📦</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card card-box p-3">
        <div class="d-flex justify-content-between">
          <div>
            <small>Total Honor</small>
            <h5>Rp <?= number_format($totalHonor,0,',','.') ?></h5>
          </div>
          <div class="icon-box bg-green">💵</div>
        </div>
      </div>
    </div>

  </div>

  <!-- CHART -->
  <div class="row mb-4">

    <div class="col-md-8">
      <div class="card p-3">
        <div class="d-flex justify-content-between">
          <h6>Serapan per Kegiatan</h6>
          <small>Monthly</small>
        </div>
        <canvas id="lineChart"></canvas>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-3">
        <h6>Persentase</h6>
        <canvas id="donutChart"></canvas>
      </div>
    </div>

  </div>

  <!-- TABLE -->
  <div class="card p-3">
    <h6>Tracking Honor Petugas</h6>

    <table class="table table-hover mt-3">
      <tr>
        <th>Nama</th>
        <th>Kegiatan</th>
        <th>Jumlah</th>
        <th>Status</th>
      </tr>

      <?php
$tracking = mysqli_query($conn, "
SELECT 
  h.*, 
  p.nama as nama_petugas, 
  k.nama_kegiatan
FROM honor h
JOIN petugas p ON h.petugas_id = p.id
JOIN kegiatan k ON h.kegiatan_id = k.id
ORDER BY h.id DESC
LIMIT 5
");
?>

<?php while($t = mysqli_fetch_assoc($tracking)): ?>
<tr>
  <td><?= $t['nama_petugas'] ?></td>
  <td><?= $t['nama_kegiatan'] ?></td>
  <td>Rp <?= number_format($t['jumlah'],0,',','.') ?></td>
  <td>
    <?php
    $status = strtolower($t['status']);

    if($status == 'dibayar'){
    echo "<span class='badge bg-success'>Success</span>";
    } elseif($status == 'diproses'){
    echo "<span class='badge bg-warning text-dark'>Diproses</span>";
    } elseif($status == 'dibatalkan'){
    echo "<span class='badge bg-danger'>Cancelled</span>";
    } else {
    echo "<span class='badge bg-secondary'>Unknown</span>";
    }
    ?>
  </td>
</tr>
<?php endwhile; ?>
    </table>

  </div>

</div>

<!-- CHART -->
<script>
const labels = <?= json_encode($labels) ?>;
const dataSerapan = <?= json_encode($serapan) ?>;

const ctx = document.getElementById("lineChart").getContext("2d");

const gradient = ctx.createLinearGradient(0, 0, 0, 300);
gradient.addColorStop(0, "rgba(249,115,22,0.4)");
gradient.addColorStop(1, "rgba(249,115,22,0)");

new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [{
      data: dataSerapan,
      borderColor: '#f97316',
      backgroundColor: gradient,
      fill: true,
      tension: 0.4
    }]
  },
  options: {
    plugins: { legend: { display: false } }
  }
});

new Chart(document.getElementById("donutChart"), {
  type: 'doughnut',
  data: {
    labels: ['Serapan','Sisa'],
    datasets: [{
      data: [<?= $total_realisasi ?>, <?= $sisa ?>],
      backgroundColor: ['#f97316','#e5e7eb'],
      borderWidth: 0,
      cutout: '70%'
    }]
  }
});
</script>

</body>
</html>