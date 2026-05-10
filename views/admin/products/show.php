<?php include_once ROOT_DIR . "views/admin/header.php"; ?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1 class="mb-2">Chi tiết sản phẩm</h1>
      <a href="<?= ADMIN_URL . '?ctl=listsp' ?>" class="btn btn-secondary btn-sm">← Quay lại danh sách</a>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="row">
            <!-- Ảnh đại diện bên trái -->
            <div class="col-md-4">
              <img src="<?= ROOT_URL . $product['image'] ?>" class="img-fluid rounded border shadow-sm" alt="Ảnh đại diện sản phẩm">
            </div>

            <!-- Thông tin sản phẩm bên phải -->
            <div class="col-md-8">
              <table class="table table-bordered">
                <tr>
                  <th>Tên sản phẩm</th>
                  <td><?= $product['name'] ?></td>
                </tr>
                <tr>
                  <th>Danh mục</th>
                  <td><?= $product['cate_name'] ?></td>
                </tr>
                <tr>
                  <th>Giá</th>
                  <td><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</td>
                </tr>
                <tr>
                  <th>Trạng thái</th>
                  <td>
                    <span class="badge <?= $product['status'] == 1 ? 'bg-success' : 'bg-danger' ?>">
                      <?= $product['status'] == 1 ? 'Đang kinh doanh' : 'Ngừng kinh doanh' ?>
                    </span>
                  </td>
                </tr>
                <tr>
                  <th>Số lượng</th>
                  <td><?= $product['quantity'] ?></td>
                </tr>
                <tr>
                  <th>Nội dung chi tiết</th>
                  <td><?= nl2br($product['content']) ?></td>
                </tr>
              </table>
            </div>
          </div>

          <!-- Album ảnh -->
          <hr>
          <h5 class="mt-4">Album ảnh sản phẩm</h5>
          <div class="row">
            <?php if (!empty($album)) : ?>
              <?php foreach ($album as $img) : ?>
                <div class="col-md-3 col-6 mb-4">
                  <div class="border rounded shadow-sm p-2 bg-white h-100">
                    <a href="<?= ROOT_URL . $img['image_path'] ?>" target="_blank">
                      <img src="<?= ROOT_URL . $img['image_path'] ?>" class="img-fluid rounded" alt="Ảnh phụ">
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else : ?>
              <div class="col-12">
                <p class="text-muted">Không có ảnh album nào.</p>
              </div>
            <?php endif; ?>
          </div>

          <!-- Nút hành động -->
          <div class="mt-4">
            <a href="<?= ADMIN_URL . '?ctl=editsp&id=' . $product['id'] ?>" class="btn btn-warning">
              <i class="fas fa-edit"></i> Sửa sản phẩm
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include ROOT_DIR . "views/admin/footer.php"; ?>
