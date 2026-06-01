<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="font-weight-bold">📂 Quản lý danh mục</h2>
        <p class="text-muted">Thêm mới hoặc xóa danh mục sản phẩm.</p>
    </div>
    <a href="/webbanhang/Product" class="btn btn-secondary">← Quay lại Shop</a>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-lg border-0" style="border-radius:12px; background:#1c1c1f;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">➕ Thêm danh mục mới</h5>
            </div>
            <div class="card-body">
                <form action="/webbanhang/category/save" method="POST">
                    <div class="form-group">
                        <label>Tên danh mục</label>
                        <input type="text" name="name" class="form-control" placeholder="Nhập tên danh mục" required>
                    </div>
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Mô tả ngắn về danh mục"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Lưu danh mục</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card shadow-lg border-0" style="border-radius:12px; background:#1c1c1f;">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📋 Danh sách danh mục</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($categories)): ?>
                    <div class="p-4 text-center text-muted">Hiện chưa có danh mục nào.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($categories as $category): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-start bg-dark text-white" style="border-bottom:1px solid #2d2d30;">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?></h6>
                                    <p class="mb-0 text-muted small"><?php echo htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                <a href="/webbanhang/category/delete/<?php echo $category->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?');">Xóa</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
