<?php include ROOT_DIR . "views/admin/header.php"; ?>

<div class="content-wrapper">
  <!-- Main content -->
  <section class="content-header">


    <section class="content">
      <div class="card">
        <div class="card-body">
          <!-- title row -->
          <div class="row">
            <div class="col-12">
              <h2 class="page-header">
                <i class="fas fa-globe"></i> Admin, 3DS Max.
                <small class="float-right">Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small>
              </h2>
            </div>
          </div>

          <!-- info row -->
          <div class="row invoice-info">
            <div class="col-sm-4 invoice-col">
              Từ
              <address>
                <strong>Admin, 3DS Max.</strong><br>
                Quản trị Shop<br>
                TP. Hà Nội, Việt Nam<br>
                Phone: (+84)832459331<br>
                Email: manhpvph53522@gmail.com
              </address>
            </div>

            <div class="col-sm-4 invoice-col">
              Đến
              <address>
                <strong><?= htmlspecialchars($order['receiver_name'] ?? '---') ?></strong><br>
                <?= htmlspecialchars($order['receiver_address'] ?? '---') ?><br>
                Phone: <?= htmlspecialchars($order['receiver_phone'] ?? '---') ?><br>

              </address>
            </div>

            <div class="col-sm-4 invoice-col">
              <b>Mã đơn hàng #<?= $order['id'] ?></b>
              <br>
              <b>Tài khoản:</b> <?= htmlspecialchars($order['user_name']) ?>
              <br>
              <b> Email:</b> <?= htmlspecialchars($order['user_email']) ?>

              <br>
              <?php
              $statusLabels = [
                0 => ['Chờ xử lý', 'bg-warning'],
                1 => ['Đã xử lý', 'bg-primary'],
                2 => ['Đang vận chuyển', 'bg-info'],
                3 => ['Đã giao hàng', 'bg-success'],
                4 => ['Đã hủy', 'bg-danger']
              ];
              $status = $order['status'];
              echo '<b>Trạng thái:</b> <span class="badge ' . ($statusLabels[$status][1] ?? 'bg-secondary') . '">' . ($statusLabels[$status][0] ?? 'Không xác định') . '</span>';
              ?>
            </div>
          </div>

          <div>

          </div>
          <!-- Table row -->
          <div class="row">
            <div class="col-12 table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $total = 0;
                  if (!empty($orderDetails)):
                    foreach ($orderDetails as $index => $item):
                      $subtotal = $item['price'] * $item['quantity'];
                      $total += $subtotal;
                  ?>
                      <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
                      </tr>
                    <?php
                    endforeach;
                  else:
                    ?>
                    <tr>
                      <td colspan="5">Không có sản phẩm nào trong đơn hàng.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Payment and Summary -->
          <div class="row">
            <div class="col-6">
              <p class="lead">Phương thức thanh toán:</p>
              <img src="../assets/dist/img/credit/visa.png" alt="Visa">
              <img src="../assets/dist/img/credit/mastercard.png" alt="Mastercard">
              <img src="../assets/dist/img/credit/american-express.png" alt="American Express">
              <img src="../assets/dist/img/credit/paypal2.png" alt="Paypal">

              <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                Đơn hàng được tạo tự động qua hệ thống quản lý bán hàng. Vui lòng kiểm tra kỹ thông tin khi xử lý.
              </p>
            </div>

            <div class="col-6">
              <p class="lead">Tổng kết đơn hàng</p>
              <div class="table-responsive">
                <table class="table">
                  <tr>
                    <th style="width:50%">Tạm tính:</th>
                    <td><?= number_format($total, 0, ',', '.') ?>đ</td>
                  </tr>
                  <tr>
                    <th>Thuế (10%)</th>
                    <td><?= number_format($total * 0.10, 0, ',', '.') ?>đ</td>
                  </tr>
                  <tr>
                    <th>Phí vận chuyển:</th>
                    <td>30,000đ</td>
                  </tr>
                  <tr>
                    <th>Tổng cộng:</th>
                    <td><strong><?= number_format($total * 1.10 + 30000, 0, ',', '.') ?>đ</strong></td>
                  </tr>
                </table>
                <!-- FORM CẬP NHẬT TRẠNG THÁI -->
                <?php
                $current = (int)$order['status'];
                ?>
                <?php if (!in_array($current, [3, 4])): ?>
                  <form method="POST" action="<?= ADMIN_URL . '?ctl=admin-orders-update-status' ?>" class="mt-3" onsubmit="return confirm('Bạn có chắc muốn cập nhật trạng thái đơn hàng?');">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <label>Đổi trạng thái đơn hàng:</label>
                    <select name="status" class="form-control w-25 d-inline-block">
                      <?php foreach ($statusLabels as $key => $label): ?>
                        <?php
                        // Chỉ cho chọn bước kế tiếp hoặc trạng thái hủy (4)
                        if (
                          ($key === $current + 1 && $current < 3) || // bước kế tiếp
                          ($key === 4 && $current < 4)               // cho phép hủy nếu chưa hủy
                        ):
                        ?>
                          <option value="<?= $key ?>">
                            <?= $label[0] ?>
                          </option>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-success ml-2">Cập nhật</button>
                  </form>
                <?php else: ?>
                  <div class="mt-3 text-muted fst-italic">
                    Không thể thay đổi trạng thái vì đơn hàng đã <?= $statusLabels[$current][0] ?>.
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </section>
</div>

<?php include ROOT_DIR . "views/admin/footer.php"; ?>