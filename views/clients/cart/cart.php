<?php


// Lấy giỏ hàng từ session
$carts = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        $qty = max(1, (int)$qty);
        if (isset($carts[$id])) {
            $product = (new Product)->findById($id);
            $stock = $product['quantity'] ?? 0;
            $carts[$id]['quantity'] = min($qty, $stock);
        }
    }
    $_SESSION['cart'] = $carts;
    header("Location: " . ROOT_URL . "?ctl=view-cart");
    exit;
}

include_once ROOT_DIR . "views/clients/header.php";

// Tính tổng giá trị giỏ hàng
$sumPrice = 0;
foreach ($carts as $id => $cart) {
    $sumPrice += $cart['price'] * $cart['quantity'];
}
?>

<div class="container py-5">
    <h2 class="text-center mb-4">Giỏ hàng của bạn</h2>

    <?php if (!empty($carts)) : ?>
        <form method="post">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($carts as $id => $cart) :
                            $product = (new Product())->findById($id);
                            $stockQuantity = $product['quantity'] ?? 0;
                        ?>
                            <tr>
                                <th scope="row"><?= htmlspecialchars($id) ?></th>
                                <td>
                                    <img src="<?= htmlspecialchars($cart['image']) ?>" alt="<?= htmlspecialchars($cart['name']) ?>" class="img-thumbnail" style="width: 80px;">
                                </td>
                                <td><?= htmlspecialchars($cart['name']) ?></td>
                                <td><?= number_format($cart['price']) ?> VNĐ</td>
                                <td>
                                    <input type="number"
                                        name="quantity[<?= $id ?>]"
                                        class="form-control"
                                        value="<?= $cart['quantity'] ?>"
                                        min="1"
                                        max="<?= $stockQuantity ?>"
                                        style="width: 80px; margin: auto;">
                                </td>
                                <td><?= number_format($cart['price'] * $cart['quantity']) ?> VNĐ</td>
                                <td>
                                    <a href="<?= ROOT_URL . '?ctl=delete-cart&id=' . $id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                        <i class="bi bi-trash"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Tổng tiền:</td>
                            <td colspan="2" class="fw-bold text-danger"><?= number_format($sumPrice) ?> VNĐ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="<?= ROOT_URL ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle"></i> Tiếp tục mua sắm
                </a>
                <div>
                    <button type="submit" name="update_cart" class="btn btn-warning">
                        <i class="bi bi-arrow-repeat"></i> Cập nhật giỏ hàng
                    </button>
                    <a href="<?= ROOT_URL . '?ctl=view-checkout' ?>" class="btn btn-success">
                        <i class="bi bi-credit-card"></i> Tiến hành thanh toán
                    </a>
                </div>
            </div>
        </form>
    <?php else : ?>
        <div class="alert alert-info text-center">Giỏ hàng trống</div>
    <?php endif; ?>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>