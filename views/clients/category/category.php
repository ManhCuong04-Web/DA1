<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="container py-4">
    <h2 class="mb-4">Sản phẩm theo danh mục: <?= htmlspecialchars($title) ?></h2>

    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                         <img src="<?= htmlspecialchars($product['image']) ?>" alt="image"
                                            class="card-img-top p-3" style="height: 200px; object-fit: contain;">
                              
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-danger fw-bold"><?= number_format($product['price']) ?> đ</p>
                            <a href="?ctl=detail&id=<?= $product['id'] ?>" 
                               class="btn btn-primary btn-sm">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Không có sản phẩm nào trong danh mục này.</p>
        <?php endif; ?>
    </div>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>
