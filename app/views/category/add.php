<!-- add.php -->
<?php
$pageTitle = 'Thêm Danh Mục';
include 'app/views/shares/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title-group">
            <div class="page-label">
                <i class="fas fa-plus" style="margin-right:6px"></i>Thêm mới
            </div>
            <h1 class="page-title">Thêm Danh Mục Mới</h1>
        </div>

        <a href="/Category/list" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i>

    <div>
        <strong>Có lỗi xảy ra:</strong>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li>
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<form class="form-card" method="POST" action="/Category/save">

    <div class="form-group">
        <label class="form-label" for="name">
            Tên danh mục <span class="required">*</span>
        </label>

        <input
            type="text"
            id="name"
            name="name"
            class="form-control"
            placeholder="Ví dụ: Điện thoại, Laptop..."
            value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
            required
        >
    </div>

    <div class="form-group">
        <label class="form-label" for="description">
            Mô tả
        </label>

        <textarea
            id="description"
            name="description"
            class="form-control"
            rows="3"
            placeholder="Nhập mô tả..."
        ><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
    </div>

    <div class="glow-line"></div>

    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Thêm Danh Mục
        </button>

        <a href="/Category/list" class="btn btn-secondary">
            <i class="fas fa-times"></i> Hủy
        </a>
    </div>

</form>

<?php include 'app/views/shares/footer.php'; ?>