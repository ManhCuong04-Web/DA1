 <?php

require_once __DIR__ . '/../models/ProductReview.php';
require_once __DIR__ . '/../models/Product.php';

class ReviewController
{
    // Xử lý lưu bình luận
    public function store()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: " . ROOT_URL . "?ctl=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            $productId = $_POST['product_id'] ?? null;
            $rating = $_POST['rating'] ?? null;
            $comment = $_POST['comment'] ?? '';

            if ($productId && $rating >= 1 && $rating <= 5) {
                $reviewModel = new ProductReview();
                $reviewModel->create([
                    'product_id' => $productId,
                    'user_id' => $userId,
                    'rating' => $rating,
                    'comment' => $comment
                ]);
            }

            // Sau khi đánh giá xong, quay lại trang chi tiết sản phẩm
           header("Location: " . ROOT_URL . "?ctl=detail&id=" . $productId);
            exit;
        }
    }
}
