<?php
// Model Category thao tác với bảng category
class Category extends BaseModel
{
    /**
     *  Phương thức all: lấy ra toàn bộ dữ liệu bảng categories
     */
    public function all()
    {
        $sql = "SELECT * FROM categories";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Phương thức create tạo mới dũ liệu
     * @data : là mảng sữ liệu cần thêm
     * 
     */
    public function create($data)
    {
        $sql = "INSERT INTO categories(cate_name) VALUES(:cate_name)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
    }
    /**
     * Phương thức update: cập nhật dữ liệu
     * @id là mã danh mục
     * @data ;à mảng dữ liệu
     * 
     */
    public function update($id, $data)
    {
        $sql = "UPDATE categories SET cate_name=:cate_name WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        // THÊM ID VÀO DATA     
        $data['id'] = $id;
        $stmt->execute($data);
    }

    /**
     * Phương thức find tìm danh mục theo ì
     * @id: mã danh mục cần tìm
     */
    public function find($id)
    {
        $sql = "SELECT * FROM categories WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Phương thức delete xóa dữ liệu
     * @id: mã danh mục cần xoÁ
     */
    public function delete($id)
    {
        $sql = "DELETE FROM categories WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public function getAll()
    {
        $sql = "SELECT * FROM categories";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}

