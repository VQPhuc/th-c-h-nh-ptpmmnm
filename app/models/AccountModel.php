<?php
class AccountModel {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAccountByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAccountByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email LIMIT 0,1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAccountByVerificationCode($code) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE verification_code = :code LIMIT 0,1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":code", $code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAccountByResetToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE reset_token = :token LIMIT 0,1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function save($username, $fullName, $email, $password, $role = 'user', $verificationCode = null) {
        if ($this->getAccountByUsername($username)) {
            return false;
        }
        
        $query = "INSERT INTO " . $this->table_name . " 
                  SET username=:username, fullname=:fullname, email=:email, password=:password, role=:role, 
                      status=:status, verification_code=:verification_code, is_verified=:is_verified";
        $stmt  = $this->conn->prepare($query);

        $username = htmlspecialchars(strip_tags($username));
        $fullName = htmlspecialchars(strip_tags($fullName));
        $email    = htmlspecialchars(strip_tags($email));
        $password = password_hash($password, PASSWORD_BCRYPT);
        $role     = htmlspecialchars(strip_tags($role));
        
        // Mặc định admin được kích hoạt để tiện kiểm thử, user cần xác thực email
        $isVerified = ($role === 'admin') ? 1 : 0;
        $status = 'active';

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":fullname", $fullName);
        $stmt->bindParam(":email",    $email);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":role",     $role);
        $stmt->bindParam(":status",   $status);
        $stmt->bindParam(":verification_code", $verificationCode);
        $stmt->bindParam(":is_verified", $isVerified, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function verifyAccount($id) {
        $query = "UPDATE " . $this->table_name . " SET is_verified = 1, verification_code = NULL WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateProfile($id, $fullName, $email, $avatar = null) {
        $query = "UPDATE " . $this->table_name . " SET fullname = :fullname, email = :email" . 
                 ($avatar !== null ? ", avatar = :avatar" : "") . 
                 " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $fullName = htmlspecialchars(strip_tags($fullName));
        $email    = htmlspecialchars(strip_tags($email));
        
        $stmt->bindParam(":fullname", $fullName);
        $stmt->bindParam(":email",    $email);
        $stmt->bindParam(":id",       $id, PDO::PARAM_INT);
        if ($avatar !== null) {
            $stmt->bindParam(":avatar", $avatar);
        }
        
        return $stmt->execute();
    }

    public function updatePassword($id, $password) {
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":id",       $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateRememberToken($id, $token) {
        $query = "UPDATE " . $this->table_name . " SET remember_token = :token WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":id",    $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateResetToken($id, $token, $expire) {
        $query = "UPDATE " . $this->table_name . " SET reset_token = :token, reset_token_expire = :expire WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        if ($token === null) {
            $stmt->bindValue(":token", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(":token", $token, PDO::PARAM_STR);
        }
        if ($expire === null) {
            $stmt->bindValue(":expire", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(":expire", $expire, PDO::PARAM_STR);
        }
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getAllAccounts() {
        $query = "SELECT id, username, fullname, email, role, avatar, status, is_verified FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id",     $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateRole($id, $role) {
        $query = "UPDATE " . $this->table_name . " SET role = :role WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":role", $role);
        $stmt->bindParam(":id",   $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
