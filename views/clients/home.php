<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="main-wrapper py-4">
    <div class="row container-1200 mx-auto g-3">

        <!-- Danh mục bên trái -->
        <div class="col-lg-2 d-none d-lg-block">
            <div class="bg-white p-3 rounded shadow-sm">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Danh mục</h6>
                <?php $activeCate = $_GET['cate_id'] ?? null; ?>
                <ul class="list-unstyled category-list">
                    <?php foreach ($categories as $cate): ?>
                        <li class="mb-2">
                            <a href="?ctl=product&cate_id=<?= $cate['id'] ?>"
                                class="d-flex align-items-center text-decoration-none py-1 px-2 rounded
               <?= ($activeCate == $cate['id']) ? 'bg-primary text-white' : 'text-dark' ?>">
                                <i class="bi bi-tag me-2 <?= ($activeCate == $cate['id']) ? 'text-white' : 'text-primary' ?>"></i>
                                <?= htmlspecialchars($cate['cate_name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Slideshow ở giữa -->
        <div class="col-lg-7 col-md-12">
            <div id="mainCarousel" class="carousel slide mb-3 shadow rounded overflow-hidden"
                data-bs-ride="carousel" data-bs-interval="2000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="imgLayout/banner1.jpg" class="d-block w-100" alt="Banner 1">
                    </div>
                    <div class="carousel-item">
                        <img src="imgLayout/banner2.jpg" class="d-block w-100" alt="Banner 2">
                    </div>
                    <div class="carousel-item">
                        <img src="imgLayout/banner3.jpg" class="d-block w-100" alt="Banner 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
                </button>
            </div>

            <!-- Gợi ý sản phẩm -->
            <div class="d-flex justify-content-between text-center mt-3 highlight-row fw-semibold text-dark">
                <div class="p-2 bg-white rounded shadow-sm">GALAXY Z7 SERIES<br><small class="text-muted">Mở bán quà khủng</small></div>
                <div class="p-2 bg-white rounded shadow-sm">IPHONE 16 PRO MAX<br><small class="text-muted">Mua ngay</small></div>
                <div class="p-2 bg-white rounded shadow-sm">OPPO RENO14<br><small class="text-muted">Mua ngay</small></div>
                <div class="p-2 bg-white rounded shadow-sm">XIAOMI<br><small class="text-muted">Nhập mã săn deal</small></div>
                <div class="p-2 bg-danger text-white rounded shadow-sm">TECNO POVA 7<br><strong>Chỉ từ 3.99 triệu</strong></div>
            </div>
        </div>

        <!-- Banner khuyến mãi bên phải -->
        <div class="col-lg-3 d-none d-lg-block">
            <img src="imgLayout/km1.jpg" alt="KM1" class="w-100 mb-2 rounded shadow-sm">
            <img src="imgLayout/km2.jpg" alt="KM2" class="w-100 mb-2 rounded shadow-sm">
            <img src="imgLayout/km3.jpg" alt="KM3" class="w-100 rounded shadow-sm">
        </div>
    </div>

    <!-- Sản phẩm chia theo danh mục -->
    <div class="container-1200 mt-5">
        <?php if (!empty($productsByCategory)): ?>
            <?php foreach ($productsByCategory as $cateData): ?>
                <div class="category-section mb-5">
                    <h4 class="mb-3 text-primary border-bottom pb-2">
                        <?= htmlspecialchars($cateData['category']['cate_name']) ?>
                    </h4>
                    <div class="row g-3">
                        <?php if (!empty($cateData['products'])): ?>
                            <?php foreach ($cateData['products'] as $product): ?>
                                <div class="col-md-3">
                                    <div class="card h-100 shadow-sm border-0">
                                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="image"
                                            class="card-img-top p-3" style="height: 200px; object-fit: contain;">
                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title mb-2">
                                                <?php if ($product['status'] == 1 && $product['quantity'] > 0): ?>
                                                    <a href="<?= ROOT_URL . '?ctl=detail&id=' . $product['id'] ?>"
                                                        class="text-dark text-decoration-none">
                                                        <?= htmlspecialchars($product['name']) ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted"><?= htmlspecialchars($product['name']) ?></span>
                                                <?php endif; ?>
                                            </h6>
                                            <p class="card-text text-danger fw-bold mb-3">
                                                <?= number_format($product['price']) ?> VNĐ
                                            </p>
                                            <div class="mt-auto">
                                                <?php if ($product['status'] == 1 && $product['quantity'] > 0): ?>
                                                    <a href="<?= ROOT_URL . '?ctl=add-cart&id=' . $product['id'] . '&checkout=true' ?>" class="btn btn-success btn-sm mb-1 w-100">Mua ngay</a>
                                                    <a href="<?= ROOT_URL . '?ctl=add-cart&id=' . $product['id'] ?>"
                                                        class="btn btn-outline-primary btn-sm w-100">
                                                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn btn-secondary btn-sm w-100" disabled>
                                                        <?= ($product['quantity'] <= 0) ? 'Sản phẩm đã hết hàng' : 'Ngừng kinh doanh' ?>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Không có sản phẩm nào trong danh mục này.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">Không có sản phẩm để hiển thị.</p>
        <?php endif; ?>
    </div>

    <!-- Tags -->
    <div class="footer-tags my-5 container-1200 bg-white p-3 rounded shadow-sm">
        <h5 class="fw-bold mb-3">Mọi người cũng tìm kiếm</h5>
        <div class="tag-list">
            <?php
            $tags = [
                'iphone 16',
                'iphone 16 pro',
                'Samsung Galaxy Tab S9',
                'airpods 4',
                'apple watch series 10',
                'MacBook Air M4',
                'loa jbl',
                'bàn phím gaming',
                'galaxy watch 8',
                'macbook pro m4',
                'samsung s25',
                'iphone 14',
                'galaxy z fold 7'
            ];
            foreach (array_merge($tags, $tags, $tags) as $tag): ?>
                <span class="badge bg-light text-dark me-1 mb-1 p-2"><?= $tag ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>