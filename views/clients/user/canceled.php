<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="container mt-5">
    <h3 class="mb-4 text-danger">❌ Đơn hàng đã hủy</h3>
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-danger text-white">
            <tr>
                <th>Mã đơn</th>
                <th>Ngày hủy</th>
                <th>Tổng tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    <td><?= number_format($order['total_price'], 0, ',', '.') ?>đ</td>
                    <td>
                        <a href="<?= ROOT_URL . '?ctl=order-tracking&id=' . $order['id'] ?>" class="btn btn-sm btn-outline-info">Xem tiến trình</a>
                        <a href="<?= ROOT_URL . '?ctl=order-reset&id=' . $order['id'] ?>" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Đặt lại đơn hàng này?')">Đặt lại</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= ROOT_URL . '?ctl=order-history' ?>" class="btn btn-secondary mt-3">← Quay lại lịch sử đơn hàng</a>
</div>
<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>

