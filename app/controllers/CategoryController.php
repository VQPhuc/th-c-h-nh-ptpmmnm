<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db            = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        $this->list();
    }

    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    public function manage()
    {
        if (!SessionHelper::isAdmin()) {
            $_SESSION['flash_error'] = "🚫 Bạn không có quyền truy cập quản lý danh mục.";
            header('Location: /webbanhang/Product');
            exit;
        }

        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/manage.php';
    }

    public function save()
    {
        if (!SessionHelper::isAdmin()) {
            $_SESSION['flash_error'] = "🚫 Bạn không có quyền thực hiện hành động này.";
            header('Location: /webbanhang/Product');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($name)) {
                $_SESSION['flash_error'] = "Tên danh mục không được để trống.";
            } else {
                $ok = $this->categoryModel->addCategory($name, $description);
                if ($ok) {
                    $_SESSION['flash_success'] = "Đã thêm danh mục mới thành công.";
                } else {
                    $_SESSION['flash_error'] = "Không thể thêm danh mục. Vui lòng thử lại.";
                }
            }
        }

        header('Location: /webbanhang/category/manage');
        exit;
    }

    public function delete($id)
    {
        if (!SessionHelper::isAdmin()) {
            $_SESSION['flash_error'] = "🚫 Bạn không có quyền thực hiện hành động này.";
            header('Location: /webbanhang/Product');
            exit;
        }

        $id = (int) $id;
        if ($id <= 0) {
            $_SESSION['flash_error'] = "Danh mục không hợp lệ.";
        } else {
            $ok = $this->categoryModel->deleteCategory($id);
            if ($ok) {
                $_SESSION['flash_success'] = "Đã xóa danh mục thành công.";
            } else {
                $_SESSION['flash_error'] = "Không thể xóa danh mục này.";
            }
        }

        header('Location: /webbanhang/category/manage');
        exit;
    }
}
?>
