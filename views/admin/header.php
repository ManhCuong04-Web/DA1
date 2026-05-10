<?php

// Kiểm tra quyền admin

if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
  echo "🚫 Bạn không có quyền truy cập trang này.";
  exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - <?= $title ?? 'Quản trị' ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- NAVBAR TRÊN CÙNG -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="<?= ADMIN_URL ?>" class="nav-link">Trang chủ</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="#" class="nav-link">Liên hệ</a>
        </li>
      </ul>

      <!-- Tìm kiếm -->
      <!-- Tìm kiếm -->
      <form class="form-inline ml-3" method="GET" action="">
        <input type="hidden" name="ctl" value="search">
        <div class="input-group input-group-sm">
          <input class="form-control form-control-navbar"
            type="search"
            name="keyword"
            placeholder="Tìm kiếm"
            aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-navbar" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>


      <!-- Right navbar -->
      <ul class="navbar-nav ml-auto">
        <!-- Tin nhắn -->
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-comments"></i>
            <span class="badge badge-danger navbar-badge">3</span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <a href="#" class="dropdown-item">
              <div class="media">
                <img src="../assets/dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                <div class="media-body">
                  <h3 class="dropdown-item-title">Brad Diesel <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span></h3>
                  <p class="text-sm">Call me whenever you can...</p>
                  <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 giờ trước</p>
                </div>
              </div>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">Xem tất cả</a>
          </div>
        </li>

        <!-- Thông báo -->
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            <span class="badge badge-warning navbar-badge">15</span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">15 thông báo</span>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item"><i class="fas fa-envelope mr-2"></i> 4 tin nhắn mới <span class="float-right text-muted text-sm">3 phút</span></a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">Xem tất cả</a>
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

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="<?= ROOT_URL ?>" class="brand-link">
        <img src="../assets/dist/img/AdminLTELogo.png" alt="AdminLTE Logo"
          class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">3DS Max</span>
      </a>

      <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="../assets/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
          </div>
          <div class="info">
            <a href="#" class="d-block">Admin</a>
          </div>
        </div>

        <div class="form-inline">
          <div class="input-group" data-widget="sidebar-search">
            <input class="form-control form-control-sidebar" type="search" placeholder="Tìm kiếm" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-sidebar">
                <i class="fas fa-search fa-fw"></i>
              </button>
            </div>
          </div>
        </div>

        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item">
              <a href="<?= ADMIN_URL ?>" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= ADMIN_URL . '?ctl=listdm' ?>">
                <i class="nav-icon fas fa-list"></i>
                <p>Quản lý Danh mục</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= ADMIN_URL . '?ctl=listsp' ?>">
                <i class="nav-icon fas fa-box"></i>
                <p>Quản lý Sản phẩm</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= ADMIN_URL . '?ctl=listuser' ?>">
                <i class="fas fa-users"></i>
                <p>Quản lý Người dùng</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= ADMIN_URL . '?ctl=admin-orders' ?>">
                <i class="nav-icon fas fa-shopping-cart"></i>
                <p>Quản lý Đơn hàng</p>
              </a>
            </li>
            <!-- <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="nav-icon fas fa-user"></i>
                <p>Quản lý Khách hàng</p>
              </a>
            </li> -->
            <li class="nav-item">
              <a class="nav-link" href="<?= ADMIN_URL . '?ctl=admin-review' ?>">
                <i class="nav-icon fas fa-comments"></i>
                <p>Quản lý Bình luận đánh giá</p>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>