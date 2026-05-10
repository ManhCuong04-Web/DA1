<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="container py-4">
    <h4 class="mb-4">Kết quả tìm kiếm cho: <span class="text-primary"><?= htmlspecialchars($_GET['keyword'] ?? '') ?></span></h4>

    <div class="row g-3">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= htmlspecialchars($product['image']) ?>" 
                             alt="image"
                             class="card-img-top p-3"
                             style="height: 200px; object-fit: contain;">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-2">
                                <?php if ($product['status'] == 1): ?>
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
                                <?php if ($product['status'] == 1): ?>
                                    <a href="<?= ROOT_URL . '?ctl=add-cart&id=' . $product['id'] . '&checkout=true' ?>" 
                                       class="btn btn-success btn-sm mb-1 w-100">Mua ngay</a>
                                    <a href="<?= ROOT_URL . '?ctl=add-cart&id=' . $product['id'] ?>" 
                                       class="btn btn-outline-primary btn-sm w-100">
                                       <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm w-100" disabled>Ngừng kinh doanh</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">Không tìm thấy sản phẩm nào.</p>
        <?php endif; ?>
    </div>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>
