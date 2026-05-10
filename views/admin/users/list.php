<?php include_once ROOT_DIR . "views/admin/header.php" ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Quản lý người dùng</h1>
    </section>

    <section class="content">
        <div class="card shadow-sm">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Quyền</th>
                            <th>Trạng thái</th>
                            <th>Địa chỉ</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['id']) ?></td>
                                <td><?= htmlspecialchars($u['full_name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['phone']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'secondary' ?>">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['active'] == 1): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($u['address']) ?></td>
                                <td>
                                    <?php if ($u['role'] !== 'admin'): ?>
                                        <?php if ($u['active'] == 0): ?>
                                            <a href="index.php?ctl=unlockuser&id=<?= $u['id'] ?>"
                                               class="btn btn-sm btn-success"
                                               onclick="return confirm('Bạn chắc chắn muốn mở khóa người dùng này?')">
                                                Kích hoạt
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?ctl=lockuser&id=<?= $u['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Bạn chắc chắn muốn khóa người dùng này?')">
                                                Khóa
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <em>-</em>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?php include_once ROOT_DIR . "views/admin/footer.php" ?>
