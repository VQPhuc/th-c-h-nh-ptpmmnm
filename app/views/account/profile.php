<?php include 'app/views/shares/header.php'; ?>

<div class="row">
    <!-- Cập nhật thông tin và avatar -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-lg border-0 h-100" style="border-radius: 16px;">
            <div class="card-header text-white font-weight-bold" style="background:#10b981">
                <h4 class="mb-0">👤 Thông tin cá nhân</h4>
            </div>
            <div class="card-body p-4" style="background:#1c1c1f;">
                <form method="POST" action="/webbanhang/account/updateProfile" enctype="multipart/form-data">
                    
                    <!-- Hiển thị Avatar -->
                    <div class="text-center mb-4">
                        <?php if (!empty($account->avatar) && file_exists($account->avatar)): ?>
                            <img src="/webbanhang/<?php echo htmlspecialchars($account->avatar, ENT_QUOTES, 'UTF-8'); ?>"
                                 class="rounded-circle shadow-sm" alt="Avatar"
                                 style="width: 140px; height: 140px; object-fit: cover; border: 3px solid #10b981;">
                        <?php else: ?>
                            <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 140px; height: 140px; border: 3px solid #3f3f46; font-size: 4rem;">
                                👤
                            </div>
                        <?php endif; ?>
                        <h5 class="mt-3 font-weight-bold text-white"><?php echo htmlspecialchars($account->fullname, ENT_QUOTES, 'UTF-8'); ?></h5>
                        <span class="badge badge-success px-3 py-1 font-weight-bold" style="background-color:#10b981; font-size: 0.85rem;">
                            <?php echo strtoupper($account->role); ?>
                        </span>
                    </div>

                    <!-- Tên đăng nhập (Khóa) -->
                    <div class="form-group">
                        <label class="text-white-50">Tên đăng nhập (Username):</label>
                        <input type="text" class="form-control text-muted" value="<?php echo htmlspecialchars($account->username, ENT_QUOTES, 'UTF-8'); ?>" readonly style="background:#27272a !important;">
                    </div>

                    <!-- Họ và tên -->
                    <div class="form-group">
                        <label for="fullname">Họ và tên:</label>
                        <input type="text" id="fullname" name="fullname" class="form-control"
                               value="<?php echo htmlspecialchars($account->fullname, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?php echo htmlspecialchars($account->email ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <!-- Chọn ảnh đại diện -->
                    <div class="form-group">
                        <label for="avatar">Thay đổi ảnh đại diện:</label>
                        <input type="file" id="avatar" name="avatar" class="form-control-file text-muted" accept="image/jpg,image/jpeg,image/png,image/gif">
                        <small class="text-muted d-block mt-1">Định dạng hỗ trợ: JPG, JPEG, PNG, GIF (Tối đa 5MB).</small>
                    </div>

                    <button type="submit" class="btn btn-success btn-block mt-4" style="background:#10b981; border-color:#10b981;">
                        💾 Lưu thay đổi thông tin
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Đổi mật khẩu -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-lg border-0 h-100" style="border-radius: 16px;">
            <div class="card-header text-white font-weight-bold" style="background:#27272a; border-bottom:1px solid #3f3f46;">
                <h4 class="mb-0">🔑 Đổi mật khẩu</h4>
            </div>
            <div class="card-body p-4" style="background:#1c1c1f;">
                <form method="POST" action="/webbanhang/account/changePassword" onsubmit="return validatePasswordForm()">
                    
                    <!-- Mật khẩu cũ -->
                    <div class="form-group">
                        <label for="old_password">Mật khẩu hiện tại:</label>
                        <input type="password" id="old_password" name="old_password" class="form-control"
                               placeholder="Nhập mật khẩu hiện tại" required>
                    </div>

                    <!-- Mật khẩu mới -->
                    <div class="form-group">
                        <label for="new_password">Mật khẩu mới:</label>
                        <input type="password" id="new_password" name="new_password" class="form-control"
                               placeholder="Mật khẩu mới (tối thiểu 6 ký tự)" required>
                    </div>

                    <!-- Xác nhận mật khẩu mới -->
                    <div class="form-group">
                        <label for="confirm_password">Xác nhận mật khẩu mới:</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                               placeholder="Nhập lại mật khẩu mới" required>
                    </div>

                    <button type="submit" class="btn btn-success btn-block mt-4" style="background:#10b981; border-color:#10b981;">
                        🛡️ Đổi mật khẩu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function validatePasswordForm() {
    var oldPass = document.getElementById('old_password').value;
    var newPass = document.getElementById('new_password').value;
    var confirmPass = document.getElementById('confirm_password').value;
    
    if (newPass.length < 6) {
        alert("Mật khẩu mới phải từ 6 ký tự trở lên!");
        return false;
    }
    if (newPass === oldPass) {
        alert("Mật khẩu mới không được trùng với mật khẩu cũ!");
        return false;
    }
    if (newPass !== confirmPass) {
        alert("Mật khẩu mới nhập lại chưa khớp!");
        return false;
    }
    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
