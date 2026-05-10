<?php
require_once __DIR__ . '/BaseModel.php';

class Product extends BaseModel
{

    protected $table = 'products';
    // Lấy tất cả sản phẩm kèm tên danh mục (Chỉ sản phẩm còn hoạt động)
    public function all()
    {
        $sql = "SELECT p.*, cate_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id
                WHERE p.status = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm theo danh mục
    // public function ListProductInCategory($id)
    // {
    //     $sql = "SELECT p.*, cate_name 
    //             FROM products p 
    //             JOIN categories c ON p.category_id = c.id 
    //             WHERE p.category_id = :id AND p.status = 1";
    //     $stmt = $this->conn->prepare($sql);
    //     $stmt->execute(['id' => $id]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function ListProductInCategory($category_id)
    {
        $sql = "SELECT p.*, c.cate_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = :category_id AND p.status = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['category_id' => $category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm
    public function create($data)
    {
        $sql = "INSERT INTO products (name, image, price, quantity, content, status, category_id) 
                VALUES (:name, :image, :price, :quantity, :content, :status, :category_id)";
        $stmt = $this->conn->prepare($sql);

        $params = [
            'name'        => $data['name'] ?? '',
            'image'       => $data['image'] ?? '',
            'price'       => isset($data['price']) ? (float)$data['price'] : 0,
            'quantity'    => isset($data['quantity']) ? (int)$data['quantity'] : 0,
            'content'     => $data['content'] ?? '',
            'status'      => isset($data['status']) ? (int)$data['status'] : 1, // Mặc định là 1 (hiển thị)
            'category_id' => $data['category_id'] ?? null
        ];

        $stmt->execute($params);
    }

    // Cập nhật sản phẩm
    public function update($id, $data)
    {
        $sql = "UPDATE products 
                SET name = :name,
                    image = :image,
                    price = :price,
                    quantity = :quantity,
                    content = :content,
                    status = :status,
                    category_id = :category_id
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        $params = [
            'id'          => $id,
            'name'        => $data['name'] ?? '',
            'image'       => $data['image'] ?? '',
            'price'       => isset($data['price']) ? (float)$data['price'] : 0,
            'quantity'    => isset($data['quantity']) ? (int)$data['quantity'] : 0,
            'content'     => $data['content'] ?? '',
            'status'      => isset($data['status']) ? (int)$data['status'] : 1,
            'category_id' => $data['category_id'] ?? null
        ];

        $stmt->execute($params);
    }

    // Xóa mềm sản phẩm (ẩn khỏi user, vẫn giữ trong DB)
    public function softDelete($id)
    {
        $sql = "UPDATE products SET status = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // Lấy sản phẩm theo ID (kể cả đã ẩn)
    public function findById($id)
    {
        $sql = "SELECT p.*, cate_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy tất cả sản phẩm không join
    public function getAll()
    {
        $sql = "SELECT * FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Giảm số lượng sản phẩm sau khi đặt hàng
    public function decreaseQuantity($productId, $quantityToDecrease)
    {
        $sql = "UPDATE products 
                SET quantity = quantity - :qty 
                WHERE id = :id AND quantity >= :qty";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id'  => $productId,
            'qty' => $quantityToDecrease
        ]);
    }

    // Thêm ảnh album
    public function addImage($productId, $imagePath)
    {
        $sql = "INSERT INTO product_images (product_id, image_path) VALUES (:product_id, :image_path)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'product_id' => $productId,
            'image_path' => $imagePath
        ]);
    }

    // Lấy ảnh album
    public function getImages($productId)
    {
        $sql = "SELECT * FROM product_images WHERE product_id = :product_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Xoá ảnh album
    public function deleteImages($productId)
    {
        $sql = "DELETE FROM product_images WHERE product_id = :product_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['product_id' => $productId]);
    }

    // Cập nhật số lượng trực tiếp
    public function updateQuantity($id, $newQuantity)
    {
        $sql = "UPDATE products SET quantity = :quantity WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':quantity' => $newQuantity,
            ':id' => $id
        ]);
    }

    // Đếm tổng số sản phẩm
    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM products";
        return $this->conn->query($sql)->fetchColumn();
    }

    // Lấy dữ liệu sp
    public function searchByKeyword($keyword)
    {
        $sql = "SELECT * FROM `{$this->table}`
                WHERE (`name` LIKE :kw OR `content` LIKE :kw)
                AND `status` = 1";
        $params = [
            ':kw' => '%' . $keyword . '%'
        ];

        return $this->queryAll($sql, $params);
    }

    // Lấy sản phẩm theo id danh mục

    public function getProductsByCategory($category_id)
    {
        $sql = "SELECT p.*, c.cate_name
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = :category_id AND p.status = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['category_id' => $category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
