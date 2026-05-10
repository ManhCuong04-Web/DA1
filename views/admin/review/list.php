<?php include_once ROOT_DIR . "views/admin/header.php" ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
<h2>Quản lý đánh giá</h2>
<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Sản phẩm</th>
            <th>Người dùng</th>
            <th>Số sao</th>
            <th>Bình luận</th>
            <th>Duyệt</th>
            <th>Cảnh cáo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reviews as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['product_name']) ?></td>
                <td><?= htmlspecialchars($r['full_name']) ?></td>
                <td><?= $r['rating'] ?> ⭐</td>
                <td><?= htmlspecialchars($r['comment']) ?></td>
                <td>
                    <?php if (!$r['is_approved']): ?>
                        <a href="<?= ADMIN_URL . '?ctl=admin-review-approve&id=' . $r['id'] ?>" class="btn btn-success btn-sm">Duyệt</a>
                    <?php else: ?>
                        <span class="text-success">✔ Đã duyệt</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!$r['is_warned']): ?>
                        <a href="<?= ADMIN_URL . '?ctl=admin-review-warn&id='. $r['id'] ?>" class="btn btn-warning btn-sm">Cảnh cáo</a>
                    <?php else: ?>
                       
                        <span class="text-danger">⚠ Đã cảnh cáo</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include_once ROOT_DIR . "views/admin/footer.php" ?>