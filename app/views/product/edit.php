<?php
$pageTitle = 'Sửa Sản Phẩm';
include 'app/views/shares/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title-group">
            <div class="page-label"><i class="fas fa-edit" style="margin-right:6px"></i>Chỉnh sửa</div>
            <h1 class="page-title">Sửa Sản Phẩm</h1>
            <p class="page-count" style="color: var(--accent); opacity:0.7;">ID #<?php echo $product->id; ?></p>
        </div>
        <a href="/Product" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle" style="margin-top:2px; flex-shrink:0"></i>
    <div>
        <strong>Có lỗi xảy ra:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<form class="form-card" method="POST" action="/Product/update" enctype="multipart/form-data" onsubmit="return validateForm()">
    <input type="hidden" name="id" value="<?php echo $product->id; ?>">
    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label class="form-label" for="name">Tên sản phẩm <span class="required">*</span></label>
        <input type="text" id="name" name="name" class="form-control"
               value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
               minlength="10" maxlength="100" required>
        <div class="form-hint">Từ 10 đến 100 ký tự</div>
    </div>

    <div class="form-group">
        <label class="form-label" for="description">Mô tả <span class="required">*</span></label>
        <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label" for="price">Giá (VNĐ) <span class="required">*</span></label>
            <input type="number" id="price" name="price" class="form-control"
                   value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>"
                   min="1" step="1000" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="category_id">Danh mục <span class="required">*</span></label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category->id; ?>"
                        <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Hình ảnh sản phẩm</label>

        <?php if (!empty($product->image) && file_exists(BASE_PATH . '/' . $product->image)): ?>
        <div style="margin-bottom: 12px; padding: 12px; background: rgba(0,212,255,0.05); border: 1px solid var(--border); border-radius: 10px; display:flex; align-items:center; gap: 12px;">
            <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                 style="width:70px; height:70px; object-fit:cover; border-radius:8px; border:1px solid var(--border);"
                 alt="Ảnh hiện tại">
            <div>
                <div style="font-size:0.8rem; color: var(--text-secondary); font-family:'Rajdhani',sans-serif; font-weight:600;">Ảnh hiện tại</div>
                <div style="font-size:0.75rem; color: var(--text-muted);">Tải ảnh mới bên dưới để thay thế</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="image-upload-area" id="uploadArea">
            <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(this)">
            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: rgba(0,212,255,0.3); margin-bottom: 8px;"></i>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 4px;">Chọn ảnh mới để thay thế</p>
            <p style="color: var(--text-muted); font-size: 0.75rem;">JPG, PNG, GIF, WEBP — Tối đa 10MB</p>
        </div>
        <div id="imagePreviewWrap" style="display:none; margin-top:12px; text-align:center;">
            <img id="imagePreview" class="image-preview" src="" alt="Preview">
        </div>
    </div>

    <div class="glow-line"></div>

    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Lưu Thay Đổi
        </button>
        <a href="/Product/show/<?php echo $product->id; ?>" class="btn btn-secondary">
            <i class="fas fa-eye"></i> Xem sản phẩm
        </a>
        <a href="/Product" class="btn btn-secondary">
            <i class="fas fa-times"></i> Hủy
        </a>
    </div>
</form>

<script>
function validateForm() {
    const name = document.getElementById('name').value.trim();
    const price = parseFloat(document.getElementById('price').value);
    let errors = [];
    if (name.length < 10 || name.length > 100) {
        errors.push('Tên sản phẩm phải có từ 10 đến 100 ký tự.');
    }
    if (isNaN(price) || price <= 0) {
        errors.push('Giá phải là một số dương lớn hơn 0.');
    }
    if (errors.length > 0) {
        alert('⚠️ Lỗi nhập liệu:\n\n' + errors.join('\n'));
        return false;
    }
    return true;
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>