<?php include_once ROOT_DIR . "views/admin/header.php";

// Lấy dữ liệu lỗi và dữ liệu cũ nếu có
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Sửa sản phẩm</h1>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">

                <?php if (!empty($error)) : ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="<?= ADMIN_URL . '?ctl=updatesp' ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="<?= $old['name'] ?? $product['name'] ?>" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="">Danh mục</label>
                        <select name="category_id" class="form-control">
                            <?php foreach ($categories as $cate) : ?>
                                <option value="<?= $cate['id'] ?>" <?= ($old['category_id'] ?? $product['category_id']) == $cate['id'] ? 'selected' : '' ?>>
                                    <?= $cate['cate_name'] ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="">Hình ảnh đại diện</label><br>
                        <img src="<?= ROOT_URL . ($old['image'] ?? $product['image']) ?>" width="60" alt="Ảnh đại diện hiện tại">
                        <input type="file" name="image" class="form-control mt-2">
                        <input type="hidden" name="old_image" value="<?= $old['image'] ?? $product['image'] ?>">
                    </div>

                    <div class="mb-3">
                        <label>Album ảnh hiện tại:</label><br>
                        <?php if (!empty($images)): ?>
                            <?php foreach ($images as $img): ?>
                               <img src="<?= ROOT_URL . $img['image_path'] ?>" width="60" class="me-2 mb-2 border">
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Chưa có ảnh trong album.</p>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label>Thêm ảnh mới vào album (nhiều ảnh)</label>
                        <input type="file" name="album[]" class="form-control" multiple>
                        <small class="text-muted">Chọn nhiều ảnh nếu muốn cập nhật thêm.</small>
                    </div>

                    <div class="mb-3">
                        <label for="">Giá <span class="text-danger">*</span></label>
                        <input type="number" name="price" step="0.01" value="<?= $old['price'] ?? $product['price'] ?>" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="">Số lượng <span class="text-danger">*</span></label>
                        <textarea name="quantity" rows="4" class="form-control"><?= $old['quantity'] ?? $product['quantity'] ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="">Chi tiết nội dung <span class="text-danger">*</span></label>
                        <textarea name="content" rows="6" class="form-control"><?= $old['content'] ?? $product['content'] ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="">Trạng thái kinh doanh</label><br>
                        <?php $status = $old['status'] ?? $product['status']; ?>
                        <input type="radio" name="status" value="1" <?= $status == 1 ? 'checked' : '' ?>> Đang kinh doanh
                        <input type="radio" name="status" value="0" <?= $status == 0 ? 'checked' : '' ?>> Ngừng kinh doanh
                    </div>

                    <input type="hidden" name="id" value="<?= $product['id'] ?>">

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                    </div>
                </form>

            </div>
        </div>
    </section>
</div>
<?php include_once ROOT_DIR . "views/admin/footer.php"; ?>
