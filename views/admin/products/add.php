<?php include ROOT_DIR . "views/admin/header.php"; ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Thêm sản phẩm</h1>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-body">

        <!-- Hiển thị thông báo lỗi -->
        <?php if (!empty($_SESSION['error'])): ?>
          <div class="alert alert-danger">
            <?= $_SESSION['error']; ?>
          </div>
          <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="<?= ADMIN_URL . '?ctl=storesp' ?>" method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="">Tên sản phẩm <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control"
              value="<?= $_SESSION['old']['name'] ?? '' ?>" required>
          </div>

          <div class="mb-3">
            <label for="">Danh mục <span class="text-danger">*</span></label>
            <select name="category_id" class="form-control" required>
              <?php foreach ($categories as $cate) : ?>
                <option value="<?= $cate['id'] ?>"
                  <?= (($_SESSION['old']['category_id'] ?? '') == $cate['id']) ? 'selected' : '' ?>>
                  <?= $cate['cate_name'] ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="">Hình ảnh đại diện</label>
            <input type="file" name="image" class="form-control">
          </div>

          <div class="mb-3">
            <label for="">Album ảnh (có thể chọn nhiều)</label>
            <input type="file" name="album[]" class="form-control" multiple>
            <small class="text-muted">Bạn có thể chọn nhiều ảnh cho album sản phẩm.</small>
          </div>

          <div class="mb-3">
            <label for="">Giá <span class="text-danger">*</span></label>
            <input type="number" name="price" class="form-control" step="0.01"
              value="<?= $_SESSION['old']['price'] ?? '' ?>" required>
          </div>

          <div class="mb-3">
            <label for="">Trạng thái kinh doanh</label><br>
            <input type="radio" name="status" value="1"
              <?= (($_SESSION['old']['status'] ?? '1') == '1') ? 'checked' : '' ?>> Đang kinh doanh
            <input type="radio" name="status" value="0"
              <?= (($_SESSION['old']['status'] ?? '') == '0') ? 'checked' : '' ?>> Ngừng kinh doanh
          </div>

          <div class="mb-3">
            <label for="">Số lượng <span class="text-danger">*</span></label>
            <input type="number" name="quantity" class="form-control" min="0"
              value="<?= $_SESSION['old']['quantity'] ?? '' ?>" required>
          </div>

          <div class="mb-3">
            <label for="">Chi tiết nội dung <span class="text-danger">*</span></label>
            <textarea name="content" rows="6" class="form-control" required><?= $_SESSION['old']['content'] ?? '' ?></textarea>
          </div>

          <div class="mb-3">
            <button type="submit" class="btn btn-primary">Thêm mới</button>
          </div>
        </form>

        <?php unset($_SESSION['old']); ?>

      </div>
    </div>
  </section>
</div>

<?php include ROOT_DIR . "views/admin/footer.php"; ?>