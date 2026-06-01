<?php
class ProductModel
{
    private $conn;
    private $table_name = "product";
    private $hasFeaturedColumn = null;

    public function __construct($db)
    {
        $this->conn = $db;
        $this->ensureFeaturedColumnExists();
    }

    private function ensureFeaturedColumnExists()
    {
        if ($this->hasFeaturedColumn !== null) {
            return;
        }

        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM " . $this->table_name . " LIKE 'featured'");
            $stmt->execute();
            $this->hasFeaturedColumn = (bool) $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$this->hasFeaturedColumn) {
                $this->conn->exec("ALTER TABLE " . $this->table_name . " ADD COLUMN featured TINYINT(1) DEFAULT 0");
                $this->hasFeaturedColumn = true;
            }
        } catch (Exception $e) {
            $this->hasFeaturedColumn = false;
        }
    }

    private function hasFeaturedColumn()
    {
        if ($this->hasFeaturedColumn !== null) {
            return $this->hasFeaturedColumn;
        }

        return false;
    }

    // Lấy toàn bộ sản phẩm kèm tên danh mục và hình ảnh
    public function getProducts()
    {
        if ($this->hasFeaturedColumn()) {
            $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.featured,
                             c.name AS category_name
                      FROM " . $this->table_name . " p
                      LEFT JOIN category c ON p.category_id = c.id";
        } else {
            $query = "SELECT p.id, p.name, p.description, p.price, p.image,
                             0 AS featured,
                             c.name AS category_name
                      FROM " . $this->table_name . " p
                      LEFT JOIN category c ON p.category_id = c.id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getFeaturedProducts()
    {
        if (!$this->hasFeaturedColumn()) {
            return [];
        }

        $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.featured,
                         c.name AS category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE p.featured = 1
                  ORDER BY p.id DESC
                  LIMIT 6";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy sản phẩm theo ID kèm tên danh mục
    public function getProductById($id)
    {
        if ($this->hasFeaturedColumn()) {
            $query = "SELECT p.*, c.name AS category_name
                      FROM " . $this->table_name . " p
                      LEFT JOIN category c ON p.category_id = c.id
                      WHERE p.id = :id";
        } else {
            $query = "SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                             0 AS featured,
                             c.name AS category_name
                      FROM " . $this->table_name . " p
                      LEFT JOIN category c ON p.category_id = c.id
                      WHERE p.id = :id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Thêm sản phẩm mới (có hình ảnh)
    public function addProduct($name, $description, $price, $category_id, $image = '', $is_featured = 0)
    {
        $errors = [];
        if (empty($name))        $errors['name']        = 'Tên sản phẩm không được để trống';
        if (empty($description)) $errors['description'] = 'Mô tả không được để trống';
        if (!is_numeric($price) || $price < 0) $errors['price'] = 'Giá sản phẩm không hợp lệ';
        if (count($errors) > 0) return $errors;

        if ($this->hasFeaturedColumn()) {
            $query = "INSERT INTO " . $this->table_name . "
                      (name, description, price, category_id, image, featured)
                      VALUES (:name, :description, :price, :category_id, :image, :featured)";
        } else {
            $query = "INSERT INTO " . $this->table_name . "
                      (name, description, price, category_id, image)
                      VALUES (:name, :description, :price, :category_id, :image)";
        }

        $stmt = $this->conn->prepare($query);

        $name        = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price       = htmlspecialchars(strip_tags($price));
        $category_id = htmlspecialchars(strip_tags($category_id));
        $image       = htmlspecialchars(strip_tags($image));
        $featured    = $is_featured ? 1 : 0;

        $stmt->bindParam(':name',        $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price',       $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image',       $image);
        if ($this->hasFeaturedColumn()) {
            $stmt->bindParam(':featured', $featured, PDO::PARAM_INT);
        }

        return $stmt->execute() ? true : false;
    }

    // Cập nhật sản phẩm (có hình ảnh)
    public function updateProduct($id, $name, $description, $price, $category_id, $image = '', $is_featured = 0)
    {
        if ($this->hasFeaturedColumn()) {
            $query = "UPDATE " . $this->table_name . "
                      SET name=:name, description=:description, price=:price,
                          category_id=:category_id, image=:image, featured=:featured
                      WHERE id=:id";
        } else {
            $query = "UPDATE " . $this->table_name . "
                      SET name=:name, description=:description, price=:price,
                          category_id=:category_id, image=:image
                      WHERE id=:id";
        }

        $stmt = $this->conn->prepare($query);

        $name        = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price       = htmlspecialchars(strip_tags($price));
        $category_id = htmlspecialchars(strip_tags($category_id));
        $image       = htmlspecialchars(strip_tags($image));
        $featured    = $is_featured ? 1 : 0;

        $stmt->bindParam(':id',          $id);
        $stmt->bindParam(':name',        $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price',       $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image',       $image);
        if ($this->hasFeaturedColumn()) {
            $stmt->bindParam(':featured', $featured, PDO::PARAM_INT);
        }

        return $stmt->execute() ? true : false;
    }

    // Xóa sản phẩm
    public function deleteProduct($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute() ? true : false;
    }
}
?>
