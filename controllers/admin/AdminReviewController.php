<?php
// require_once __DIR__ . '/../models/ProductReview.php';
// require_once __DIR__ . '/../models/User.php';
// require_once __DIR__ . '/../models/ProductReview.php';
require_once __DIR__ . '/../../models/Warning.php';
class AdminReviewController
{
    public function index()
    {
        $reviews = (new ProductReview())->getAll(); // bạn cần tạo getAll()
        return view('admin.review.list', compact('reviews'));
    }

    public function approve()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            (new ProductReview())->approveReview($id);
        }
        header("Location: " . ADMIN_URL . "?ctl=admin-review");
        exit;
    }

public function warn()
{
    $id = $_GET['id'] ?? null;

    if ($id) {
        $reviewModel = new ProductReview();
        $review = $reviewModel->getById($id); // bạn cần có hàm getById() trong model ProductReview

        if ($review && !$review['is_warned']) {
            // Cập nhật cờ cảnh cáo
            $reviewModel->warnUser($id);

            // Gửi cảnh cáo
            $warningModel = new Warning();
            $message = "Bạn đã bị cảnh cáo vì bình luận không phù hợp: " . $review['comment'];
            $warningModel->create($review['user_id'], $message);
        }
    }

    header("Location: " . ADMIN_URL . "?ctl=admin-review");
    exit;
}

}

