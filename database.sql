-- Tạo cơ sở dữ liệu
CREATE DATABASE IF NOT EXISTS my_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE my_store;

-- Tạo bảng danh mục sản phẩm
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- Tạo bảng sản phẩm
CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE CASCADE
);

-- Chèn dữ liệu danh mục
INSERT INTO category (name, description) VALUES
('Điện thoại', 'Danh mục các loại điện thoại di động'),
('Laptop', 'Danh mục các loại máy tính xách tay'),
('Máy tính bảng', 'Danh mục các loại máy tính bảng'),
('Phụ kiện', 'Danh mục phụ kiện điện tử'),
('Thiết bị âm thanh', 'Danh mục loa, tai nghe, micro');

-- Chèn dữ liệu sản phẩm mẫu
INSERT INTO product (name, description, price, image, category_id) VALUES
('iPhone 15 Pro Max 256GB', 'Chip A17 Pro mạnh mẽ, camera 48MP ProRAW, màn hình Super Retina XDR 6.7 inch, titanium cao cấp', 34990000, '', 1),
('Samsung Galaxy S24 Ultra', 'Snapdragon 8 Gen 3, bút S Pen tích hợp, camera 200MP, màn hình Dynamic AMOLED 6.8 inch', 31990000, '', 1),
('MacBook Pro M3 14 inch', 'Chip Apple M3, màn hình Liquid Retina XDR, thời lượng pin 18 giờ, RAM 16GB', 52990000, '', 2),
('iPad Pro M2 11 inch', 'Chip M2 mạnh mẽ, màn hình Liquid Retina 11 inch, hỗ trợ Apple Pencil và Magic Keyboard', 22990000, '', 3),
('AirPods Pro Gen 2', 'Chống ồn chủ động ANC, âm thanh Spatial Audio, chip H2, thời lượng 30 giờ', 6990000, '', 5),
('Xiaomi 14 Pro', 'Snapdragon 8 Gen 3, camera Leica, sạc nhanh 120W, màn hình AMOLED 6.73 inch', 21990000, '', 1);
