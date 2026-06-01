<?php include 'app/views/shares/header.php'; ?>

<section class="jumbotron text-white" style="background: linear-gradient(135deg, rgba(16,185,129,0.9), rgba(15,118,110,0.95)), url('/webbanhang/uploads/banner.jpg') center/cover no-repeat; min-height:420px; display:flex; align-items:center;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 font-weight-bold">PT Sport</h1>
                <p class="lead text-white-75" style="max-width:600px;">Sân chơi cho phong cách thể thao mạnh mẽ – tìm những sản phẩm hot nhất, chất lượng nhất và mua ngay hôm nay.</p>
                <a href="/webbanhang/Product/list" class="btn btn-light btn-lg font-weight-bold">Xem toàn bộ sản phẩm</a>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="font-weight-bold">🔥 Sản phẩm nổi bật</h2>
                <p class="text-muted mb-0">Chỉ những sản phẩm được admin chọn mới xuất hiện ở đây.</p>
            </div>
            <a href="/webbanhang/Product/list" class="text-success">Xem tất cả sản phẩm →</a>
        </div>

        <?php if (empty($featuredProducts)): ?>
            <div class="alert alert-info">Hiện chưa có sản phẩm nổi bật nào. Admin vui lòng đánh dấu sản phẩm nổi bật.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <?php if (!empty($product->image)): ?>
                                <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" style="height:240px; object-fit:cover;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height:240px;">
                                    <span class="text-muted">Không có ảnh</span>
                                </div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <span class="badge badge-success mb-2">Nổi bật</span>
                                <h5 class="card-title font-weight-bold"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h5>
                                <p class="text-muted small mb-3"><?php echo htmlspecialchars(mb_substr($product->description, 0, 90), ENT_QUOTES, 'UTF-8'); ?>...</p>
                                <div class="mt-auto">
                                    <p class="font-weight-bold text-danger mb-2"><?php echo number_format($product->price, 0, ',', '.'); ?> VND</p>
                                    <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="btn btn-outline-success btn-sm">Xem chi tiết</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="font-weight-bold">✨ Tất cả sản phẩm</h2>
                <p class="text-muted mb-0">Khám phá và chọn lựa những sản phẩm tốt nhất cho phong cách thể thao của bạn.</p>
            </div>
            <?php if (SessionHelper::isAdmin()): ?>
                <a href="/webbanhang/Product/add" class="btn btn-success">Thêm sản phẩm mới</a>
            <?php endif; ?>
        </div>

        <?php if (empty($products)): ?>
            <div class="alert alert-info">Chưa có sản phẩm nào trong cửa hàng.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <?php if (!empty($product->image)): ?>
                                <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" style="height:220px; object-fit:cover;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px;">
                                    <span class="text-muted">Không có ảnh</span>
                                </div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <?php if (!empty($product->featured)): ?>
                                        <span class="badge badge-success">Nổi bật</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-muted small mb-3"><?php echo htmlspecialchars(mb_substr($product->description, 0, 80), ENT_QUOTES, 'UTF-8'); ?>...</p>
                                <p class="font-weight-bold text-danger mb-3"><?php echo number_format($product->price, 0, ',', '.'); ?> VND</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="btn btn-outline-success btn-sm">Xem</a>
                                    <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-success btn-sm">Mua ngay</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
