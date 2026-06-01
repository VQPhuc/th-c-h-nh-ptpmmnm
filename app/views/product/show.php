<?php include 'app/views/shares/header.php'; ?>

<div class="mb-4">
    <a href="/webbanhang/Product" class="btn btn-outline-secondary">← Quay lại cửa hàng</a>
</div>

<div class="card shadow-lg border-0" style="border-radius:16px; overflow:hidden;">
    <div class="row no-gutters">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-6 d-flex align-items-center justify-content-center p-4" style="background:#1c1c1f;">
            <?php if (!empty($product->image)): ?>
                <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                     class="img-fluid rounded" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                     style="max-height: 450px; object-fit: contain; width: 100%;">
            <?php else: ?>
                <div class="text-muted text-center py-5">
                    <span style="font-size:5rem;">🖼️</span>
                    <p class="mt-3 mb-0">Sản phẩm chưa có hình ảnh</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Chi tiết sản phẩm -->
        <div class="col-md-6">
            <div class="card-body p-5 d-flex flex-column h-100 justify-content-center">
                <span class="badge badge-success mb-3 px-3 py-2 text-uppercase font-weight-bold" style="font-size:0.8rem; width:fit-content; background-color:#10b981;">
                    <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?>
                </span>

                <h1 class="font-weight-bold mb-3" style="font-size:2.2rem; line-height:1.2;">
                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                </h1>

                <h3 class="text-danger font-weight-bold mb-4" style="font-size:2rem; color:#10b981 !important;">
                    💰 <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                </h3>

                <div class="mb-4">
                    <h5 class="text-white-50 border-bottom border-secondary pb-2 mb-3">📋 Mô tả sản phẩm</h5>
                    <p class="text-muted" style="line-height:1.7; font-size:1.05rem; white-space:pre-line;">
                        <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-auto" style="gap:10px;">
                    <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>"
                       class="btn btn-success btn-lg px-5 py-3 font-weight-bold shadow-sm" style="flex:1; background-color:#10b981; border-color:#10b981;">
                        🛒 THÊM VÀO GIỎ HÀNG
                    </a>

                    <?php if (SessionHelper::isAdmin()): ?>
                        <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>"
                           class="btn btn-warning btn-lg px-4 py-3 font-weight-bold">
                            ✏️ SỬA
                        </a>
                        <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                           class="btn btn-danger btn-lg px-4 py-3 font-weight-bold"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                            🗑️ XÓA
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
