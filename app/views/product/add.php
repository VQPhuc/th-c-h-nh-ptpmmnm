<?php
$pageTitle = 'Thêm Sản Phẩm Mới';
include 'app/views/shares/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title-group">
            <div class="page-label"><i class="fas fa-plus" style="margin-right:6px"></i>Thêm mới</div>
            <h1 class="page-title">Thêm Sản Phẩm Mới</h1>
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

<form class="form-card" method="POST" action="/Product/save" enctype="multipart/form-data" onsubmit="return validateForm()">

    <div class="form-group">
        <label class="form-label" for="name">Tên sản phẩm <span class="required">*</span></label>
        <input type="text" id="name" name="name" class="form-control"
               placeholder="Ví dụ: iPhone 15 Pro Max 256GB"
               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
               minlength="10" maxlength="100" required>
        <div class="form-hint">Từ 10 đến 100 ký tự</div>
    </div>

    <div class="form-group">
        <label class="form-label" for="description">Mô tả <span class="required">*</span></label>
        <textarea id="description" name="description" class="form-control"
                  placeholder="Mô tả chi tiết về sản phẩm, thông số kỹ thuật..." rows="4" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label" for="price">Giá (VNĐ) <span class="required">*</span></label>
            <input type="number" id="price" name="price" class="form-control"
                   placeholder="Ví dụ: 15000000"
                   value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                   min="1" step="1000" required>
            <div class="form-hint">Nhập giá tính bằng đồng (VNĐ)</div>
        </div>

        <div class="form-group">
            <label class="form-label" for="category_id">Danh mục <span class="required">*</span></label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category->id; ?>"
                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Hình ảnh sản phẩm</label>
        <div class="image-upload-area" id="uploadArea">
            <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(this)">
            <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: rgba(0,212,255,0.3); margin-bottom: 10px;"></i>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 4px;">Kéo thả hoặc <span style="color: var(--accent);">chọn file</span></p>
            <p style="color: var(--text-muted); font-size: 0.75rem;">JPG, PNG, GIF, WEBP — Tối đa 10MB</p>
        </div>
        <div id="imagePreviewWrap" style="display:none; margin-top:12px; text-align:center;">
            <img id="imagePreview" class="image-preview" src="" alt="Preview">
            <p style="font-size:0.75rem; color: var(--text-muted); margin-top:6px;">
                <button type="button" onclick="clearImage()" style="background:none; border:none; color:var(--danger); cursor:pointer; font-size:0.8rem; font-family:'Rajdhani',sans-serif; font-weight:600;">
                    <i class="fas fa-times"></i> Xóa ảnh
                </button>
            </p>
        </div>
    </div>

    <div class="glow-line"></div>

    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Thêm Sản Phẩm
        </button>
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

function clearImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreviewWrap').style.display = 'none';
}
</script>

<?php include 'app/views/shares/footer.php'; ?>