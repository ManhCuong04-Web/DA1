<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<?php
$statusLabels = [
    0 => ['Chờ xử lý', 'bg-warning'],
    1 => ['Đã xử lý', 'bg-primary'],
    2 => ['Đang vận chuyển', 'bg-info'],
    3 => ['Đã giao hàng', 'bg-success'],
    4 => ['Đã hủy', 'bg-danger']
];
?>

<div class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1">
        <div class="container mt-5">
            <h3 class="mb-3">🧾 Lịch sử đơn hàng</h3>

            <div class="mb-3">
                <a href="<?= ROOT_URL . '?ctl=orders-delivered' ?>" class="btn btn-outline-success btn-sm">Đã nhận</a>
                <a href="<?= ROOT_URL . '?ctl=orders-canceled' ?>" class="btn btn-outline-danger btn-sm">Đã hủy</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover rounded-4 overflow-hidden shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $shippingFee = 30000;
                        foreach ($orders as $order):
                            $status = $order['status'];
                            $subtotal = $order['total_price'];
                            $tax = $subtotal * 0.1;
                            $grandTotal = $subtotal + $tax + $shippingFee;
                        ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <div>Tạm tính: <?= number_format($subtotal, 0, ',', '.') ?>đ</div>
                                    <div>Thuế (10%): <?= number_format($tax, 0, ',', '.') ?>đ</div>
                                    <div>Phí ship: <?= number_format($shippingFee, 0, ',', '.') ?>đ</div>
                                    <div class="fw-bold text-danger">Tổng: <?= number_format($grandTotal, 0, ',', '.') ?>đ</div>
                                </td>
                                <td>
                                    <span class="badge <?= $statusLabels[$status][1] ?? 'bg-secondary' ?> px-3 py-2">
                                        <?= $statusLabels[$status][0] ?? 'Không xác định' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= ROOT_URL . '?ctl=order-tracking&id=' . $order['id'] ?>" class="btn btn-sm btn-outline-info">Xem tiến trình</a>

                                    <?php if ($status != 3 && $status != 4 && $status != 2): ?>
                                        <a href="<?= ROOT_URL . '?ctl=cancel-order&id=' . $order['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');" class="btn btn-sm btn-outline-danger">Hủy</a>
                                    <?php endif; ?>

                                    <?php if ($status == 4): ?>
                                        <a href="<?= ROOT_URL . '?ctl=order-reset&id=' . $order['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn đặt lại đơn hàng này không?');" class="btn btn-sm btn-outline-secondary">Đặt lại</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>
