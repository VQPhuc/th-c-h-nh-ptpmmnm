<?php
require_once('app/config/database.php');
require_once('app/helpers/SessionHelper.php');

class OrderController
{
    private $db;

    // Nhãn tiếng Việt cho từng trạng thái
    public static $statusLabels = [
        'pending'   => '⏳ Chờ xác nhận',
        'confirmed' => '✅ Đã xác nhận',
        'shipping'  => '🚚 Đang giao hàng',
        'delivered' => '📦 Đã giao hàng',
        'cancelled' => '❌ Đã hủy',
    ];

    public static $statusColors = [
        'pending'   => 'warning',
        'confirmed' => 'info',
        'shipping'  => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger',
    ];

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    // ─────────────────────────────────────────────
    // NGƯỜI DÙNG: xem đơn hàng của mình
    // ─────────────────────────────────────────────
    public function myOrders()
    {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        // Lấy account_id từ username trong session
        $stmt = $this->db->prepare("SELECT id FROM account WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $_SESSION['username']]);
        $account = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$account) {
            echo "Không tìm thấy tài khoản.";
            return;
        }

        $stmt = $this->db->prepare(
            "SELECT * FROM orders WHERE account_id = :aid ORDER BY created_at DESC"
        );
        $stmt->execute([':aid' => $account->id]);
        $orders = $stmt->fetchAll(PDO::FETCH_OBJ);

        $statusLabels = self::$statusLabels;
        $statusColors = self::$statusColors;
        include 'app/views/order/myOrders.php';
    }

    // ─────────────────────────────────────────────
    // NGƯỜI DÙNG: xem chi tiết 1 đơn hàng
    // ─────────────────────────────────────────────
    public function detail($orderId)
    {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        // Lấy account_id
        $stmt = $this->db->prepare("SELECT id FROM account WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $_SESSION['username']]);
        $account = $stmt->fetch(PDO::FETCH_OBJ);

        // Lấy đơn hàng – admin xem được tất, user chỉ xem của mình
        if (SessionHelper::isAdmin()) {
            $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = :id");
            $stmt->execute([':id' => $orderId]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT * FROM orders WHERE id = :id AND account_id = :aid"
            );
            $stmt->execute([':id' => $orderId, ':aid' => $account->id]);
        }
        $order = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$order) {
            echo "<div class='container mt-4'><div class='alert alert-danger'>Không tìm thấy đơn hàng.</div></div>";
            return;
        }

        // Lấy chi tiết sản phẩm trong đơn
        $stmt = $this->db->prepare(
            "SELECT od.*, p.name AS product_name, p.image
             FROM order_details od
             LEFT JOIN product p ON od.product_id = p.id
             WHERE od.order_id = :oid"
        );
        $stmt->execute([':oid' => $orderId]);
        $items = $stmt->fetchAll(PDO::FETCH_OBJ);

        $statusLabels = self::$statusLabels;
        $statusColors = self::$statusColors;
        include 'app/views/order/detail.php';
    }

    // ─────────────────────────────────────────────
    // ADMIN: xem tất cả đơn hàng
    // ─────────────────────────────────────────────
    public function allOrders()
    {
        if (!SessionHelper::isAdmin()) {
            echo "<div class='container mt-4'><div class='alert alert-danger'>🚫 Không có quyền truy cập.</div></div>";
            exit;
        }

        $stmt = $this->db->prepare(
            "SELECT o.*, a.username
             FROM orders o
             LEFT JOIN account a ON o.account_id = a.id
             ORDER BY o.created_at DESC"
        );
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_OBJ);

        $statusLabels = self::$statusLabels;
        $statusColors = self::$statusColors;
        include 'app/views/order/allOrders.php';
    }

    // ─────────────────────────────────────────────
    // ADMIN: cập nhật trạng thái đơn hàng
    // ─────────────────────────────────────────────
    public function updateStatus($orderId)
    {
        if (!SessionHelper::isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền']);
            exit;
        }

        $newStatus = $_POST['status'] ?? '';
        $allowed   = array_keys(self::$statusLabels);

        if (!in_array($newStatus, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Trạng thái không hợp lệ']);
            exit;
        }

        $stmt = $this->db->prepare("UPDATE orders SET status = :s WHERE id = :id");
        $ok   = $stmt->execute([':s' => $newStatus, ':id' => $orderId]);

        header('Location: /webbanhang/Order/allOrders');
        exit;
    }
}
?>
