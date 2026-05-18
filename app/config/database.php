<?php
class Database {
    private $host = "localhost";
    private $db_name = "my_store";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "<div style='color:red;padding:20px;font-family:monospace;background:#1a1a2e;border:1px solid red;margin:20px;border-radius:8px;'>
                <strong>⚠️ Lỗi kết nối database:</strong><br>" . $exception->getMessage() . "
                <br><br>Hãy đảm bảo MySQL đang chạy và database 'my_store' đã được tạo.
            </div>";
            exit;
        }
        return $this->conn;
    }
}
