<?php
require_once 'app/config/database.php';
require_once 'app/models/AccountModel.php';

class SessionHelper {
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Kiểm tra cookie Remember Me và tự động đăng nhập nếu hợp lệ
     */
    public static function checkRememberMe() {
        self::start();
        if (!isset($_SESSION['username']) && isset($_COOKIE['remember_me'])) {
            $parts = explode(':', $_COOKIE['remember_me']);
            if (count($parts) === 2) {
                $username = $parts[0];
                $token = $parts[1];
                
                $db = (new Database())->getConnection();
                if ($db) {
                    $model = new AccountModel($db);
                    $account = $model->getAccountByUsername($username);
                    
                    if ($account && $account->remember_token === $token && $account->status === 'active' && $account->is_verified == 1) {
                        $_SESSION['username'] = $account->username;
                        $_SESSION['role']     = $account->role;
                        $_SESSION['avatar']   = $account->avatar;
                        return true;
                    } else {
                        // Cookie không hợp lệ hoặc tài khoản bị khóa/chưa xác thực -> Xóa cookie
                        setcookie('remember_me', '', time() - 3600, '/');
                    }
                }
            }
        }
        return false;
    }

    public static function isLoggedIn() {
        self::start();
        self::checkRememberMe();
        
        if (isset($_SESSION['username'])) {
            // Kiểm tra trực tiếp trạng thái tài khoản trên DB để tránh trường hợp bị Admin khóa khi đang đăng nhập
            $db = (new Database())->getConnection();
            if ($db) {
                $model = new AccountModel($db);
                $account = $model->getAccountByUsername($_SESSION['username']);
                if (!$account || $account->status !== 'active') {
                    self::logout();
                    return false;
                }
                // Đồng bộ lại avatar từ database sang session phòng khi thay đổi
                $_SESSION['avatar'] = $account->avatar;
                return true;
            }
            return true;
        }
        return false;
    }

    public static function isAdmin() {
        return self::isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public static function getRole() {
        self::start();
        return $_SESSION['role'] ?? 'guest';
    }

    public static function hasRole($role) {
        return self::isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    public static function logout() {
        self::start();
        unset($_SESSION['username']);
        unset($_SESSION['role']);
        unset($_SESSION['avatar']);
        // Xóa cookie remember me
        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, '/');
        }
    }
}
?>
