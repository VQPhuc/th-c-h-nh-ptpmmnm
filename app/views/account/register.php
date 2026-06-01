<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">📝 Đăng ký tài khoản</h4>
            </div>
            <div class="card-body p-4">

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/webbanhang/account/save">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control"
                                   placeholder="Nhập username"
                                   value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                   required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Họ và tên</label>
                            <input type="text" name="fullname" class="form-control"
                                   placeholder="Nhập họ tên đầy đủ"
                                   value="<?php echo htmlspecialchars($_POST['fullname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                   required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="Nhập email của bạn"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Mật khẩu</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Nhập mật khẩu" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Xác nhận mật khẩu</label>
                            <input type="password" name="confirmpassword" class="form-control"
                                   placeholder="Nhập lại mật khẩu" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-block btn-lg">✅ Đăng ký</button>
                    <div class="text-center mt-3">
                        Đã có tài khoản? <a href="/webbanhang/account/login">Đăng nhập</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
