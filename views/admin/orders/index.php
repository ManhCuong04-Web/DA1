<?php include_once ROOT_DIR . "views/admin/header.php" ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Quản lý đơn hàng</h1>
    </section>

    <section class="content">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Danh sách đơn hàng</h3>
                <!-- Bộ lọc -->
                <form method="GET" action="" class="form-inline">
                    <input type="hidden" name="ctl" value="admin-orders">

                    <!-- Lọc theo ID đơn hàng -->
                    <div class="input-group me-2">
                        <input type="number" name="order_id" class="form-control"
                            placeholder="ID đơn hàng"
                            value="<?= htmlspecialchars($_GET['order_id'] ?? '') ?>" />
                    </div>

                    <div class="input-group me-2">
                        <select name="status" class="form-select">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="0" <?= (isset($_GET['status']) && $_GET['status'] == '0') ? 'selected' : '' ?>>Chờ xử lý</option>
                            <option value="1" <?= (isset($_GET['status']) && $_GET['status'] == '1') ? 'selected' : '' ?>>Đã xử lý</option>
                            <option value="2" <?= (isset($_GET['status']) && $_GET['status'] == '2') ? 'selected' : '' ?>>Đang vận chuyển</option>
                            <option value="3" <?= (isset($_GET['status']) && $_GET['status'] == '3') ? 'selected' : '' ?>>Đã giao hàng</option>
                            <option value="4" <?= (isset($_GET['status']) && $_GET['status'] == '4') ? 'selected' : '' ?>>Đã hủy</option>
                        </select>
                    </div>

                    <div class="input-group me-2">
                        <input type="date" name="created_at" class="form-control"
                            value="<?= htmlspecialchars($_GET['created_at'] ?? '') ?>" />
                    </div>

                    <div class="input-group">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter"></i> Lọc
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover text-nowrap">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Người đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)) : ?>
                            <tr>
                                <td colspan="6" class="text-center text-danger">Không có đơn hàng nào</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($orders as $order) : ?>
                                <tr>
                                    <td>#<?= $order['id'] ?></td>
                                    <td><?= htmlspecialchars($order['user_name']) ?></td>
                                    <td><?= number_format($order['total_price'], 0, ',', '.') ?>đ</td>
                                    <td>
                                        <?php
                                        $status_labels = [
                                            0 => '<span class="badge bg-warning">Chờ xử lý</span>',
                                            1 => '<span class="badge bg-info">Đã xử lý</span>',
                                            2 => '<span class="badge bg-success">Đang vận chuyển</span>',
                                            3 => '<span class="badge bg-primary">Đã giao hàng</span>',
                                            4 => '<span class="badge bg-danger">Đã hủy</span>',
                                        ];
                                        echo $status_labels[$order['status']] ?? '<span class="badge bg-secondary">Không xác định</span>';
                                        ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL . '?ctl=admin-orders-show&id=' . $order['id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Xem
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?php include ROOT_DIR . "views/admin/footer.php"; ?>