<?php
require_once ROOT_DIR . 'models/BaseModel.php';

class OrderModel extends BaseModel {
    protected $table = 'orders';

    public function getOrderById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        return $this->queryOne($sql, [$id]);
    }

    // TÍNH LẠI TỔNG TIỀN TỪ CHI TIẾT ĐƠN HÀNG (bảng order_details)
    public function calcTotalFromDetails($order_id) {
        $sql = "SELECT COALESCE(SUM(quantity * price),0) AS total
                FROM order_details
                WHERE order_id = ?";
        $row = $this->queryOne($sql, [$order_id]);
        return (int) round((float)($row['total'] ?? 0));
    }
}

// Lấy order_id từ URL
$order_id = $_GET['order_id'] ?? null;
if (!$order_id || !is_numeric($order_id)) {
    die("Không tìm thấy đơn hàng hợp lệ");
}

// Lấy thông tin đơn hàng
$orderModel = new OrderModel();
$order = $orderModel->getOrderById($order_id);
if (!$order) {
    die("Đơn hàng không tồn tại");
}

// LẤY TỔNG TIỀN: dùng total_price, fallback tính từ order_details
$subtotal = (int) round((float)($order['total_price'] ?? 0));
if ($subtotal <= 0) {
    $subtotal = $orderModel->calcTotalFromDetails($order_id);
}

// Thuế và phí ship
$tax = $subtotal * 0.1; // 10%
$shippingFee = 30000;   // 30k

// Tổng thanh toán cuối cùng
$total_payment = $subtotal + $tax + $shippingFee;

// Cấu hình thông tin ngân hàng (mã VietQR phải viết tắt, không có khoảng trắng)
$bank_code      = "MB";                // MB Bank
$account_number = "2406200524062";
$account_name   = "PHAM VAN MANH";

// Tạo link QR VietQR
$qr_url = "https://img.vietqr.io/image/{$bank_code}-{$account_number}-compact2.png"
        . "?amount={$total_payment}"
        . "&addInfo=ORDER{$order_id}"
        . "&accountName=" . urlencode($account_name);
?>

<?php include_once ROOT_DIR . "views/clients/header.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán đơn hàng #<?= htmlspecialchars($order_id) ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); text-align: center; }
        h2 { margin-bottom: 20px; color: #333; }
        img { max-width: 250px; margin: 15px auto; display: block; }
        .info { font-size: 16px; margin-top: 10px; text-align: left; }
        .info p { margin: 8px 0; }
        .highlight { font-weight: bold; color: #d33; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Quét mã để thanh toán</h2>
        <div class="info">
            <p>Ngân hàng: <strong><?= htmlspecialchars($bank_code) ?></strong></p>
            <p>Số tài khoản: <strong><?= htmlspecialchars($account_number) ?></strong></p>
            <p>Tên tài khoản: <strong><?= htmlspecialchars($account_name) ?></strong></p>
            <p>Tạm tính: <?= number_format($subtotal, 0, ',', '.') ?> đ</p>
            <p>Thuế (10%): <?= number_format($tax, 0, ',', '.') ?> đ</p>
            <p>Phí ship: <?= number_format($shippingFee, 0, ',', '.') ?> đ</p>
            <p>Số tiền cần thanh toán: <span class="highlight"><?= number_format($total_payment, 0, ',', '.') ?> đ</span></p>
            <p>Nội dung chuyển khoản: <span class="highlight">ORDER<?= htmlspecialchars($order_id) ?></span></p>
        </div>
        <img src="<?= htmlspecialchars($qr_url) ?>" alt="QR Code thanh toán">
    </div>
</body>
</html>
<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>
