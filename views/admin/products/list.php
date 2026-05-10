<?php include_once ROOT_DIR . "views/admin/header.php" ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Quản lý Sản phẩm</h1>
    </section>

    <?php if ($message != '') : ?>
        <div class="alert alert-success">
            <?= $message ?>
        </div>
    <?php endif ?>

    <!-- Nút Create đặt ngoài bảng -->
    <div class="mb-2">
        <a href="<?= ADMIN_URL . '?ctl=addsp' ?>" class="btn btn-primary">Create</a>
    </div>


    <section class="content">
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <thead>

                            <tr>
                                <th>#ID</th>
                                <th>Tên sản phẩm</th>
                                <th>Ảnh</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Chi tiết</th>
                                <th>Danh mục</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                    <tbody>
                        <?php foreach ($products as $pro): ?>
                            <tr>
                                <td><?= $pro['id'] ?></td>
                                <td><?= $pro['name'] ?></td>
                                <td><img src="<?= ROOT_URL . $pro['image'] ?>" width="60" alt=""></td>
                                <td><?= number_format($pro['price'], 0, ',', '.') ?>₫</td>
                                <td><?= $pro['quantity'] ?></td>
                                <td title="<?= htmlspecialchars($pro['content']) ?>">
                                    <?= mb_strimwidth(strip_tags($pro['content']), 0, 20, '...') ?>
                                </td>
                                <td><?= $pro['cate_name'] ?></td>
                                <td><?= $pro['status'] ? 'Đang kinh doanh' : 'Ngừng kinh doanh' ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= ADMIN_URL . '?ctl=showsp&id=' . $pro['id'] ?>"
                                            class="btn btn-info btn-sm" title="Xem">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= ADMIN_URL . '?ctl=editsp&id=' . $pro['id'] ?>"
                                            class="btn btn-warning btn-sm" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= ADMIN_URL . '?ctl=deletesp&id=' . $pro['id'] ?>"
                                            class="btn btn-danger btn-sm"
                                            title="Xóa"
                                            onclick="return confirm('Bạn có chắc muốn xoá?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>


<?php include_once ROOT_DIR . "views/admin/footer.php" ?>