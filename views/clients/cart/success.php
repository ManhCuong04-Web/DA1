<?php include_once ROOT_DIR . "views/clients/header.php"; ?>


<div class="container mt-5">
    <div class="alert alert-success text-center p-5 rounded shadow">
        <h2><i class="bi bi-check-circle-fill"></i> Đặt hàng thành công!</h2>
        <p class="mt-3">Cảm ơn bạn đã mua hàng. Chúng tôi sẽ liên hệ để xác nhận đơn hàng sớm nhất có thể.</p>
        
        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="<?= ROOT_URL ?>" class="btn btn-primary">
                <i class="bi bi-house-door-fill"></i> Về trang chủ
            </a>
            <a href="<?= ROOT_URL ?>?ctl=order-history" class="btn btn-outline-secondary">
                <i class="bi bi-bag-check-fill"></i> Xem lịch sử mua hàng
            </a>
        </div>
    </div>
</div>
