<?php
session_start();
include '../config/koneksi.php';

// fungsi tampil tree
function tampilTree($conn, $parent_id = null, $indent = 0) {

    $query = mysqli_query($conn, "
        SELECT * FROM kegiatan 
        WHERE parent_id ".($parent_id ? "= '$parent_id'" : "IS NULL")."
        ORDER BY id ASC
    ");

    while($d = mysqli_fetch_assoc($query)) {

        $pagu = $d['nominal_rka'] ?? 0;
        $real = $d['nominal_realisasi'] ?? 0;

        $volume_rka = $d['volume_rka'] ?? 0;
        $volume_real = $d['volume_realisasi'] ?? 0;
        $satuan = $d['satuan_rka'] ?? '-';

        $progress = $pagu > 0 ? ($real / $pagu) * 100 : 0;
        $progress = min($progress, 100);

        $color = $progress < 60 ? '#ef4444' : ($progress < 90 ? '#facc15' : '#22c55e');

        $isDetail = $d['level'] == 'detail';

        $level_class = match($d['level']) {
        'program' => 'level-program',
        'kegiatan' => 'level-kegiatan',
        default => 'level-detail'
         };

        echo "<tr class='tree-row' data-id='{$d['id']}' data-parent='".($parent_id ?? '')."'>";

        // 🔥 NAMA + KODE (RAPI)
        echo "<td>
            <div style='display:flex; align-items:center;'>

                ".($isDetail ? "<span style='width:20px;'></span>" : "<span class='toggle-btn'>▶</span>")."

                <span class='kode'>
                    {$d['kode']}
                </span>

                <span class='nama' style='margin-left:".($indent*12)."px;'>
                    {$d['nama_kegiatan']}
                </span>

            </div>
        </td>";

        // 🔥 VOLUME (HANYA DETAIL)
        echo "<td class='text-center'>";
        echo $isDetail ? "<small>R: $volume_rka<br>A: $volume_real</small>" : "-";
        echo "</td>";

        // 🔥 SATUAN
        echo "<td class='text-center'>";
        echo $isDetail ? $satuan : "-";
        echo "</td>";

        // 🔥 PAGU
        echo "<td>Rp ".number_format($pagu,0,',','.')."</td>";

        // 🔥 REALISASI
        echo "<td>Rp ".number_format($real,0,',','.')."</td>";

        // 🔥 PROGRESS
        echo "<td>
            <div class='progress-bar-custom'>
                <div style='width:{$progress}%; background:{$color}'></div>
            </div>
            <small>".round($progress)."%</small>
        </td>";

        // 🔥 STATUS
        echo "<td>";
        echo $progress < 60 
            ? "<span class='badge bg-danger'>Bahaya</span>" 
            : ($progress < 90 
                ? "<span class='badge bg-warning text-dark'>Waspada</span>" 
                : "<span class='badge bg-success'>Aman</span>");
        echo "</td>";

        // 🔥 AKSI (HANYA DETAIL)
        echo "<td>";
        echo $isDetail 
            ? "<a href='detail_kegiatan.php?id={$d['id']}' class='btn btn-warning btn-sm'>Detail</a>" 
            : "<span class='text-muted'>—</span>";
        echo "</td>";

        echo "</tr>";

        tampilTree($conn, $d['id'], $indent + 1);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kegiatan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== GLOBAL ===== */
body {
  background: #f5f7fb;
  font-family: 'Poppins', sans-serif;
  color: #1f2937;
}

.content {
  margin-left: 260px;
  padding: 30px;
}

/* ===== CARD ===== */
.card {
  border: none;
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.04);
}

/* ===== HEADER ===== */
h4 {
  font-weight: 600;
  margin-bottom: 20px;
}

/* ===== BUTTON ===== */
.btn-success {
  background: #22c55e;
  border: none;
}

.btn-primary {
  background: #3b82f6;
  border: none;
}

.btn-warning {
  background: #f59e0b;
  border: none;
}

.btn-sm {
  border-radius: 8px;
}

/* ===== TABLE ===== */
.table {
  border-collapse: separate;
  border-spacing: 0 8px;
}

.table thead th {
  position: sticky;
  top: 0;
  background: #f9fafb;
  font-weight: 600;
  font-size: 13px;
  border-bottom: none;
}

.table tbody tr {
  background: white;
  border-radius: 12px;
  transition: 0.2s;
}

.table tbody tr:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* ===== KODE BADGE ===== */
.kode {
  background: #eef2f7;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 11px;
  margin-right: 10px;
  min-width: 85px;
  text-align: center;
}

/* ===== NAMA ===== */
.nama {
  font-size: 14px;
}

/* ===== LEVEL STYLE ===== */
.level-program {
  font-weight: 700;
  color: #111827;
}

.level-kegiatan {
  font-weight: 600;
  color: #374151;
}

.level-detail {
  color: #6b7280;
}

/* ===== PROGRESS ===== */
.progress-bar-custom {
  background: #e5e7eb;
  height: 8px;
  border-radius: 10px;
  overflow: hidden;
}

.progress-bar-custom div {
  height: 8px;
  transition: 0.4s ease;
}

/* ===== BADGE ===== */
.badge {
  font-size: 11px;
  border-radius: 6px;
  padding: 4px 6px;
}

</style>
</head>

<body>
<?php include 'sidebar.php'; ?>

<div class="content">

<h4>Data Kegiatan</h4>

<div class="card p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div class="d-flex gap-2">
        <a href="upload_excel.php" class="btn btn-success">
            + Upload Excel
        </a>

        <a href="validasi_ppk.php" 
           class="btn btn-primary"
           onclick="return confirm('Yakin validasi data? Data akan dikunci.')">
           Validasi Data
        </a>
    </div>

</div>

<?php
if (isset($_GET['status']) && $_GET['status'] == 'validated') {
    echo "<div class='alert alert-success'>Data berhasil divalidasi</div>";
}
?>

<table class="table">

<thead>
<tr>
<th>Nama</th>
<th>Volume</th>
<th>Satuan</th>
<th>Pagu</th>
<th>Realisasi</th>
<th>Progress</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php tampilTree($conn); ?>
</tbody>

</table>

</div>

</div>

<script>
// sembunyikan child
document.querySelectorAll(".tree-row").forEach(row => {
    const parent = row.dataset.parent;
    if (parent !== "") {
        row.style.display = "none";
    }
});

// toggle
document.querySelectorAll(".toggle-btn").forEach(btn => {

    if (btn.innerHTML.trim() === "") return;

    btn.addEventListener("click", function() {

        const row = this.closest("tr");
        const id = row.dataset.id;
        const isOpen = this.innerHTML === "▼";

        this.innerHTML = isOpen ? "▶" : "▼";

        toggleChild(id, !isOpen);
    });
});

function toggleChild(parentId, show) {
    document.querySelectorAll(`tr[data-parent='${parentId}']`).forEach(child => {

        child.style.display = show ? "" : "none";

        if (!show) {
            const icon = child.querySelector(".toggle-btn");
            if (icon && icon.innerHTML.trim() !== "") {
                icon.innerHTML = "▶";
            }
        }

        toggleChild(child.dataset.id, show);
    });
}
</script>

</body>
</html>