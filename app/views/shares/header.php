<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Púc Púc Shop — <?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Cửa Hàng Điện Thoại'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #050503;
            --bg-secondary: #101010;
            --bg-card: #161616;
            --bg-card-hover: #232a22;
            --accent: #16c784;
            --accent-2: #0f9b57;
            --accent-glow: rgba(22, 199, 132, 0.25);
            --gold: #d7d7d7;
            --text-primary: #e6f3e8;
            --text-secondary: #a8b8a2;
            --text-muted: #7f8c76;
            --border: rgba(22, 199, 132, 0.18);
            --border-hover: rgba(22, 199, 132, 0.35);
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --navbar-h: 70px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(22,199,132,0.08), transparent),
                radial-gradient(ellipse 60% 40% at 80% 80%, rgba(143,175,145,0.08), transparent);
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-secondary); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; }

        /* ===== NAVBAR ===== */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            height: var(--navbar-h);
            background: rgba(5, 5, 16, 0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            gap: 2rem;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .brand-name {
            font-family: 'Orbitron', monospace;
            font-size: 1.2rem;
            font-weight: 900;
            background: linear-gradient(90deg, var(--accent), #d7d7d7 60%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
        }

        .brand-sub {
            font-size: 0.6rem;
            color: var(--text-muted);
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 3px;
            text-transform: uppercase;
            display: block;
            margin-top: -4px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            list-style: none;
            flex: 1;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            text-decoration: none;
            color: var(--text-secondary);
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            border-radius: 8px;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .nav-item a:hover, .nav-item a.active {
            color: var(--accent);
            background: rgba(0, 212, 255, 0.08);
            border-color: var(--border);
        }

        .nav-item a i { font-size: 14px; }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .btn-nav-primary {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.2);
        }

        .btn-nav-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.4);
            color: #fff;
            text-decoration: none;
        }

        /* ===== MAIN CONTENT ===== */
        .main-container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 2rem 1.5rem 4rem;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .page-header-inner {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .page-title-group {}

        .page-label {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 6px;
        }

        .page-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }

        .page-count {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 6px;
            font-family: 'Inter', sans-serif;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 8px;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #0099bb);
            color: #000;
            font-weight: 700;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.5);
            color: #000;
            text-decoration: none;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #059669);
            color: #fff;
            font-weight: 700;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
            color: #fff;
            text-decoration: none;
        }

        .btn-warning {
            background: rgba(245, 158, 11, 0.15);
            color: var(--gold);
            border-color: rgba(245, 158, 11, 0.3);
        }

        .btn-warning:hover {
            background: rgba(245, 158, 11, 0.25);
            color: var(--gold);
            text-decoration: none;
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-color: rgba(239, 68, 68, 0.25);
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
            text-decoration: none;
        }

        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: var(--text-secondary);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
            color: var(--text-primary);
            text-decoration: none;
        }

        .btn-outline-accent {
            background: transparent;
            color: var(--accent);
            border-color: var(--border-hover);
        }

        .btn-outline-accent:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            text-decoration: none;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
        }

        /* ===== PRODUCT GRID ===== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 30px rgba(0, 212, 255, 0.08);
            background: var(--bg-card-hover);
        }

        .product-img-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background: linear-gradient(135deg, #0d0d1f 0%, #161635 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .product-img-wrap img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.4s;
            display: block;
        }

        .product-card:hover .product-img-wrap img {
            transform: scale(1.05);
        }

        .product-img-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
        }

        .product-img-placeholder i {
            font-size: 3.5rem;
            color: rgba(0, 212, 255, 0.2);
        }

        .product-img-placeholder span {
            font-size: 0.75rem;
            letter-spacing: 2px;
            font-family: 'Orbitron', monospace;
            text-transform: uppercase;
        }

        .product-category-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(0, 212, 255, 0.15);
            border: 1px solid rgba(0, 212, 255, 0.3);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            letter-spacing: 0.5px;
            backdrop-filter: blur(10px);
        }

        .product-body {
            padding: 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-name a {
            color: inherit;
            text-decoration: none;
        }

        .product-name a:hover { color: var(--accent); }

        .product-desc {
            font-size: 0.82rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .product-price {
            font-family: 'Orbitron', monospace;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .product-actions {
            display: flex;
            gap: 8px;
        }

        .product-actions .btn { flex: 1; justify-content: center; }

        /* ===== FORM STYLES ===== */
        .form-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            max-width: 700px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .form-label .required { color: var(--danger); margin-left: 3px; }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            transition: all 0.2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--accent);
            background: rgba(0, 212, 255, 0.05);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        }

        .form-control::placeholder { color: var(--text-muted); }

        textarea.form-control { resize: vertical; min-height: 100px; }

        select.form-control option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-hint {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .form-error {
            font-size: 0.8rem;
            color: var(--danger);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Image upload */
        .image-upload-area {
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            background: rgba(255,255,255,0.02);
        }

        .image-upload-area:hover {
            border-color: var(--accent);
            background: rgba(0, 212, 255, 0.03);
        }

        .image-upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .image-preview {
            max-width: 180px;
            max-height: 180px;
            border-radius: 10px;
            border: 1px solid var(--border);
            object-fit: cover;
            margin-top: 10px;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
        }

        .alert ul { margin: 6px 0 0 18px; }
        .alert ul li { margin-bottom: 2px; }

        /* ===== TABLE (for category list) ===== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-weight: 400;
        }

        .data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .data-table tr:hover td { background: rgba(0, 212, 255, 0.03); }

        .table-wrap {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        /* ===== SHOW PAGE ===== */
        .product-show {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .product-show { grid-template-columns: 1fr; }
            .products-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
            .navbar { padding: 0 1rem; }
            .main-container { padding: 1.5rem 1rem 3rem; }
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 4rem;
            color: rgba(0, 212, 255, 0.15);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.3rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        /* ===== DIVIDER ===== */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 2rem 0;
        }

        /* ===== GLOW LINE ===== */
        .glow-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            opacity: 0.5;
            margin: 2rem 0;
        }

        /* ===== PRODUCT SHOW ===== */
        .show-img-wrap {
            background: linear-gradient(135deg, var(--bg-secondary), var(--bg-card));
            border: 1px solid var(--border);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            width: 100%;
            max-width: 520px;
            min-height: 420px;
            margin: 0 auto;
            padding: 1.5rem;
            box-sizing: border-box;
        }

        .show-img-wrap img {
            display: block;
            max-width: 90%;
            max-height: calc(100% - 2rem);
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 12px;
        }

        .show-info { display: flex; flex-direction: column; gap: 1.25rem; }

        .info-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-family: 'Orbitron', monospace;
            font-size: 0.6rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .info-value {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            color: var(--text-primary);
            line-height: 1.5;
        }

        .info-price {
            font-family: 'Orbitron', monospace;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            text-shadow: 0 0 20px var(--accent-glow);
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="/Product" class="navbar-brand">
        <div class="brand-icon">📱</div>
        <div>
            <div class="brand-name">Púc Púc Shop</div>
            <span class="brand-sub">Premium Tech</span>
        </div>
    </a>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="/Product" <?php echo (strpos($_SERVER['REQUEST_URI'], '/Product') !== false && strpos($_SERVER['REQUEST_URI'], '/add') === false && strpos($_SERVER['REQUEST_URI'], '/edit') === false) ? 'class="active"' : ''; ?>>
                <i class="fas fa-mobile-alt"></i> Sản Phẩm
            </a>
        </li>
        <li class="nav-item">
            <a href="/Category/list" <?php echo strpos($_SERVER['REQUEST_URI'], '/Category') !== false ? 'class="active"' : ''; ?>>
                <i class="fas fa-tags"></i> Danh Mục
            </a>
        </li>
    </ul>

    <div class="nav-actions">
        <a href="/Product/add" class="btn-nav-primary">
            <i class="fas fa-plus"></i> Thêm Sản Phẩm
        </a>
    </div>
</nav>

<div class="main-container">