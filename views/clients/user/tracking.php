<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<?php
// Mapping trạng thái sang chữ
$statusMap = [
    0 => 'Chờ xử lý',
    1 => 'Đã xử lý',
    2 => 'Đang vận chuyển',
    3 => 'Đã giao hàng',
    4 => 'Đã hủy',
];

// Tính phí vận chuyển & thuế
$shippingFee = 30000; // 30.000đ
$tax = $order['total_price'] * 0.1; // 10% VAT
$grandTotal = $order['total_price'] + $shippingFee + $tax;
?>

<div class="container mt-5">
    <h3>📦 Theo dõi đơn hàng #<?= $order['id'] ?></h3>

    <!-- Thông tin đơn hàng -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <ul class="list-unstyled mb-0">
                <li><strong>Người nhận:</strong> <?= htmlspecialchars($order['user_name'] ?? '') ?></li>
                <li><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['receiver_address']) ?></li>
                <li><strong>Điện thoại:</strong> <?= htmlspecialchars($order['receiver_phone']) ?></li>
                <li><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></li>
                <li><strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?></li>
                <li><strong>Tạm tính:</strong> <?= number_format($order['total_price'], 0, ',', '.') ?>đ</li>
                <li><strong>Phí vận chuyển:</strong> <?= number_format($shippingFee, 0, ',', '.') ?>đ</li>
                <li><strong>Thuế (10%):</strong> <?= number_format($tax, 0, ',', '.') ?>đ</li>
                <li class="fw-bold text-danger fs-5"><strong>Tổng thanh toán:</strong> <?= number_format($grandTotal, 0, ',', '.') ?>đ</li>
            </ul>
        </div>
    </div>

    <!-- Danh sách sản phẩm trong đơn -->
    <h5 class="mt-4">🛒 Sản phẩm trong đơn hàng</h5>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
               
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orderDetails)): ?>
                <?php foreach ($orderDetails as $item): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($item['image'] ?? 'default.jpg') ?>" width="60">
                        </td>
                        <td><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?></td>
                        <td><?= $item['quantity'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Không có sản phẩm nào trong đơn hàng này.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <!-- Lịch sử trạng thái -->
    <h5 class="mt-4">📈 Lịch sử trạng thái</h5>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Thời gian</th>
                <th>Trạng thái cũ</th>
                <th>Trạng thái mới</th>
                <th>Ghi chú</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $h) : ?>
                <tr>
                    <td><?= date('d/m/Y H:i:s', strtotime($h['changed_at'])) ?></td>
                    <td><?= $statusMap[$h['old_status']] ?? 'Không xác định' ?></td>
                    <td><?= $statusMap[$h['new_status']] ?? 'Không xác định' ?></td>
                    <td><?= htmlspecialchars($h['note']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= ROOT_URL . '?ctl=order-history' ?>" class="btn btn-secondary mt-3">← Quay lại lịch sử đơn hàng</a>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>