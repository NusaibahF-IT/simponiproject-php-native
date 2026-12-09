<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

/* ======================================================
   FUNCTION TREE
====================================================== */

function tampilTree($conn, $parent_id = null, $indent = 0){

    $query = simponi_query($conn,"
        SELECT * FROM kegiatan
        WHERE parent_id ".($parent_id ? "= '$parent_id'" : "IS NULL")."
        ORDER BY id ASC
    ");

    while($d = simponi_fetch_assoc($query)){

        /*
        ======================================================
        REALISASI
        ======================================================
        */

        $realisasi = simponi_fetch_assoc(simponi_query($conn,"
            SELECT SUM(nominal_realisasi) as total_real,
                   SUM(volume_realisasi) as volume_real
            FROM realisasi
            WHERE kegiatan_id = '".$d['id']."'
        "));

        $real = $realisasi['total_real'] ?? 0;
        $volume_real = $realisasi['volume_real'] ?? 0;

        /*
        ======================================================
        PAGU BARU
        ======================================================
        */

        $pagu = $d['revisi_dipa'] ?? 0;
        $rencana = $d['rencana_revisi'] ?? 0;
        $sisa = $d['pagu_tersedia'] ?? 0;

        /*
        ======================================================
        PROGRESS
        ======================================================
        */

        $progress = 0;

        if($pagu > 0){
            $progress = ($real / $pagu) * 100;
        }

        $progress = min($progress,100);

        /*
        ======================================================
        COLOR STATUS
        ======================================================
        */

        if($progress < 60){
            $color = '#ef4444';
            $status = "<span class='badge bg-danger'>Bahaya</span>";
        }
        elseif($progress < 90){
            $color = '#facc15';
            $status = "<span class='badge bg-warning text-dark'>Waspada</span>";
        }
        else{
            $color = '#22c55e';
            $status = "<span class='badge bg-success'>Aman</span>";
        }

        /*
        ======================================================
        DETAIL CHECK
        ======================================================
        */

        $isDetail = $d['level'] == 'detail';

        /*
        ======================================================
        ROW
        ======================================================
        */

        echo "
        <tr class='tree-row'
            data-id='{$d['id']}'
            data-parent='".($parent_id ?? '')."'>

        ";

        /*
        ======================================================
        NAMA
        ======================================================
        */

        echo "
        <td>

            <div class='tree-name'>

                ".(!$isDetail
                    ? "<span class='toggle-btn'>▶</span>"
                    : "<span style='width:18px'></span>"
                )."

                <span class='kode'>
                    {$d['kode']}
                </span>

                <span class='nama'
                      style='margin-left:".($indent * 12)."px'>
                    {$d['nama_kegiatan']}
                </span>

            </div>

        </td>
        ";

        /*
        ======================================================
        VOLUME
        ======================================================
        */

        echo "
        <td class='text-center'>
        ";

        if($isDetail){

            echo "
            <small>
                R: {$d['rencana_revisi']}<br>
                A: {$volume_real}
            </small>
            ";

        }else{

            echo "-";

        }

        echo "</td>";

        /*
        ======================================================
        SATUAN
        ======================================================
        */

        echo "
        <td class='text-center'>
            ".($d['satuan_rka'] ?? '-')."
        </td>
        ";

        /*
        ======================================================
        PAGU
        ======================================================
        */

        echo "
        <td>
            Rp ".number_format($pagu,0,',','.')."
        </td>
        ";

        /*
        ======================================================
        REALISASI
        ======================================================
        */

        echo "
        <td>
            Rp ".number_format($real,0,',','.')."
        </td>
        ";

        /*
        ======================================================
        PROGRESS
        ======================================================
        */

        echo "
        <td>

            <div class='progress-bar-custom'>
                <div style='width:{$progress}%;
                            background:{$color}'>
                </div>
            </div>

            <small>".round($progress)."%</small>

        </td>
        ";

        /*
        ======================================================
        STATUS
        ======================================================
        */

        echo "
        <td>
            {$status}
        </td>
        ";

        /*
        ======================================================
        AKSI
        ======================================================
        */

        echo "<td>";

        if($indent == 0){

            echo "
            <a href='hapus_kegiatan.php?id={$d['id']}'
               class='btn btn-danger btn-sm'
               onclick=\"return confirm('Hapus seluruh data?')\">

               Hapus

            </a>
            ";

        }
        elseif($isDetail){

            echo "
            <a href='detail_kegiatan.php?id={$d['id']}'
               class='btn btn-warning btn-sm'>

               Detail

            </a>
            ";

        }
        else{

            echo "<span class='text-muted'>—</span>";

        }

        echo "</td>";

        echo "</tr>";

        tampilTree($conn, $d['id'], $indent + 1);

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Kegiatan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
    font-family:'Poppins',sans-serif;
    color:#1f2937;
}

.content{
    margin-left:250px;
    padding:30px;
    transition:0.3s;
}

/* CARD */

.card-ui{
    background:white;
    border-radius:20px;
    padding:24px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

/* TABLE */

.table{
    vertical-align:middle;
}

.table thead th{
    background:#f9fafb;
    font-size:13px;
    font-weight:600;
    white-space:nowrap;
}

.table td{
    white-space:nowrap;
}

.table-responsive{
    overflow-x:auto;
}

/* TREE */

.tree-name{
    display:flex;
    align-items:center;
}

.toggle-btn{
    cursor:pointer;
    width:18px;
    margin-right:8px;
    font-size:12px;
}

/* KODE */

.kode{
    background:#eef2f7;
    border-radius:6px;
    padding:4px 8px;
    font-size:11px;
    margin-right:10px;
    min-width:90px;
    text-align:center;
}

/* PROGRESS */

.progress-bar-custom{
    width:100px;
    height:8px;
    border-radius:10px;
    overflow:hidden;
    background:#e5e7eb;
    margin-bottom:5px;
}

.progress-bar-custom div{
    height:8px;
}

/* MOBILE BUTTON */

.mobile-menu-btn{
    display:none;
    position:fixed;
    top:20px;
    left:20px;
    width:55px;
    height:55px;
    border:none;
    border-radius:16px;
    background:#f97316;
    color:white;
    font-size:24px;
    z-index:999999;
}

/* RESPONSIVE */

@media(max-width:992px){

    .content{
        margin-left:90px;
    }

}

@media(max-width:768px){

    .content{
        margin-left:0;
        padding:100px 16px 30px;
    }

    .mobile-menu-btn{
        display:block;
    }

}

</style>

</head>

<body>

<button class="mobile-menu-btn" onclick="toggleSidebar()">
☰
</button>

<div class="overlay" onclick="toggleSidebar()"></div>

<?php include 'sidebar.php'; ?>

<div class="content">

<?= simponi_guest_banner(); ?>

<h3 class="mb-4" style="font-weight:700;">
    Data Kegiatan
</h3>

<div class="card-ui">

<div class="d-flex flex-wrap gap-2 mb-4">

    <a href="upload_excel.php" class="btn btn-success">
        + Upload Excel
    </a>

    <a href="../assets/template/template_kegiatan.xlsx"
       class="btn btn-info">

       <i class="fa fa-download"></i>
       Download Template

    </a>

    <a href="validasi_ppk.php"
       class="btn btn-primary"
       onclick="return confirm('Validasi data sekarang?')">

       Validasi Data

    </a>

</div>

<div class="table-responsive">

<table class="table align-middle">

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

</div>

<script>

/* ==========================================
   TREE TOGGLE
========================================== */

document.querySelectorAll(".tree-row").forEach(row=>{

    const parent = row.dataset.parent;

    if(parent !== ""){
        row.style.display = "none";
    }

});

document.querySelectorAll(".toggle-btn").forEach(btn=>{

    btn.addEventListener("click",function(){

        const row = this.closest("tr");

        const id = row.dataset.id;

        const open = this.innerHTML === "▼";

        this.innerHTML = open ? "▶" : "▼";

        toggleChild(id,!open);

    });

});

function toggleChild(parentId,show){

    document.querySelectorAll(`tr[data-parent='${parentId}']`)
    .forEach(child=>{

        child.style.display = show ? "" : "none";

        if(!show){

            const icon = child.querySelector(".toggle-btn");

            if(icon){
                icon.innerHTML = "▶";
            }

        }

        toggleChild(child.dataset.id,show);

    });

}

/* ==========================================
   SIDEBAR
========================================== */

function toggleSidebar(){

    document.querySelector(".sidebar")
    .classList.toggle("active");

    document.querySelector(".overlay")
    .classList.toggle("active");

}

</script>

</body>
</html>