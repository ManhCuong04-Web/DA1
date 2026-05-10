<?php include_once ROOT_DIR . "views/admin/header.php" ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Quản lý Danh mục</h1>
    </section>

                <!-- Nút Create đặt ngoài bảng -->
            <div class="mb-2">
                <a href="<?= ADMIN_URL . '?ctl=adddm' ?>" class="btn btn-primary">Create</a>
            </div>


    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Danh sách danh mục</h3>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Danh mục </th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="3" class="text-center">Không có danh mục nào.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cate): ?>
                                <tr>
                                    <th scope="row"><?= htmlspecialchars($cate['id']) ?></th>
                                    <td><?= htmlspecialchars($cate['cate_name']) ?></td>
                                    <td>
                                        <a href="<?= ADMIN_URL . '?ctl=editdm&id=' . $cate['id'] ?>" class="btn btn-primary btn-sm">Sửa</a>
                                        <a href="<?= ADMIN_URL . '?ctl=deletedm&id=' . $cate['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa không?')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?php include_once ROOT_DIR . "views/admin/footer.php" ?>