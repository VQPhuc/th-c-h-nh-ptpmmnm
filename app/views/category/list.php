<!-- list.php -->
<?php
$pageTitle = 'Quản Lý Danh Mục';
include 'app/views/shares/header.php';
?>

<div class="page-header">

    <div class="page-header-inner">

        <div class="page-title-group">

            <div class="page-label">
                <i class="fas fa-tags" style="margin-right:6px"></i>
                Quản lý danh mục
            </div>

            <h1 class="page-title">Danh Mục Sản Phẩm</h1>

            <p class="page-count">
                <?php echo count($categories); ?> danh mục
            </p>

        </div>

        <a href="/Category/add" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm Danh Mục
        </a>

    </div>

</div>

<?php if (empty($categories)): ?>

<div class="empty-state">

    <i class="fas fa-tags"></i>

    <h3>Chưa có danh mục nào</h3>

    <p style="margin-bottom:1.5rem;">
        Tạo danh mục để phân loại sản phẩm
    </p>

    <a href="/Category/add" class="btn btn-success">
        <i class="fas fa-plus"></i> Thêm Danh Mục Ngay
    </a>

</div>

<?php else: ?>

<div class="table-wrap">

    <table class="data-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th style="text-align:right">Thao tác</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($categories as $category): ?>

            <tr>

                <td>
                    #<?php echo $category->id; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </td>

                <td style="text-align:right;">

                    <div style="display:flex; gap:8px; justify-content:flex-end;">

                        <a
                            href="/Category/edit/<?php echo $category->id; ?>"
                            class="btn btn-warning btn-sm"
                        >
                            <i class="fas fa-edit"></i> Sửa
                        </a>

                        <a
                            href="/Category/delete/<?php echo $category->id; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Xóa danh mục này?')"
                        >
                            <i class="fas fa-trash"></i> Xóa
                        </a>

                    </div>

                </td>

            </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>