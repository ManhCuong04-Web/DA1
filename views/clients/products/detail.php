<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="container product-detail py-5">
    <div class="row g-5">
        <!-- LEFT: Images -->
        <div class="col-lg-7">
            <div class="product-image border rounded p-3 bg-white text-center mb-3">
                <img
                    id="main-img"
                    src="<?= htmlspecialchars($product['image'] ?? '') ?>"
                    class="img-fluid"
                    alt="<?= htmlspecialchars($product['name'] ?? 'Product') ?>">
            </div>

            <!-- Thumbnails -->
            <div class="d-flex gap-2 flex-wrap">
                <?php $mainImg = htmlspecialchars($product['image'] ?? ''); ?>
                <?php if ($mainImg): ?>
                    <img
                        src="<?= $mainImg ?>"
                        class="thumb-img active border rounded"
                        style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                        onclick="selectImage(this)"
                        alt="thumbnail">
                <?php endif; ?>

                <?php if (!empty($images) && is_array($images)): ?>
                    <?php foreach ($images as $img): ?>
                        <?php $imgSrc = htmlspecialchars($img['image_path'] ?? ''); ?>
                        <?php if (!$imgSrc) continue; ?>
                        <img
                            src="<?= $imgSrc ?>"
                            class="thumb-img border rounded"
                            style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                            onclick="selectImage(this)"
                            alt="thumbnail">
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Highlights -->
            <div class="mt-4">
                <h5>Đặc điểm nổi bật</h5>
                <ul class="list-unstyled">
                    <li><b>Mạnh mẽ, nhanh chóng</b> - RAM 4 GB, chip A15 Bionic</li>
                    <li><b>Quay phim siêu đỉnh</b> - Deep Fusion, Night Mode</li>
                    <li><b>Thời lượng pin lâu</b> - Dùng cả ngày</li>
                </ul>
            </div>
        </div>

        <!-- RIGHT: Info & Purchase -->
        <div class="col-lg-5">
            <h3 class="mb-3 fw-bold"><?= htmlspecialchars($product['name'] ?? '') ?></h3>

            <div class="mb-3">
                <span class="fs-4 fw-semibold text-danger">
                    <?= number_format($product['price'] ?? 0, 0, ',', '.') ?>₫
                </span>
                <span class="text-muted ms-2">
                    <del><?= number_format(($product['price'] ?? 0) * 1.2, 0, ',', '.') ?>₫</del>
                </span>
                <span class="badge bg-danger ms-2">-20%</span>
            </div>

            <!-- Thêm dòng hiển thị số lượng -->
            <p class="text-muted">
                <b>Số lượng còn:</b> <?= (int)($product['quantity'] ?? 0) ?> sản phẩm
            </p>

            <div class="promo-box bg-light border rounded p-3 mb-4">
                <b>Khuyến mãi:</b>
                <ul class="mb-0 mt-2">
                    <li>Phiếu mua hàng trị giá 500.000₫</li>
                    <li>Tặng phụ kiện chính hãng</li>
                    <li>Giảm thêm 5% cho khách hàng mới</li>
                </ul>
            </div>

            <!-- Form thêm vào giỏ hàng -->
            <form method="post" action="<?= ROOT_URL . '?ctl=add-cart&id=' . $product['id'] ?>">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id'] ?? '') ?>">

                <div class="mb-3">
                    <label class="form-label">Số lượng:</label>
                    <input
                        type="number"
                        name="quantity"
                        value="1"
                        min="1"
                        max="<?= (int)($product['quantity'] ?? 1) ?>"
                        class="form-control w-50" required>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" name="checkout" value="1" class="btn btn-success w-100">
                        Mua ngay
                    </button>
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                </div>
            </form>

            <!-- Commitments -->
            <div class="mt-4">
                <h6>3DS-MAX cam kết</h6>
                <ul class="list-unstyled text-muted small">
                    <li>✔ Sản phẩm mới 100%, nguyên seal</li>
                    <li>✔ Bảo hành chính hãng 12 tháng</li>
                    <li>✔ Đổi trả trong 7 ngày nếu lỗi</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="mt-5">
        <h4 class="mb-3">Mô tả chi tiết</h4>
        <div class="description border rounded p-4 bg-light">
            <?= nl2br(htmlspecialchars($product['content'] ?? '')) ?>
        </div>
    </div>

    <!-- REVIEWS -->
    <div class="mt-5">
        <h3 class="mb-4">Đánh giá sản phẩm</h3>
        <?php if (!empty($reviews)): ?>
            <p>⭐ Đánh giá trung bình: <strong><?= htmlspecialchars($averageRating ?? '0') ?></strong>/5 (<?= count($reviews) ?> lượt đánh giá)</p>
            <?php foreach ($reviews as $r): ?>
                <div class="border rounded p-3 mb-3 bg-white">
                    <div class="fw-bold mb-1"><?= htmlspecialchars($r['full_name'] ?? 'Khách hàng') ?></div>
                    <div class="text-warning">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi <?= $i <= (int)($r['rating'] ?? 0) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($r['comment'] ?? '')) ?></p>
                    <small class="text-muted"><?= htmlspecialchars($r['created_at'] ?? '') ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">Chưa có đánh giá nào.</p>
        <?php endif; ?>
    </div>

    <!-- SUBMIT REVIEW -->
    <div class="mt-5">
        <h4 class="mb-3">Gửi đánh giá</h4>
        <?php if (!empty($_SESSION['user'])): ?>
            <form method="post" action="<?= ROOT_URL ?>?ctl=review-store">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id'] ?? '') ?>">
                <div class="mb-3">
                    <label class="form-label">Chấm sao:</label>
                    <select name="rating" class="form-select w-25" required>
                        <option value="">-- Chọn số sao --</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>"><?= $i ?> sao</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bình luận:</label>
                    <textarea name="comment" rows="4" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-chat-square-text"></i> Gửi đánh giá
                </button>
            </form>
        <?php else: ?>
            <p class="text-muted">Vui lòng <a href="<?= ROOT_URL ?>?ctl=login">đăng nhập</a> để đánh giá sản phẩm.</p>
        <?php endif; ?>
    </div>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>

<script>
    function selectImage(imgEl) {
        document.getElementById('main-img').src = imgEl.src;
        document.querySelectorAll('.thumb-img').forEach(el => el.classList.remove('active'));
        imgEl.classList.add('active');
    }
</script>