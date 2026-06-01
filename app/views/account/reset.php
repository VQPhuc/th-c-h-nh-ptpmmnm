<?php include 'app/views/shares/header.php'; ?>

<section style="min-height:75vh; display:flex; align-items:center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card text-white border-0 shadow-lg" style="border-radius:1rem; overflow:hidden;">
                    <div class="card-body p-5 text-center" style="background:#1c1c1f;">

                        <h2 class="font-weight-bold mb-2 text-uppercase">🔒 Đặt lại mật khẩu</h2>
                        <p class="text-white-50 mb-4">Vui lòng thiết lập mật khẩu mới cho tài khoản của bạn</p>

                        <form action="/webbanhang/account/saveResetPassword" method="POST" onsubmit="return validateResetForm()">
                            <!-- Hidden Token -->
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">

                            <!-- Mật khẩu mới -->
                            <div class="form-group text-left">
                                <label class="text-white-50" for="password">Mật khẩu mới:</label>
                                <input type="password" id="password" name="password" class="form-control form-control-lg"
                                       placeholder="Tối thiểu 6 ký tự" required>
                            </div>

                            <!-- Xác nhận mật khẩu mới -->
                            <div class="form-group text-left">
                                <label class="text-white-50" for="confirm_password">Nhập lại mật khẩu mới:</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control form-control-lg"
                                       placeholder="Xác nhận mật khẩu mới" required>
                            </div>
                            
                            <button class="btn btn-success btn-lg btn-block mt-4" type="submit" style="background:#10b981; border-color:#10b981;">
                                💾 Đổi mật khẩu & Đăng nhập
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function validateResetForm() {
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm_password').value;
    if (password.length < 6) {
        alert("Mật khẩu mới phải từ 6 ký tự trở lên!");
        return false;
    }
    if (password !== confirmPassword) {
        alert("Mật khẩu xác nhận nhập lại không khớp!");
        return false;
    }
    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
