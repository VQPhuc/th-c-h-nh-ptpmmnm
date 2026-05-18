<?php
$pageTitle = 'Danh Sách Sản Phẩm';
include 'app/views/shares/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title-group">
            <div class="page-label"><i class="fas fa-mobile-alt" style="margin-right:6px"></i>Quản lý sản phẩm</div>
            <h1 class="page-title">Danh Sách Sản Phẩm</h1>
            <p class="page-count"><?php echo count($products); ?> sản phẩm trong hệ thống</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="/Product/add" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Sản Phẩm
            </a>
        </div>
    </div>
</div>

<?php if (empty($products)): ?>
<div class="empty-state">
    <i class="fas fa-mobile-alt"></i>
    <h3>Chưa có sản phẩm nào</h3>
    <p style="margin-bottom:1.5rem;">Hãy bắt đầu bằng cách thêm sản phẩm đầu tiên</p>
    <a href="/Product/add" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm Sản Phẩm Ngay
    </a>
</div>
<?php else: ?>

<div class="products-grid">
    <?php foreach ($products as $product): ?>
    <div class="product-card">
        <div class="product-img-wrap">
            <?php if (!empty($product->image) && file_exists(BASE_PATH . '/' . $product->image)): ?>
                <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
                <div class="product-img-placeholder">
                    <i class="fas fa-mobile-alt"></i>
                    <span>No Image</span>
                </div>
            <?php endif; ?>

            <?php if (!empty($product->category_name)): ?>
            <span class="product-category-badge">
                <?php echo htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8'); ?>
            </span>
            <?php endif; ?>
        </div>

        <div class="product-body">
            <div class="product-name">
                <a href="/Product/show/<?php echo $product->id; ?>">
                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            </div>
            <div class="product-desc">
                <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div class="product-price">
                <?php echo number_format($product->price, 0, ',', '.'); ?>₫
            </div>
            <div class="product-actions">
                <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Sửa
                </a>
                <a href="/Product/delete/<?php echo $product->id; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                    <i class="fas fa-trash"></i> Xóa
                </a>
                <a href="/Product/show/<?php echo $product->id; ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-eye"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>