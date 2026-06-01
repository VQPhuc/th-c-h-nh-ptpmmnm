<?php include 'app/views/shares/header.php'; ?>

<section style="min-height:80vh;display:flex;align-items:center;background:linear-gradient(135deg,#1a1d27,#2e3350)">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card text-white" style="background:rgba(0,0,0,.4);border-radius:1rem;border:1px solid rgba(255,255,255,.1)">
                    <div class="card-body p-5 text-center">

                        <h2 class="fw-bold mb-2 text-uppercase font-weight-bold">🔐 Đăng nhập</h2>
                        <p class="text-white-50 mb-4">Vui lòng nhập tài khoản và mật khẩu</p>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger text-left">
                                <?php echo $error; ?>
                                <?php if (isset($_SESSION['unverified_email'])): ?>
                                    <div class="mt-2 text-center">
                                        <a href="/webbanhang/account/resendVerification" class="btn btn-sm btn-light font-weight-bold">📬 Gửi lại link kích hoạt</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <form action="/webbanhang/account/checklogin" method="POST">
                            <div class="form-group text-left">
                                <label class="text-white-50">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg"
                                       placeholder="Nhập username" required>
                            </div>
                            <div class="form-group text-left">
                                <label class="text-white-50">Mật khẩu</label>
                                <input type="password" name="password" class="form-control form-control-lg"
                                       placeholder="Nhập mật khẩu" required>
                            </div>
                            
                            <!-- REMEMBER ME & FORGOT PASSWORD -->
                            <div class="form-group d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check text-left m-0 d-flex align-items-center" style="gap: 6px;">
                                    <input type="checkbox" name="remember_me" id="remember_me" class="form-check-input" style="position:relative; margin:0; top:-1px;">
                                    <label for="remember_me" class="form-check-label text-white-50 small" style="cursor:pointer; user-select:none;">Ghi nhớ đăng nhập</label>
                                </div>
                                <a href="/webbanhang/account/forgotPassword" class="text-success small font-weight-bold">Quên mật khẩu?</a>
                            </div>

                            <button class="btn btn-success btn-lg btn-block mt-3" type="submit" style="background:#10b981; border-color:#10b981; color:#fff !important;">
                                🔑 Đăng nhập
                            </button>
                            <div class="text-center mt-4">
                                <p class="text-white-50 mb-0">Chưa có tài khoản?
                                    <a href="/webbanhang/account/register" class="text-white font-weight-bold">Đăng ký</a>
                                </p>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>
