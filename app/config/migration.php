<?php
require_once 'app/config/database.php';

try {
    $db = (new Database())->getConnection();
    if (!$db) {
        die("Không thể kết nối cơ sở dữ liệu.");
    }
    
    // Kiểm tra các cột hiện tại của bảng account
    $stmt = $db->query("DESCRIBE account");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $alterQueries = [];
    
    if (!in_array('email', $columns)) {
        $alterQueries[] = "ADD COLUMN email VARCHAR(255) DEFAULT NULL";
    }
    if (!in_array('avatar', $columns)) {
        $alterQueries[] = "ADD COLUMN avatar VARCHAR(255) DEFAULT NULL";
    }
    if (!in_array('status', $columns)) {
        $alterQueries[] = "ADD COLUMN status ENUM('active', 'locked') DEFAULT 'active'";
    }
    if (!in_array('is_verified', $columns)) {
        $alterQueries[] = "ADD COLUMN is_verified TINYINT(1) DEFAULT 0";
    }
    if (!in_array('verification_code', $columns)) {
        $alterQueries[] = "ADD COLUMN verification_code VARCHAR(100) DEFAULT NULL";
    }
    if (!in_array('reset_token', $columns)) {
        $alterQueries[] = "ADD COLUMN reset_token VARCHAR(100) DEFAULT NULL";
    }
    if (!in_array('reset_token_expire', $columns)) {
        $alterQueries[] = "ADD COLUMN reset_token_expire DATETIME DEFAULT NULL";
    }
    if (!in_array('remember_token', $columns)) {
        $alterQueries[] = "ADD COLUMN remember_token VARCHAR(255) DEFAULT NULL";
    }

    // Nếu cần, thêm cột featured cho table product để đánh dấu sản phẩm nổi bật
    $stmt2 = $db->query("DESCRIBE product");
    $productColumns = $stmt2->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('featured', $productColumns)) {
        $db->exec("ALTER TABLE product ADD COLUMN featured TINYINT(1) DEFAULT 0");
        echo "Đã thêm cột featured vào table product.\n";
    }
    
    if (count($alterQueries) > 0) {
        $sql = "ALTER TABLE account " . implode(", ", $alterQueries);
        $db->exec($sql);
        echo "Cập nhật Database thành công! Đã thêm " . count($alterQueries) . " cột mới.\n";
    } else {
        echo "Database đã được cập nhật đầy đủ, không cần thay đổi.\n";
    }
} catch (Exception $e) {
    echo "Lỗi khi chạy migration: " . $e->getMessage() . "\n";
}
?>
