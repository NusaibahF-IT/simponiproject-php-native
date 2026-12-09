<?php

$role = $_SESSION['role'] ?? '';

$current = basename($_SERVER['PHP_SELF']);

function activeMenu($file, $current){
    return $file == $current ? 'active-menu' : '';
}

?>

<style>

/* ===== SIDEBAR DESKTOP ===== */

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#ffffff;
    padding:24px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
    z-index:999;
    display:flex;
    flex-direction:column;
}

.logo{
    margin-bottom:40px;
}

.user-info{
    margin-bottom:40px;
}

.user-info h5{
    margin:0;
    font-size:16px;
    font-weight:600;
}

.user-info small{
    color:#9ca3af;
}

.menu-title{
    font-size:12px;
    color:#9ca3af;
    margin-bottom:14px;
    text-transform:uppercase;
}

.menu{
    display:flex;
    flex-direction:column;
    height:100%;
}

.menu-item{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 16px;
    border-radius:14px;
    text-decoration:none;
    color:#374151;
    margin-bottom:10px;
    transition:0.2s;
    font-weight:500;
}

.menu-item:hover{
    background:#fff7ed;
    color:#f97316;
}

.active-menu{
    background:#f97316;
    color:white !important;
}

.logout-btn{
    margin-top:auto;
}

/* ===== MOBILE ===== */

.mobile-menu-btn{
    display:none;
}

.overlay{
    display:none;
}

@media(max-width:768px){

    .mobile-menu-btn{
        display:flex;
        position:fixed;
        top:18px;
        left:18px;
        width:45px;
        height:45px;
        border:none;
        border-radius:12px;
        background:#f97316;
        color:white;
        font-size:22px;
        align-items:center;
        justify-content:center;
        z-index:99999;
        box-shadow:0 4px 10px rgba(0,0,0,0.2);
    }

    .sidebar{
        transform:translateX(-100%);
        transition:0.3s ease;
    }

    .sidebar.active{
        transform:translateX(0);
    }

    .overlay{
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.4);
        z-index:998;
    }

    .overlay.active{
        display:block;
    }

    .content{
        margin-left:0 !important;
        width:100% !important;
        padding:20px !important;
        padding-top:80px !important;
    }
}

</style>

<div class="sidebar">

    <div>

        <div class="logo">
          <!-- SIMPONI-BPS -->
           <img src="../assets/logo.png" alt="" width="200">
        </div>

        <div class="user-info">
            <h5><?= htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></h5>
            <small>
                <?= $role === 'guest' ? 'GUEST (DEMO MODE)' : strtoupper(htmlspecialchars($role, ENT_QUOTES, 'UTF-8')) ?>
            </small>
        </div>

        <div class="menu-title">
            Main Menu
        </div>

    </div>

    <div class="menu">

        <a href="index.php"
           class="menu-item <?= activeMenu('index.php',$current) ?>">
            <i class="fa fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <?php if($role == 'ketua_tim' || $role == 'guest'){ ?>

        <a href="perencanaan.php"
           class="menu-item <?= activeMenu('perencanaan.php',$current) ?>">
            <i class="fa fa-calendar"></i>
            <span>Perencanaan</span>
        </a>

        <?php } ?>

        <?php if($role == 'ppk' || $role == 'admin' || $role == 'guest'){ ?>

        <a href="kegiatan.php"
           class="menu-item <?= activeMenu('kegiatan.php',$current) ?>">
            <i class="fa fa-sitemap"></i>
            <span>Kegiatan</span>
        </a>

        <a href="approve.php"
           class="menu-item <?= activeMenu('approve.php',$current) ?>">
            <i class="fa fa-check-circle"></i>
            <span>Approval</span>
        </a>

        <a href="realisasi.php"
           class="menu-item <?= activeMenu('realisasi.php',$current) ?>">
            <i class="fa fa-chart-line"></i>
            <span>Realisasi</span>
        </a>

        <?php } ?>

        <?php if($role == 'admin'){ ?>

        <a href="users.php"
           class="menu-item <?= activeMenu('users.php',$current) ?>">
            <i class="fa fa-users"></i>
            <span>Users</span>
        </a>

        <?php } ?>

        <?php if($role == 'admin' || $role == 'ppk' || $role == 'guest'){ ?>

        <!-- LAPORAN -->
        <a href="laporan.php"
        class="menu-item <?= activeMenu('laporan.php',$current) ?>">

            <i class="fa fa-file-alt"></i>
            Laporan

        </a>

        <?php } ?>

        <a href="../auth/logout.php"
           class="menu-item logout-btn">
            <i class="fa fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>

    </div>

</div>