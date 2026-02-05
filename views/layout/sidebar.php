<?php
if (isset($_GET['page'])) {
  $page=$_GET['page'];

  if (isset($_GET['file'])) {
    $file=$_GET['file'];
  }
}else{
  $page="dashboard";
}

?>
<body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item nav-profile border-bottom">
            <a href="#" class="nav-link flex-column">
              <div class="nav-profile-image">
                <img src="img/user.jpg" alt="profile" />
                <!--change to offline or busy as needed-->
              </div>
              <div class="nav-profile-text d-flex ml-0 mb-3 flex-column">
                <span class="font-weight-semibold mb-1 mt-2 text-center">Duta Oksya</span>
                <span class="text-secondary icon-sm text-center">Siswa</span>
              </div>
            </a>
          </li>
          <li class="nav-item pt-3">
            <a class="nav-link d-block" href="index.html">
              <img class="sidebar-brand-logo" src="img/polos2.png" alt="" style="height: 40px;" />
              <img class="sidebar-brand-logomini" src="assets/images/logo-mini.svg" alt="" />
            </a>
          </li>
          <li class="pt-2 pb-1">
            <span class="nav-item-head">Template Pages</span>
          </li>
          <li class="nav-item
          <?php if ($page == "dashboard"): ?>
              active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=dashboard">
              <i class="mdi mdi-compass-outline menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          
          <li class="nav-item
          <?php if ($page == "profile"): ?>
              active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=profile">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">Profile</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "cari_buku"): ?>
              active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=cari_buku">
              <i class="mdi mdi-book-search-outline menu-icon"></i>
              <span class="menu-title">Cari Buku</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "buku"): ?>
              active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=buku">
              <i class="mdi mdi-book-outline menu-icon"></i>
              <span class="menu-title">Kelola Buku</span>
            </a>
          </li>
            <li class="nav-item
           <?php if ($page == "peminjaman" || $page == "pengembalian" || $page == "riwayat"): ?>
              active
            <?php endif ?>
            ">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="mdi mdi-autorenew menu-icon"></i>
              <span class="menu-title">Sirkulasi</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                  <a class="nav-link
                   <?php if ($page == "peminjaman"): ?>
                   active
                   <?php endif ?>
                  " href="?page=peminjaman">Peminjaman</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link
                   <?php if ($page == "pengembalian"): ?>
                   active
                   <?php endif ?>
                  " href="?page=pengembalian">Pengembalian</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link
                   <?php if ($page == "riwayat"): ?>
                   active
                   <?php endif ?>
                  " href="?page=riwayat">Riwayat Transaksi</a>
                </li>
              </ul>
            </div>
          </li>
          <li class="nav-item
          <?php if ($page == "anggota"): ?>
              active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=anggota">
              <i class="mdi mdi-account-group menu-icon"></i>
              <span class="menu-title">Data Anggota</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page == "petugas"): ?>
              active
            <?php endif ?>
          ">
            <a class="nav-link" href="?page=petugas">
              <i class="mdi mdi-account-multiple menu-icon"></i>
              <span class="menu-title">Data Petugas</span>
            </a>
          </li>
          <li class="nav-item
          <?php if ($page=='laporan' && $file=='peminjaman' || $page=='laporan' && $file=='pengembalian'):?> active
          <?php endif ?>">
            <a class="nav-link" data-toggle="collapse" href="#lapor" aria-expanded="false" aria-controls="lapor">
              <i class="mdi mdi-file-document menu-icon"></i>
              <span class="menu-title">Laporan</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="lapor">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                  <a class="nav-link
                  <?php if ($page=='laporan' && $file=='peminjaman'):?>
                    active
                    <?php endif?>"
                   href="?page=laporan&file=peminjaman">Laporan Peminjaman</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link
                   <?php if ($page=='laporan' && $file=='pengembalian'):?>
                    active
                    <?php endif?>"
                   href="?page=laporan&file=pengembalian">Laporan Pengembalian</a>
                </li>
              </ul>
            </div>
          </li>
        </ul>
      </nav>
      <!-- partial -->