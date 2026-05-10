<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<?php
$user = $_SESSION['user'] ?? null;
$carts = $_SESSION['cart'] ?? [];
$sumPrice = 0;
foreach ($carts as $item) {
    $sumPrice += $item['price'] * $item['quantity'];
}
$tax = $sumPrice * 0.10;         
$shipping_fee = 30000;          
$total_payment = $sumPrice + $tax + $shipping_fee;
?>

<?php
$order_id = rand(1000,9999); // Thay bằng ID đơn hàng thật từ DB
$bank_code = "MB Bank"; // Mã ngân hàng
$account_number = "246200524052"; // Số tài khoản
$account_name = "PHAM VAN MANH"; // Tên tài khoản viết hoa không dấu
$qr_url = "https://img.vietqr.io/image/{$bank_code}-{$account_number}-compact2.png?amount={$total_payment}&addInfo=ORDER{$order_id}&accountName=" . urlencode($account_name);
?>  

<style>
    .checkout-container {
        background: #f8f9fa;
        padding: 20px 0;
    }
    .card {
        border-radius: 12px;
        overflow: hidden;
        border: none;
    }
    .card-header {
        font-weight: bold;
        font-size: 1.1rem;
    }
    .product-item img {
        border-radius: 8px;
        object-fit: cover;
    }
    .product-name {
        font-size: 0.95rem;
        font-weight: 600;
        color: #333;
    }
    .price {
        font-weight: bold;
        color: #dc3545;
    }
    .total-price {
        font-size: 1.3rem;
        font-weight: bold;
        color: #28a745;
    }
    .btn-custom {
        font-size: 1rem;
        padding: 10px 20px;
        border-radius: 8px;
    }
</style>

<div class="checkout-container">
    <div class="container">
        <h1 class="text-primary fw-bold mb-4">
            <i class="fas fa-shopping-cart"></i> Thanh toán đơn hàng
        </h1>

        <?php if ($user): ?>
        <form method="POST" action="<?= ROOT_URL ?>?ctl=checkout" class="row g-4">

            <!-- Thông tin người nhận -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-user"></i> Thông tin người nhận
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="receiver_name" class="form-control" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="receiver_phone" class="form-control" placeholder="0901234567" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ giao hàng</label>
                            <textarea name="receiver_address" class="form-control" rows="2" placeholder="Số nhà, đường, quận, thành phố" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phương thức thanh toán</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash_on_delivery">💵 Thanh toán khi nhận hàng</option>
                                <option value="bank_transfer">🏦 Chuyển khoản ngân hàng</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Giỏ hàng -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-list"></i> Giỏ hàng của bạn
                    </div>
                    <div class="card-body p-0">
                        <?php foreach ($carts as $item): ?>
                        <div class="d-flex align-items-center border-bottom p-3 product-item">
                            <img src="<?= htmlspecialchars($item['image'] ?? 'default.jpg') ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                 width="70" height="70" class="me-3 border">
                            <div class="flex-grow-1">
                                <div class="product-name"><?= htmlspecialchars($item['name']) ?></div>
                                <small class="text-muted">Số lượng: x<?= $item['quantity'] ?></small>
                            </div>
                            <div class="text-end">
                                <span class="price"><?= number_format($item['price'] * $item['quantity']) ?> đ</span>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Tổng kết -->
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tạm tính</span>
                                <span><?= number_format($sumPrice) ?> đ</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Thuế (10%)</span>
                                <span><?= number_format($tax) ?> đ</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Phí vận chuyển</span>
                                <span><?= number_format($shipping_fee) ?> đ</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between bg-light">
                                <span><strong>Tổng cộng</strong></span>
                                <span class="total-price"><?= number_format($total_payment) ?> đ</span>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer text-end bg-white">
                        <button type="submit" class="btn btn-success btn-lg btn-custom shadow-sm">
                            <i class="fas fa-check-circle"></i> Xác nhận thanh toán
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> Vui lòng
                <a href="<?= ROOT_URL ?>?ctl=login" class="fw-bold text-primary">đăng nhập</a> để thanh toán.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>
