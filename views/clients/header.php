<?php
if (!isset($ctl)) {
    $ctl = $_GET['ctl'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website 3DS Max - <?= $title ?? '' ?></title>

<link rel="icon" href="<?= ROOT_URL ?>imgLayout/image.png" type="image/png">

    <!-- Bootstrap & icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <link rel="stylesheet" href="<?= ROOT_URL ?>public/css/base.css">
    <link rel="stylesheet" href="<?= ROOT_URL ?>public/css/header.css">

    <?php if ($ctl == 'home' || $ctl == ''): ?>
        <link rel="stylesheet" href="<?= ROOT_URL ?>public/css/home.css">
    <?php elseif ($ctl == 'detail'): ?>
        <link rel="stylesheet" href="<?= ROOT_URL ?>public/css/product.css">
    <?php elseif ($ctl == 'search'): ?>
        <link rel="stylesheet" href="<?= ROOT_URL ?>public/css/search.css">
    <?php endif; ?>

    <!-- Footer CSS load sau cùng để không bị ghi đè -->
    <link rel="stylesheet" href="<?= ROOT_URL ?>public/css/footer.css">
</head>

<body>
    <!-- NAVBAR chính -->
    <nav class="navbar navbar-expand-lg bg-danger py-0">
        <div class="container-1200">
            <div class="header-inner d-flex align-items-center justify-content-between py-3">
                <!-- Logo -->
                <a class="navbar-brand d-flex align-items-center text-white fw-bold" href="<?= ROOT_URL ?>">
                    <img src="imgLayout/logo.png" alt="3DS Max Logo" style="height: 70px;">
                </a>

                <!-- Form tìm kiếm -->

                <form class="form-inline ml-3" method="GET" action="">
                    <input type="hidden" name="ctl" value="search">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar"
                            type="search"
                            name="keyword"
                            placeholder="Tìm kiếm"
                            aria-label="Search"
                            value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>


                <!-- Menu bên phải -->
                <ul class="navbar-nav d-flex flex-row align-items-center gap-3 mb-0">
                    <?php if (isset($_SESSION['user'])): ?>
                        <!-- Dropdown tên người dùng -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white d-flex align-items-center"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>
                                <?= htmlspecialchars($_SESSION['user']['full_name']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="?ctl=profile">
                                        <i class="bi bi-person-lines-fill"></i> Hồ sơ
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="?ctl=logout" onclick="return confirm('Bạn chắc chắn muốn đăng xuất?')">
                                        <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Đăng nhập + Đăng ký -->
                        <li class="nav-item d-flex flex-column">
                            <a href="?ctl=login" class="text-white text-decoration-none">
                                <i class="bi bi-person-circle"></i> Đăng nhập
                            </a>
                            <a href="?ctl=signup" class="text-white text-decoration-none">
                                <i class="bi bi-pencil-square"></i> Đăng ký
                            </a>
                        </li>
                    <?php endif; ?>


                    <!-- Giỏ hàng -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= ROOT_URL . '?ctl=view-cart' ?>">
                            <i class="bi bi-cart-fill"></i> Giỏ hàng (<?= $_SESSION['totalQuantity'] ?? 0 ?>)
                        </a>
                    </li>

                    <!-- Thông báo -->
                    <li class="nav-item position-relative">
                        <a class="nav-link text-white" href="<?= ROOT_URL ?>?ctl=user-warnings">
                            <i class="bi bi-bell-fill"></i> Thông báo
                            <?php if (!empty($_SESSION['unreadWarnings'])): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                    <?= $_SESSION['unreadWarnings'] ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <!-- Địa điểm -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-geo me-1"></i> Hà Nội
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">TP. Hồ Chí Minh</a></li>
                            <li><a class="dropdown-item" href="#">Đà Nẵng</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- SUBMENU -->
    <div class="bg-danger text-white py-1 submenu">
        <div class="container-1200">
            <div class="submenu-inner d-flex align-items-center gap-3">
                <!-- Trang chủ -->
                <a class="text-white text-decoration-none d-flex align-items-center fw-bold" href="<?= ROOT_URL ?>">
                    <i class="bi bi-house-door me-1"></i> <span>Trang chủ</span>
                </a>

                <!-- Dòng chữ chạy -->
                <div class="scrolling-text-wrapper flex-grow-1 overflow-hidden">
                    <div class="scrolling-text">
                        • Sản phẩm Chính hãng - Xuất VAT đầy đủ • Giao nhanh - Miễn phí cho đơn 300k •
                        Thu cũ giá ngon – Lên đời tiết kiệm • Sản phẩm Chính hãng - Xuất VAT đầy đủ •
                        Giao nhanh - Miễn phí cho đơn 300k • Thu cũ giá ngon – Lên đời tiết kiệm •
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>