<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Danh sách sản phẩm</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0a0a0a;color:#f0f0f0;font-family:'Inter',sans-serif;font-weight:300;min-height:100vh}
.nav{display:flex;align-items:center;justify-content:space-between;padding:0 40px;height:60px;background:#0d0d0d;border-bottom:1px solid rgba(255,255,255,0.07)}
.brand{font-family:'Rajdhani',sans-serif;font-size:1.3rem;font-weight:700;color:#22c55e;letter-spacing:2px;text-decoration:none}
.brand span{color:#f0f0f0}
.btn-add{display:inline-flex;align-items:center;gap:6px;padding:7px 18px;background:#22c55e;color:#000;border-radius:7px;text-decoration:none;font-size:0.8rem;font-weight:600}
.btn-add:hover{background:#4ade80}
.container{max-width:1100px;margin:0 auto;padding:44px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;padding-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06)}
.page-title{font-family:'Rajdhani',sans-serif;font-size:1.8rem;font-weight:700;letter-spacing:1px;text-transform:uppercase}
.page-title span{color:#22c55e}
.badge{font-size:0.7rem;padding:3px 12px;border-radius:20px;background:rgba(34,197,94,0.1);color:#22c55e;border:1px solid rgba(34,197,94,0.25)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px}
.card{background:#161616;border:1px solid rgba(255,255,255,0.06);border-radius:12px;overflow:hidden;transition:border-color .2s,transform .2s}
.card:hover{border-color:rgba(34,197,94,0.25);transform:translateY(-3px)}
.card-img{height:190px;background:#1c1c1c;overflow:hidden;display:flex;align-items:center;justify-content:center}
.card-img img{width:100%;height:100%;object-fit:cover;transition:transform .35s}
.card:hover .card-img img{transform:scale(1.05)}
.no-img{color:#444;font-size:0.72rem;letter-spacing:1px;text-transform:uppercase;text-align:center}
.card-body{padding:18px}
.card-name{font-family:'Rajdhani',sans-serif;font-size:1.05rem;font-weight:600;margin-bottom:5px}
.card-desc{font-size:0.78rem;color:#888;line-height:1.5;margin-bottom:10px}
.card-price{font-family:'Rajdhani',sans-serif;font-size:1.1rem;font-weight:700;color:#22c55e}
.card-actions{display:flex;gap:8px;padding:12px 18px;border-top:1px solid rgba(255,255,255,0.05)}
.act{flex:1;text-align:center;padding:7px;border-radius:6px;font-size:0.75rem;font-weight:500;text-decoration:none;cursor:pointer;border:none;font-family:'Inter',sans-serif;transition:background .2s,color .2s}
.act-edit{background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.22);color:#22c55e}
.act-edit:hover{background:#22c55e;color:#000}
.act-del{background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.18);color:#f87171}
.act-del:hover{background:#ef4444;color:#fff}
.empty{text-align:center;padding:80px 24px;color:#444}
.empty h2{font-family:'Rajdhani',sans-serif;font-size:1.3rem;letter-spacing:1px;margin:14px 0 8px;color:#666}
.empty p{font-size:0.84rem;margin-bottom:24px}
.empty-btn{display:inline-flex;padding:10px 24px;background:#22c55e;color:#000;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.85rem}
</style>
</head>
<body>

<nav class="nav">
  <a href="/project1/Product/list" class="brand">SHOP<span>ADMIN</span></a>
  <a href="/project1/Product/add" class="btn-add">+ Thêm sản phẩm</a>
</nav>

<div class="container">
  <div class="page-header">
    <h1 class="page-title">Danh sách <span>Sản phẩm</span></h1>
    <?php if (!empty($products)): ?>
    <span class="badge"><?php echo count($products); ?> sản phẩm</span>
    <?php endif; ?>
  </div>

  <?php if (empty($products)): ?>
  <div class="empty">
    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
    <h2>Chưa có sản phẩm nào</h2>
    <p>Bắt đầu bằng cách thêm sản phẩm đầu tiên</p>
    <a href="/project1/Product/add" class="empty-btn">+ Thêm sản phẩm</a>
  </div>
  <?php else: ?>
  <div class="grid">
    <?php foreach ($products as $product): ?>
    <div class="card">
      <div class="card-img">
        <?php if ($product->getImage()): ?>
          <img src="<?php echo htmlspecialchars($product->getImage(), ENT_QUOTES, 'UTF-8'); ?>"
               alt="<?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>">
        <?php else: ?>
          <div class="no-img">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" style="margin-bottom:6px"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <div>Chưa có ảnh</div>
          </div>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <div class="card-name"><?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="card-desc"><?php echo htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="card-price"><?php echo number_format($product->getPrice(), 0, ',', '.'); ?> đ</div>
      </div>
      <div class="card-actions">
        <a href="/project1/Product/edit/<?php echo $product->getID(); ?>" class="act act-edit">✎ Sửa</a>
        <a href="/project1/Product/delete/<?php echo $product->getID(); ?>"
           class="act act-del"
           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">✕ Xóa</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

</body>
</html>