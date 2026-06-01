<?php require_once 'app/helpers/SessionHelper.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Sport</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Modern Reset and Fonts */
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #121214; 
            color: #e4e4e7;
            padding-bottom: 60px;
            transition: all 0.3s ease;
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            color: #ffffff;
            font-weight: 700;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #1c1c1f !important;
            border-bottom: 1px solid #2d2d30;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            padding: 1rem 1.5rem;
        }
        .navbar-brand {
            font-size: 1.4rem;
            color: #10b981 !important;
            text-shadow: 0 0 10px rgba(16,185,129,0.2);
            transition: all 0.3s ease;
        }
        .navbar-brand:hover {
            color: #34d399 !important;
            text-shadow: 0 0 15px rgba(16,185,129,0.5);
            transform: scale(1.02);
        }
        .nav-link {
            color: #a1a1aa !important;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            color: #10b981 !important;
        }
        .nav-item.active .nav-link {
            color: #10b981 !important;
        }

        /* Badges & Accents */
        .cart-badge { 
            background: #10b981;
            color: #fff;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 11px;
            font-weight: 800;
            box-shadow: 0 0 10px rgba(16,185,129,0.5);
            position: relative;
            top: -2px;
        }
        .badge-danger {
            background-color: #ef4444;
        }
        .badge-secondary {
            background-color: #3f3f46;
            color: #d4d4d8;
        }
        .badge-info {
            background-color: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
            font-weight: 600;
        }

        /* Card Styling */
        .card {
            background-color: #1c1c1f;
            border: 1px solid #2d2d30;
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        .card.shadow-sm:hover, .card.shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4), 0 0 20px rgba(16, 185, 129, 0.1) !important;
            border-color: rgba(16, 185, 129, 0.3);
        }
        .card-body {
            color: #e4e4e7;
        }
        .card-title a {
            color: #ffffff !important;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        .card-title a:hover {
            color: #10b981 !important;
            text-decoration: none;
        }
        .card-header {
            background-color: #27272a;
            border-bottom: 1px solid #3f3f46;
            color: #fff;
            font-weight: 600;
        }
        .card-footer {
            background-color: #27272a;
            border-top: 1px solid #3f3f46;
        }

        /* Buttons Styling */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-primary, .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border: none !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }
        .btn-primary:hover, .btn-success:hover {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%) !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
        }
        .btn-outline-primary, .btn-outline-success {
            color: #10b981 !important;
            border-color: #10b981 !important;
            background: transparent !important;
        }
        .btn-outline-primary:hover, .btn-outline-success:hover {
            background: rgba(16, 185, 129, 0.1) !important;
            color: #34d399 !important;
            border-color: #34d399 !important;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background-color: #27272a !important;
            border-color: #3f3f46 !important;
            color: #e4e4e7 !important;
        }
        .btn-secondary:hover {
            background-color: #3f3f46 !important;
            border-color: #52525b !important;
            color: #fff !important;
        }
        .btn-outline-secondary {
            color: #a1a1aa !important;
            border-color: #3f3f46 !important;
            background: transparent !important;
        }
        .btn-outline-secondary:hover {
            background: rgba(255,255,255,0.05) !important;
            color: #fff !important;
            border-color: #52525b !important;
        }
        .btn-warning {
            background-color: #f59e0b !important;
            border-color: #f59e0b !important;
            color: #000 !important;
        }
        .btn-warning:hover {
            background-color: #fbbf24 !important;
            border-color: #fbbf24 !important;
            color: #000 !important;
        }
        .btn-danger {
            background-color: #ef4444 !important;
            border-color: #ef4444 !important;
            color: #fff !important;
        }
        .btn-danger:hover {
            background-color: #f87171 !important;
            border-color: #f87171 !important;
        }

        /* Form Inputs */
        .form-control, select.form-control {
            background-color: #1c1c1f !important;
            border: 1px solid #3f3f46 !important;
            color: #ffffff !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .form-control:focus, select.form-control:focus {
            background-color: #27272a !important;
            border-color: #10b981 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25) !important;
        }
        .form-control::placeholder {
            color: #52525b;
        }

        /* Tables & Lists */
        .table {
            color: #e4e4e7 !important;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.02) !important;
        }
        .table hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.04) !important;
        }
        .table-dark {
            background-color: #27272a !important;
            color: #fff !important;
        }
        .list-group-item {
            background-color: #1c1c1f !important;
            border-color: #2d2d30 !important;
            color: #e4e4e7 !important;
        }

        /* Alerts & Notices */
        .alert {
            border-radius: 10px;
            font-weight: 500;
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.15) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #fca5a5 !important;
        }
        .alert-success {
            background-color: rgba(16, 185, 129, 0.15) !important;
            border-color: rgba(16, 185, 129, 0.3) !important;
            color: #a7f3d0 !important;
        }
        .alert-info {
            background-color: rgba(59, 130, 246, 0.15) !important;
            border-color: rgba(59, 130, 246, 0.3) !important;
            color: #93c5fd !important;
        }

        /* Custom badge in navbar */
        .nav-link .badge-danger {
            background-color: #10b981 !important;
            color: #fff !important;
        }

        /* Product detailed grid layout tweaks */
        .product-image {
            max-width: 100px;
            height: auto;
            border-radius: 8px;
        }
        
        /* Checkout custom styles override */
        .pm-option {
            background-color: #1c1c1f !important;
            border-color: #2d2d30 !important;
            color: #fff !important;
            transition: all 0.2s ease;
        }
        .pm-option:hover {
            border-color: #10b981 !important;
            background-color: rgba(16, 185, 129, 0.05) !important;
        }
        .active-pm {
            border-color: #10b981 !important;
            background-color: rgba(16, 185, 129, 0.08) !important;
        }

        /* Footer custom styling */
        footer {
            background-color: #1c1c1f !important;
            border-top: 1px solid #2d2d30;
        }
        footer a {
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: #10b981 !important;
            text-decoration: none;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand font-weight-bold" href="/webbanhang/Product">🏅 PT Sport</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product">📦 Sản phẩm</a>
            </li>

            <?php if (SessionHelper::isAdmin()): ?>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product/add">➕ Thêm sản phẩm</a>
            </li>
            <?php endif; ?>

            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product/cart">
                    🛒 Giỏ hàng
                    <?php
                    $cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                    if ($cartCount > 0) echo "<span class='cart-badge'>$cartCount</span>";
                    ?>
                </a>
            </li>

            <?php if (SessionHelper::isLoggedIn()): ?>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Order/myOrders">📋 Đơn hàng của tôi</a>
            </li>
            <?php endif; ?>
            
            <?php if (SessionHelper::isAdmin()): ?>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Order/allOrders">⚙️ Quản lý đơn hàng</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/category/manage">📁 Quản lý danh mục</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/account/users">👥 Quản lý thành viên</a>
            </li>
            <?php endif; ?>

            <?php if (SessionHelper::isLoggedIn()): ?>
            <li class="nav-item d-flex align-items-center">
                <a class="nav-link text-success font-weight-bold d-flex align-items-center" href="/webbanhang/account/profile" style="gap:6px;">
                    <?php if (!empty($_SESSION['avatar']) && file_exists($_SESSION['avatar'])): ?>
                        <img src="/webbanhang/<?php echo htmlspecialchars($_SESSION['avatar'], ENT_QUOTES, 'UTF-8'); ?>"
                             style="width:28px; height:28px; border-radius:50%; object-fit:cover; border:1px solid #10b981;">
                    <?php else: ?>
                        👤
                    <?php endif; ?>
                    <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                    <span class="badge badge-<?php echo SessionHelper::isAdmin() ? 'danger' : 'secondary'; ?> ml-1" style="font-size: 10px;">
                        <?php echo SessionHelper::getRole(); ?>
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/account/logout">🚪 Đăng xuất</a>
            </li>
            <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/account/login">🔐 Đăng nhập</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/account/register">📝 Đăng ký</a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<div class="container mt-4">
    <?php
    // Hiển thị thông báo Flash
    SessionHelper::start();
    if (isset($_SESSION['flash_success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show">' . $_SESSION['flash_success'] . '<button type="button" class="close text-white" data-dismiss="alert">&times;</button></div>';
        unset($_SESSION['flash_success']);
    }
    if (isset($_SESSION['flash_error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show">' . $_SESSION['flash_error'] . '<button type="button" class="close text-white" data-dismiss="alert">&times;</button></div>';
        unset($_SESSION['flash_error']);
    }
    if (isset($_SESSION['flash_info'])) {
        echo '<div class="alert alert-info alert-dismissible fade show">' . $_SESSION['flash_info'] . '<button type="button" class="close text-white" data-dismiss="alert">&times;</button></div>';
        unset($_SESSION['flash_info']);
    }
    
    // Nút test mở Email giả lập nhanh
    if (isset($_SESSION['last_sent_email'])) {
        echo '<div class="alert alert-warning d-flex justify-content-between align-items-center" style="background:rgba(245,158,11,0.15); border-color:rgba(245,158,11,0.3); color:#fbbf24;">';
        echo '<span>📬 <strong>[TEST] Email hệ thống vừa được gửi:</strong> Bạn có thể mở trực tiếp hòm thư giả lập để lấy mã kích hoạt hoặc link reset mật khẩu.</span>';
        echo '<a href="' . $_SESSION['last_sent_email'] . '" target="_blank" class="btn btn-sm btn-warning font-weight-bold" style="color:#000 !important;">MỞ EMAIL MOCK</a>';
        echo '</div>';
        unset($_SESSION['last_sent_email']); // Clear sau khi hiện
    }
    ?>
