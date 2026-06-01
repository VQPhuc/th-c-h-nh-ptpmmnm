<?php include 'app/views/shares/header.php'; ?>

<section style="min-height:75vh; display:flex; align-items:center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card text-white border-0 shadow-lg" style="border-radius:1rem; overflow:hidden;">
                    <div class="card-body p-5 text-center" style="background:#1c1c1f;">

                        <h2 class="font-weight-bold mb-2 text-uppercase">🔍 Quên mật khẩu</h2>
                        <p class="text-white-50 mb-4">Nhập email đăng ký của bạn để đặt lại mật khẩu</p>

                        <form action="/webbanhang/account/sendResetLink" method="POST">
                            <div class="form-group text-left">
                                <label class="text-white-50" for="email">Địa chỉ Email:</label>
                                <input type="email" id="email" name="email" class="form-control form-control-lg"
                                       placeholder="Nhập email của bạn" required>
                            </div>
                            
                            <button class="btn btn-success btn-lg btn-block mt-4" type="submit" style="background:#10b981; border-color:#10b981;">
                                ✉️ Gửi yêu cầu đặt lại mật khẩu
                            </button>
                            
                            <div class="text-center mt-4">
                                <p class="text-white-50 mb-0">Quay lại trang
                                    <a href="/webbanhang/account/login" class="text-white font-weight-bold">Đăng nhập</a>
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
