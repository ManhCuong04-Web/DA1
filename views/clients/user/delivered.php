<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="container mt-5">
    <h3 class="mb-4">✅ Đơn hàng đã giao</h3>
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-success">
            <tr>
                <th>Mã đơn</th>
                <th>Ngày giao</th>
                <th>Tổng tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <?php
                    $vat = $order['total_price'] * 0.1; // 10% VAT
                    $shipping = 30000; // Phí vận chuyển cố định
                    $totalFinal = $order['total_price'] + $vat + $shipping;
                ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    <td>
                        <?= number_format($totalFinal, 0, ',', '.') ?>đ
                        <br>
                        <small class="text-muted">
                            (Gốc: <?= number_format($order['total_price'], 0, ',', '.') ?>đ + VAT 10% + Ship 30.000đ)
                        </small>
                    </td>
                    <td>
                        <a href="<?= ROOT_URL . '?ctl=order-tracking&id=' . $order['id'] ?>" class="btn btn-sm btn-outline-info">Xem tiến trình</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= ROOT_URL . '?ctl=order-history' ?>" class="btn btn-secondary mt-3">← Quay lại lịch sử đơn hàng</a>
</div>
<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>

