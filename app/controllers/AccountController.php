<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');
require_once('app/helpers/SessionHelper.php');
require_once('app/helpers/EmailHelper.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db           = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    private function getBaseUrl() {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host . '/webbanhang';
    }

    // Hiển thị form đăng ký
    public function register() {
        include_once 'app/views/account/register.php';
    }

    // Hiển thị form đăng nhập
    public function login() {
        include_once 'app/views/account/login.php';
    }

    // Xử lý đăng ký kèm xác thực email
    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username        = trim($_POST['username']        ?? '');
            $fullName        = trim($_POST['fullname']        ?? '');
            $email           = trim($_POST['email']           ?? '');
            $password        = $_POST['password']            ?? '';
            $confirmPassword = $_POST['confirmpassword']     ?? '';
            $role            = 'user';

            $errors = [];
            if (empty($username)) $errors['username']    = "Vui lòng nhập username!";
            if (empty($fullName)) $errors['fullname']    = "Vui lòng nhập họ tên!";
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Email không hợp lệ!";
            if (empty($password)) $errors['password']    = "Vui lòng nhập mật khẩu!";
            if ($password != $confirmPassword) $errors['confirmPass'] = "Mật khẩu xác nhận chưa khớp!";
            
            if ($this->accountModel->getAccountByUsername($username)) {
                $errors['account'] = "Tên đăng nhập này đã tồn tại!";
            }
            if ($this->accountModel->getAccountByEmail($email)) {
                $errors['email_exist'] = "Email này đã được sử dụng!";
            }

            if (count($errors) > 0) {
                include_once 'app/views/account/register.php';
            } else {
                $result = $this->accountModel->save($username, $fullName, $email, $password, $role);
                if ($result) {
                    $_SESSION['flash_success'] = "Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.";
                    header('Location: /webbanhang/account/login');
                    exit;
                } else {
                    $errors['db'] = "Có lỗi xảy ra khi lưu tài khoản.";
                    include_once 'app/views/account/register.php';
                }
            }
        }
    }

    // Xác thực tài khoản qua link code
    public function verify() {
        $code = $_GET['code'] ?? '';
        if (empty($code)) {
            $_SESSION['flash_error'] = "Mã xác thực không hợp lệ.";
            header('Location: /webbanhang/account/login');
            exit;
        }

        $account = $this->accountModel->getAccountByVerificationCode($code);
        if ($account) {
            $this->accountModel->verifyAccount($account->id);
            SessionHelper::start();
            // Đăng nhập tự động sau khi kích hoạt thành công
            $_SESSION['username'] = $account->username;
            $_SESSION['role']     = $account->role;
            $_SESSION['avatar']   = $account->avatar;
            $_SESSION['flash_success'] = "Kích hoạt tài khoản thành công! Bạn đã tự động đăng nhập.";
            header('Location: /webbanhang/Product');
        } else {
            $_SESSION['flash_error'] = "Mã xác thực không hợp lệ hoặc tài khoản đã được kích hoạt trước đó.";
            header('Location: /webbanhang/account/login');
        }
        exit;
    }

    // Xử lý đăng nhập
    public function checklogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username   = trim($_POST['username'] ?? '');
            $password   = $_POST['password'] ?? '';
            $rememberMe = isset($_POST['remember_me']);

            $account = $this->accountModel->getAccountByUsername($username);
            if ($account && password_verify($password, $account->password)) {
                
                // Kiểm tra tài khoản có bị khóa không
                if ($account->status === 'locked') {
                    $error = "🚫 Tài khoản của bạn đã bị khóa bởi Quản trị viên!";
                    include_once 'app/views/account/login.php';
                    exit;
                }

                SessionHelper::start();
                $_SESSION['username'] = $account->username;
                $_SESSION['role']     = $account->role;
                $_SESSION['avatar']   = $account->avatar;

                // Xử lý Remember Me (Ghi nhớ đăng nhập)
                if ($rememberMe) {
                    $rememberToken = bin2hex(random_bytes(24));
                    $this->accountModel->updateRememberToken($account->id, $rememberToken);
                    // Đặt cookie remember_me có hiệu lực trong 30 ngày
                    setcookie('remember_me', $account->username . ':' . $rememberToken, time() + 30 * 24 * 3600, '/');
                }

                $_SESSION['flash_success'] = "Chào mừng quay trở lại, " . htmlspecialchars($account->fullname) . "!";
                header('Location: /webbanhang/Product');
                exit;
            } else {
                $error = $account ? "Mật khẩu không đúng!" : "Tài khoản không tồn tại!";
                include_once 'app/views/account/login.php';
                exit;
            }
        }
    }

    // Gửi lại link kích hoạt
    public function resendVerification() {
        SessionHelper::start();
        $email = $_SESSION['unverified_email'] ?? '';
        $username = $_SESSION['unverified_username'] ?? '';
        
        if (empty($email) || empty($username)) {
            $_SESSION['flash_error'] = "Không tìm thấy thông tin tài khoản để gửi lại.";
            header('Location: /webbanhang/account/login');
            exit;
        }

        $account = $this->accountModel->getAccountByUsername($username);
        if ($account && $account->is_verified == 0) {
            $verificationCode = bin2hex(random_bytes(16));
            // Cập nhật mã mới
            $this->db->prepare("UPDATE account SET verification_code = ? WHERE id = ?")->execute([$verificationCode, $account->id]);
            
            $verifyLink = $this->getBaseUrl() . "/account/verify?code=" . $verificationCode;
            $emailBody = "
                <h3>Xin chào " . htmlspecialchars($account->fullname) . ",</h3>
                <p>Bạn đã yêu cầu gửi lại email kích hoạt tài khoản.</p>
                <p>Vui lòng click vào liên kết dưới đây để kích hoạt tài khoản:</p>
                <p><a href='" . $verifyLink . "' style='display:inline-block;background:#10b981;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;font-weight:bold;'>KÍCH HOẠT TÀI KHOẢN</a></p>
            ";
            EmailHelper::send($email, "Kích hoạt lại tài khoản của bạn", $emailBody);
            
            $_SESSION['flash_info'] = "Email kích hoạt mới đã được gửi đến " . htmlspecialchars($email);
        }
        header('Location: /webbanhang/account/login');
        exit;
    }

    // Đăng xuất
    public function logout() {
        SessionHelper::logout();
        header('Location: /webbanhang/Product');
        exit;
    }

    // ─────────────────────────────────────────────
    // HỒ SƠ CÁ NHÂN & CẬP NHẬT THÔNG TIN
    // ─────────────────────────────────────────────
    public function profile() {
        if (!SessionHelper::isLoggedIn()) {
            $_SESSION['flash_error'] = "Vui lòng đăng nhập để xem trang cá nhân.";
            header('Location: /webbanhang/account/login');
            exit;
        }

        $account = $this->accountModel->getAccountByUsername($_SESSION['username']);
        include_once 'app/views/account/profile.php';
    }

    // Cập nhật thông tin và ảnh đại diện
    public function updateProfile() {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $account = $this->accountModel->getAccountByUsername($_SESSION['username']);
            $fullname = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (empty($fullname) || empty($email)) {
                $_SESSION['flash_error'] = "Họ tên và Email không được để trống!";
                header('Location: /webbanhang/account/profile');
                exit;
            }

            $existingEmail = $this->accountModel->getAccountByEmail($email);
            if ($existingEmail && $existingEmail->id != $account->id) {
                $_SESSION['flash_error'] = "Email này đã được sử dụng bởi tài khoản khác!";
                header('Location: /webbanhang/account/profile');
                exit;
            }

            // Xử lý upload Avatar
            $avatarPath = null;
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
                try {
                    $avatarPath = $this->uploadAvatar($_FILES['avatar']);
                    // Xóa ảnh đại diện cũ nếu có và không phải mặc định
                    if (!empty($account->avatar) && file_exists($account->avatar)) {
                        unlink($account->avatar);
                    }
                } catch (Exception $e) {
                    $_SESSION['flash_error'] = "Lỗi tải ảnh đại diện: " . $e->getMessage();
                    header('Location: /webbanhang/account/profile');
                    exit;
                }
            }

            $ok = $this->accountModel->updateProfile($account->id, $fullname, $email, $avatarPath);
            if ($ok) {
                $_SESSION['flash_success'] = "Cập nhật hồ sơ cá nhân thành công!";
            } else {
                $_SESSION['flash_error'] = "Đã xảy ra lỗi khi lưu thông tin.";
            }
            header('Location: /webbanhang/account/profile');
            exit;
        }
    }

    // Thay đổi mật khẩu
    public function changePassword() {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /webbanhang/account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $account = $this->accountModel->getAccountByUsername($_SESSION['username']);

            if (!password_verify($oldPassword, $account->password)) {
                $_SESSION['flash_error'] = "Mật khẩu cũ không chính xác!";
                header('Location: /webbanhang/account/profile');
                exit;
            }

            if ($newPassword !== $confirmPassword) {
                $_SESSION['flash_error'] = "Mật khẩu mới xác nhận không khớp!";
                header('Location: /webbanhang/account/profile');
                exit;
            }

            if (strlen($newPassword) < 6) {
                $_SESSION['flash_error'] = "Mật khẩu mới phải có ít nhất 6 ký tự!";
                header('Location: /webbanhang/account/profile');
                exit;
            }

            $ok = $this->accountModel->updatePassword($account->id, $newPassword);
            if ($ok) {
                $_SESSION['flash_success'] = "Đổi mật khẩu thành công!";
            } else {
                $_SESSION['flash_error'] = "Lỗi khi lưu mật khẩu mới.";
            }
            header('Location: /webbanhang/account/profile');
            exit;
        }
    }

    // Helper upload Avatar
    private function uploadAvatar($file) {
        $target_dir = "uploads/avatars/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        // Kiểm tra file có phải hình ảnh không
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải hình ảnh.");
        }

        // Tối đa 5MB
        if ($file["size"] > 5 * 1024 * 1024) {
            throw new Exception("Dung lượng ảnh tối đa là 5MB.");
        }

        // Chỉ nhận JPG, JPEG, PNG, GIF
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            throw new Exception("Chỉ chấp nhận định dạng JPG, JPEG, PNG và GIF.");
        }

        $uniqueName = uniqid('avatar_', true) . '.' . $imageFileType;
        $target_file = $target_dir . $uniqueName;

        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Không thể di chuyển file đã tải lên.");
        }

        return $target_file;
    }

    // ─────────────────────────────────────────────
    // QUÊN & ĐẶT LẠI MẬT KHẨU
    // ─────────────────────────────────────────────
    public function forgotPassword() {
        include_once 'app/views/account/forgot.php';
    }

    // Gửi link đặt lại mật khẩu
    public function sendResetLink() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash_error'] = "Email không hợp lệ!";
                header('Location: /webbanhang/account/forgotPassword');
                exit;
            }

            $account = $this->accountModel->getAccountByEmail($email);
            if ($account) {
                // Tạo reset token và hạn dùng 15 phút
                $token = bin2hex(random_bytes(16));
                $expire = date('Y-m-d H:i:s', time() + 900);
                
                $this->accountModel->updateResetToken($account->id, $token, $expire);

                $resetLink = $this->getBaseUrl() . "/account/resetPassword?token=" . $token;
                $emailBody = "
                    <h3>Yêu cầu đặt lại mật khẩu</h3>
                    <p>Chào " . htmlspecialchars($account->fullname) . ",</p>
                    <p>Bạn đã gửi yêu cầu cấp lại mật khẩu mới cho tài khoản.</p>
                    <p>Vui lòng click vào liên kết dưới đây để đặt lại mật khẩu mới (Link có hiệu lực 15 phút):</p>
                    <p><a href='" . $resetLink . "' style='display:inline-block;background:#10b981;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;font-weight:bold;'>ĐẶT LẠI MẬT KHẨU MỚI</a></p>
                    <p>Hoặc sao chép liên kết này: <br> " . $resetLink . "</p>
                ";
                EmailHelper::send($email, "Đặt lại mật khẩu tài khoản", $emailBody);
                $_SESSION['flash_success'] = "Nếu email tồn tại, link đặt lại mật khẩu đã được gửi vào hòm thư giả lập của bạn!";
            } else {
                // Bảo mật: không báo lỗi cụ thể email không tồn tại
                $_SESSION['flash_success'] = "Nếu email tồn tại, link đặt lại mật khẩu đã được gửi vào hòm thư giả lập của bạn!";
            }
            header('Location: /webbanhang/account/forgotPassword');
            exit;
        }
    }

    // Trang thiết lập lại mật khẩu mới
    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            $_SESSION['flash_error'] = "Token đặt lại mật khẩu không hợp lệ.";
            header('Location: /webbanhang/account/login');
            exit;
        }

        $account = $this->accountModel->getAccountByResetToken($token);
        if ($account && strtotime($account->reset_token_expire) > time()) {
            include_once 'app/views/account/reset.php';
        } else {
            $_SESSION['flash_error'] = "Yêu cầu khôi phục mật khẩu không hợp lệ hoặc đã hết hạn.";
            header('Location: /webbanhang/account/login');
        }
    }

    // Lưu mật khẩu đặt lại mới
    public function saveResetPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token           = $_POST['token'] ?? '';
            $password        = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($token) || empty($password) || $password !== $confirmPassword) {
                $_SESSION['flash_error'] = "Mật khẩu xác nhận không trùng khớp hoặc rỗng.";
                header('Location: /webbanhang/account/login');
                exit;
            }

            $account = $this->accountModel->getAccountByResetToken($token);
            if ($account && strtotime($account->reset_token_expire) > time()) {
                // Lưu mật khẩu mới và xóa token
                $this->accountModel->updatePassword($account->id, $password);
                $this->accountModel->updateResetToken($account->id, null, null);
                
                $_SESSION['flash_success'] = "Mật khẩu của bạn đã được đặt lại thành công! Hãy đăng nhập bằng mật khẩu mới.";
            } else {
                $_SESSION['flash_error'] = "Đã quá hạn thay đổi mật khẩu hoặc token không hợp lệ.";
            }
            header('Location: /webbanhang/account/login');
            exit;
        }
    }

    // ─────────────────────────────────────────────
    // QUẢN TRỊ NGƯỜI DÙNG DÀNH CHO ADMIN
    // ─────────────────────────────────────────────
    public function users() {
        if (!SessionHelper::isAdmin()) {
            $_SESSION['flash_error'] = "🚫 Bạn không có quyền truy cập trang quản trị tài khoản!";
            header('Location: /webbanhang/Product');
            exit;
        }

        $users = $this->accountModel->getAllAccounts();
        include_once 'app/views/account/users.php';
    }

    // Khóa / Mở khóa tài khoản
    public function toggleLock($id) {
        if (!SessionHelper::isAdmin()) {
            header('Location: /webbanhang/Product');
            exit;
        }

        // Không cho phép tự khóa tài khoản của mình
        $currentAdmin = $this->accountModel->getAccountByUsername($_SESSION['username']);
        if ($currentAdmin && $currentAdmin->id == $id) {
            $_SESSION['flash_error'] = "Bạn không thể tự khóa tài khoản của chính mình!";
            header('Location: /webbanhang/account/users');
            exit;
        }

        $stmt = $this->db->prepare("SELECT * FROM account WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if ($user) {
            $newStatus = ($user->status === 'active') ? 'locked' : 'active';
            $this->accountModel->updateStatus($id, $newStatus);
            $_SESSION['flash_success'] = "Đã cập nhật trạng thái hoạt động cho tài khoản: " . htmlspecialchars($user->username);
        } else {
            $_SESSION['flash_error'] = "Không tìm thấy người dùng.";
        }
        header('Location: /webbanhang/account/users');
        exit;
    }

    // Thay đổi vai trò người dùng (Admin <-> User)
    public function toggleRole($id) {
        if (!SessionHelper::isAdmin()) {
            header('Location: /webbanhang/Product');
            exit;
        }

        $currentAdmin = $this->accountModel->getAccountByUsername($_SESSION['username']);
        if ($currentAdmin && $currentAdmin->id == $id) {
            $_SESSION['flash_error'] = "Bạn không thể tự hạ cấp vai trò của chính mình!";
            header('Location: /webbanhang/account/users');
            exit;
        }

        $stmt = $this->db->prepare("SELECT * FROM account WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if ($user) {
            $newRole = ($user->role === 'admin') ? 'user' : 'admin';
            $this->accountModel->updateRole($id, $newRole);
            $_SESSION['flash_success'] = "Đã thay đổi vai trò tài khoản thành: " . strtoupper($newRole);
        }
        header('Location: /webbanhang/account/users');
        exit;
    }
}
?>
