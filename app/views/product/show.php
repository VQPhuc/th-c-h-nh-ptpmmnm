<?php
$pageTitle = htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8');
include 'app/views/shares/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title-group">
            <div class="page-label"><i class="fas fa-mobile-alt" style="margin-right:6px"></i>Chi tiết sản phẩm</div>
            <h1 class="page-title" style="font-size:1.6rem;"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h1>
        </div>
        <a href="/Product" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="product-show">
    <div class="show-img-wrap">
        <?php if (!empty($product->image) && file_exists(BASE_PATH . '/' . $product->image)): ?>
            <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                 alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
        <?php else: ?>
            <div style="display:flex; flex-direction:column; align-items:center; gap:12px; color: var(--text-muted);">
                <i class="fas fa-mobile-alt" style="font-size:5rem; color: rgba(0,212,255,0.15);"></i>
                <span style="font-family:'Orbitron',monospace; font-size:0.65rem; letter-spacing:3px; text-transform:uppercase;">No Image</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="show-info">
        <div class="info-row">
            <div class="info-label">ID sản phẩm</div>
            <div class="info-value" style="font-family:'Orbitron',monospace; color: var(--text-muted);">#<?php echo $product->id; ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Tên sản phẩm</div>
            <div class="info-value" style="font-size:1.1rem; font-weight:600;">
                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Danh mục</div>
            <div>
                <span style="display:inline-flex; align-items:center; gap:6px; background: rgba(0,212,255,0.1); border:1px solid rgba(0,212,255,0.25); color: var(--accent); padding: 5px 12px; border-radius:20px; font-size:0.85rem; font-family:'Rajdhani',sans-serif; font-weight:600;">
                    <i class="fas fa-tag" style="font-size:11px;"></i>
                    <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?>
                </span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Mô tả</div>
            <div class="info-value" style="line-height:1.7; color: var(--text-secondary);">
                <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Giá bán</div>
            <div class="info-price">
                <?php echo number_format($product->price, 0, ',', '.'); ?>₫
            </div>
        </div>

        <div class="glow-line" style="margin: 0.5rem 0;"></div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Sửa sản phẩm
            </a>
            <a href="/Product/delete/<?php echo $product->id; ?>"
               class="btn btn-danger"
               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                <i class="fas fa-trash"></i> Xóa
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>