<!--sidebar start-->
<?php
$id = $_SESSION['admin']['id_member'];
$hasil_profil = $lihat->member_edit($id);
?>
<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar"
    style="background: linear-gradient(180deg, #8B4513 0%, #5D2906 100%)">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-mug-hot"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Caffe Lantai Bumi</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0" style="border-top: 1px solid rgba(212, 175, 55, 0.3)">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="index.php" style="border-left: 3px solid transparent; transition: all 0.3s">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider" style="border-top: 1px solid rgba(212, 175, 55, 0.2)">

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo" style="border-left: 3px solid transparent; transition: all 0.3s">
            <i class="fas fa-fw fa-database"></i>
            <span>Data Master</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded" style="background: rgba(0, 0, 0, 0.2) !important">
                <a class="collapse-item" href="index.php?page=barang" style="color: rgba(255,255,255,0.8)">Barang</a>
                <a class="collapse-item" href="index.php?page=kategori"
                    style="color: rgba(255,255,255,0.8)">Kategori</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse3" aria-expanded="true"
            aria-controls="collapse3" style="border-left: 3px solid transparent; transition: all 0.3s">
            <i class="fas fa-fw fa-desktop"></i>
            <span>Transaksi</span>
        </a>
        <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded" style="background: rgba(0, 0, 0, 0.2) !important">
                <a class="collapse-item" href="index.php?page=jual" style="color: rgba(255,255,255,0.8)">Transaksi
                    Jual</a>
                <a class="collapse-item" href="index.php?page=laporan" style="color: rgba(255,255,255,0.8)">Laporan
                    Penjualan</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider" style="border-top: 1px solid rgba(212, 175, 55, 0.2)">

    <li class="nav-item active">
        <a class="nav-link" href="index.php?page=pengaturan"
            style="border-left: 3px solid transparent; transition: all 0.3s">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Pengaturan Toko</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block" style="border-top: 1px solid rgba(212, 175, 55, 0.2)">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"
            style="background: #D4AF37; color: #8B4513; width: 40px; height: 40px">
            <i class="fas fa-angle-double-left"></i>
        </button>
    </div>

</ul>
<!-- End of Sidebar -->

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow"
            style="border-bottom: 2px solid #D4AF37">

            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"
                style="background: #8B4513; color: white; width: 40px; height: 40px">
                <i class="fa fa-bars"></i>
            </button>

            <h5 class="d-lg-block d-none mt-2" style="color: #8B4513">
                <b><?php echo $toko['nama_toko']; ?>, <?php echo $toko['alamat_toko']; ?></b>
            </h5>

            <!-- Topbar Navbar -->
            <ul class="navbar-nav ml-auto">
                <!-- Nav Item - User Information -->
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <img class="img-profile rounded-circle"
                            src="assets/img/user/<?php echo $hasil_profil['gambar']; ?>"
                            style="border: 2px solid #D4AF37">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small ml-2">
                            <?php echo $hasil_profil['nm_member']; ?>
                        </span>
                        <i class="fas fa-angle-down"></i>
                    </a>
                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="index.php?page=user">
                            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                            Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                            Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid" style="background: #FFF8E7; min-height: calc(100vh - 70px)">