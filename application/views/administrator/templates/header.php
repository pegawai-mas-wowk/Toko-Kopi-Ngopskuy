<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<style>
  /* 1. SIDEBAR: Coklat Tua (#3E2723) */
  aside.main-sidebar,
  .main-sidebar,
  .sidebar {
    background-color: #3E2723 !important;
  }

  /* Logo / Brand di kiri atas */
  .main-sidebar .brand-link,
  .main-sidebar .brand-link span {
    background-color: #2B1B17 !important;
    color: #C8A24A !important;
    border-bottom: 1px solid #C8A24A !important;
  }

  /* Teks & ikon menu sidebar normal */
  .main-sidebar .nav-sidebar .nav-link,
  .main-sidebar .nav-sidebar .nav-link p,
  .main-sidebar .nav-sidebar .nav-link i,
  .main-sidebar .nav-sidebar .nav-link span,
  .main-sidebar .user-panel a,
  .main-sidebar .user-panel .info a {
    color: #F5EFE6 !important;
  }

  /* Judul grup menu di sidebar */
  .main-sidebar .nav-header {
    color: #C8A24A !important;
    font-weight: bold !important;
  }

  /* Menu utama yang sedang AKTIF (#C8A24A dengan teks gelap #2B1B17) */
  .main-sidebar .nav-sidebar > .nav-item > .nav-link.active {
    background-color: #C8A24A !important;
    border-radius: 5px;
  }
  .main-sidebar .nav-sidebar > .nav-item > .nav-link.active p,
  .main-sidebar .nav-sidebar > .nav-item > .nav-link.active i,
  .main-sidebar .nav-sidebar > .nav-item > .nav-link.active span {
    color: #2B1B17 !important;
    font-weight: 700 !important;
  }

  /* --- PERBAIKAN SUBMENU (ISI DI DALAM MASTER: Kategori & Kota) --- */
  /* Normal: transparan, teks putih krem (bukan blok penuh kuning) */
  .main-sidebar .nav-treeview .nav-link,
  .main-sidebar .nav-treeview .nav-link.active {
    background-color: transparent !important;
    box-shadow: none !important;
    border-radius: 5px;
    margin-top: 2px;
  }
  .main-sidebar .nav-treeview .nav-link p,
  .main-sidebar .nav-treeview .nav-link.active p {
    color: #F5EFE6 !important;
    font-weight: 400 !important;
  }

  /* Hover submenu: coklat muda (#C8A24A versi transparan lembut) */
  .main-sidebar .nav-treeview .nav-link:hover,
  .main-sidebar .nav-treeview .nav-link.active:hover {
    background-color: rgba(200, 162, 74, 0.35) !important;
  }
  .main-sidebar .nav-treeview .nav-link:hover p,
  .main-sidebar .nav-treeview .nav-link.active:hover p {
    color: #FFFFFF !important;
    font-weight: 600 !important;
  }

  /* Ikon bulat submenu jadi seperti DONAT (tengah bolong) */
  .main-sidebar .nav-treeview .nav-link i.fa-circle,
  .main-sidebar .nav-treeview .nav-link.active i.fa-circle {
    font-weight: 400 !important; /* Memaksa FontAwesome pakai versi outline/bolong */
    color: #F5EFE6 !important;
  }
  .main-sidebar .nav-treeview .nav-link:hover i.fa-circle {
    color: #C8A24A !important;
  }

  /* Hover menu utama lainnya */
  .main-sidebar .nav-sidebar > .nav-item > .nav-link:not(.active):hover {
    background-color: rgba(200, 162, 74, 0.25) !important;
    border-radius: 5px;
  }

  /* 2. NAVBAR ATAS */
  nav.main-header.navbar,
  .main-header.navbar {
    background-color: #3E2723 !important;
    border-bottom: 3px solid #C8A24A !important;
  }
  .main-header.navbar .nav-link,
  .main-header.navbar .nav-link i,
  .main-header.navbar .navbar-brand {
    color: #F5EFE6 !important;
  }
  .main-header.navbar .nav-link:hover,
  .main-header.navbar .nav-link:hover i {
    color: #C8A24A !important;
  }

  /* 3. TOMBOL UTAMA (.btn-primary) */
  .btn-primary {
    background-color: #C8A24A !important;
    border-color: #C8A24A !important;
    color: #2B1B17 !important;
    font-weight: 600 !important;
  }
  .btn-primary:hover,
  .btn-primary:focus,
  .btn-primary:active {
    background-color: #b38e3a !important;
    border-color: #b38e3a !important;
    color: #FFFFFF !important;
  }

  /* 4. TOMBOL SECONDARY (.btn-secondary) */
  .btn-secondary {
    background-color: #3E2723 !important;
    border-color: #3E2723 !important;
    color: #F5EFE6 !important;
  }

  /* 5. CARD & PAGINATION */
  .card-primary.card-outline {
    border-top: 3px solid #C8A24A !important;
  }
  .card-primary:not(.card-outline) > .card-header {
    background-color: #3E2723 !important;
    color: #C8A24A !important;
  }
  .page-item.active .page-link {
    background-color: #C8A24A !important;
    border-color: #C8A24A !important;
    color: #2B1B17 !important;
    font-weight: bold;
  }
</style>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Starter</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Messages Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-comments"></i>
          <span class="badge badge-danger navbar-badge">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Brad Diesel
                  <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">Call me whenever you can...</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  John Pierce
                  <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">I got your message bro</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Nora Silvester
                  <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">The subject goes here</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
        </div>
      </li>
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i> 8 friend requests
            <span class="float-right text-muted text-sm">12 hours</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-file mr-2"></i> 3 new reports
            <span class="float-right text-muted text-sm">2 days</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->