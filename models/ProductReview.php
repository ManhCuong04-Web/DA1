<?php
require_once __DIR__ . '/BaseModel.php';

class ProductReview extends BaseModel
{
    protected $table = 'product_reviews';

    public function getAll()
    {
        $sql = "SELECT pr.*, u.full_name, p.name AS product_name
            FROM product_reviews pr
            JOIN users u ON pr.user_id = u.id
            JOIN products p ON pr.product_id = p.id
            ORDER BY pr.created_at DESC";
        return $this->queryAll($sql);
    }

    // Thêm đánh giá mới
    public function create($data)
    {
        $sql = "INSERT INTO product_reviews (product_id, user_id, rating, comment) 
                VALUES (?, ?, ?, ?)";
        return $this->query($sql, [
            $data['product_id'],
            $data['user_id'],
            $data['rating'],
            $data['comment']
        ]);
    }

    // Lấy tất cả đánh giá theo sản phẩm
    public function getByProductId($productId)
    {
        $sql = "SELECT pr.*, u.full_name 
            FROM product_reviews pr
            JOIN users u ON pr.user_id = u.id
            WHERE pr.product_id = ? AND pr.is_approved = 1
            ORDER BY pr.created_at DESC";
        return $this->queryAll($sql, [$productId]);
    }

    // Tính trung bình số sao đánh giá theo sản phẩm
    public function averageRating($productId)
    {
        $sql = "SELECT AVG(rating) as avg_rating 
                FROM product_reviews 
                WHERE product_id = ?";
        $result = $this->queryOne($sql, [$productId]);
        return round($result['avg_rating'] ?? 0, 1);
    }
    // kiểm tra xem user đã đánh giá sp chưa
    public function hasUserReviewed($productId, $userId)
    {
        $sql = "SELECT COUNT(*) as total FROM product_reviews WHERE product_id = ? AND user_id = ?";
        $result = $this->queryOne($sql, [$productId, $userId]);
        return $result['total'] > 0;
    }
    //hàm cho admin xét duyệt
    public function approveReview($id)
    {
        $sql = "UPDATE product_reviews SET is_approved = 1 WHERE id = ?";
        return $this->query($sql, [$id]);
    }
    //
    //Thêm hàm cảnh cáo user
    public function warnUser($reviewId)
    {
        $sql = "UPDATE product_reviews SET is_warned = 1 WHERE id = ?";
        return $this->query($sql, [$reviewId]);
    }
    // lấy id 
    public function getById($id)
{
    $sql = "SELECT * FROM product_reviews WHERE id = :id";
    return $this->queryOne($sql, [':id' => $id]);
}
}
