<?php
include_once __DIR__ . '/../env.php';
// cls baseModel chứa thông tin kết nối
class BaseModel
{
    protected $pdo;
    // biến $conn chứa thông tin kết nối
    public $conn = null;

    protected $table = 'orders';
    //  hàm khởi tạo
    public function __construct()
    {
        try {
            $this->conn = new PDO("mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=utf8;port=" . PORT, USERNAME, PASSWORD);



            // quan trọng: cho PDO ném exception để dễ debug
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            echo "Lỗi kết nối csdl:" . $e->getMessage();
        }
    }
    public function queryAll($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function queryOne($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
    public function rawQuery($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
