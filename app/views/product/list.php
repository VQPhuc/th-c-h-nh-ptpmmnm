<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="font-weight-bold">📦 Danh sách sản phẩm</h2>
    <a href="/webbanhang/Product/add" class="btn btn-success">➕ Thêm sản phẩm mới</a>
</div>

<?php if (empty($products)): ?>
    <div class="alert alert-info">Chưa có sản phẩm nào. Hãy thêm sản phẩm đầu tiên!</div>
<?php else: ?>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if (!empty($product->image)): ?>
                        <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                             class="card-img-top" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                             style="height:200px; object-fit:cover;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                            <span class="text-muted">🖼️ Không có ảnh</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-dark text-decoration-none">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h5>
                        <p class="card-text text-muted small" style="flex-grow:1;">
                            <?php echo htmlspecialchars(mb_substr($product->description, 0, 80), ENT_QUOTES, 'UTF-8'); ?>...
                        </p>
                        <p class="font-weight-bold text-danger">
                            💰 <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                        </p>
                        <div class="mb-2">
                            <span class="badge badge-info mr-2">
                                <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            <?php if (!empty($product->featured)): ?>
                                <span class="badge badge-success">Nổi bật</span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex flex-wrap gap-1" style="gap:4px;">
                            <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>"
                               class="btn btn-primary btn-sm flex-fill">🛒 Thêm vào giỏ</a>
                            <?php if (SessionHelper::isAdmin()): ?>
                            <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>"
                               class="btn btn-warning btn-sm">✏️ Sửa</a>
                            <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">🗑️ Xóa</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
