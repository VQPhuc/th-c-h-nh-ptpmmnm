<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thêm sản phẩm</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0a0a0a;color:#f0f0f0;font-family:'Inter',sans-serif;font-weight:300;min-height:100vh}
.nav{display:flex;align-items:center;justify-content:space-between;padding:0 40px;height:60px;background:#0d0d0d;border-bottom:1px solid rgba(255,255,255,0.07)}
.brand{font-family:'Rajdhani',sans-serif;font-size:1.3rem;font-weight:700;color:#22c55e;letter-spacing:2px;text-decoration:none}
.brand span{color:#f0f0f0}
.nav-back{display:inline-flex;align-items:center;gap:6px;padding:6px 16px;border:1px solid rgba(34,197,94,0.3);border-radius:6px;color:#22c55e;text-decoration:none;font-size:0.8rem;font-weight:500}
.nav-back:hover{background:rgba(34,197,94,0.08)}
.container{max-width:640px;margin:0 auto;padding:44px 24px}
.page-title{font-family:'Rajdhani',sans-serif;font-size:1.8rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06)}
.page-title span{color:#22c55e}
.form-card{background:#161616;border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:36px}
.fg{margin-bottom:22px}
label{display:block;font-size:0.72rem;font-weight:500;text-transform:uppercase;letter-spacing:1px;color:#22c55e;margin-bottom:8px}
input[type=text],input[type=number],textarea{width:100%;background:#1c1c1c;border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:11px 15px;color:#f0f0f0;font-family:'Inter',sans-serif;font-size:0.88rem;outline:none;transition:border-color .2s,box-shadow .2s}
input:focus,textarea:focus{border-color:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,0.12)}
textarea{resize:vertical;min-height:90px}
input[type=file]{width:100%;background:#1c1c1c;border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:9px 14px;color:#888;font-size:0.85rem;cursor:pointer}
input[type=file]::file-selector-button{background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);border-radius:5px;color:#22c55e;padding:5px 14px;font-size:0.78rem;font-weight:500;cursor:pointer;margin-right:12px}
input[type=file]::file-selector-button:hover{background:#22c55e;color:#000}
.img-preview{display:none;margin-top:12px;border-radius:8px;overflow:hidden;border:1px solid rgba(34,197,94,0.3);width:fit-content}
.img-preview img{width:150px;height:150px;object-fit:cover;display:block}
.btn-submit{display:inline-flex;align-items:center;gap:8px;padding:11px 28px;background:#22c55e;color:#000;border:none;border-radius:8px;font-family:'Inter',sans-serif;font-size:0.85rem;font-weight:600;cursor:pointer;transition:background .2s,transform .15s}
.btn-submit:hover{background:#4ade80;transform:translateY(-1px)}
.error-list{background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:14px 18px;margin-bottom:22px;list-style:none}
.error-list li{color:#f87171;font-size:0.84rem;padding:2px 0}
.error-list li::before{content:'⚠ '}
</style>
<script>
function validateForm(){
  var name=document.getElementById('name').value;
  var price=document.getElementById('price').value;
  var errors=[];
  if(name.length<5||name.length>100) errors.push('Tên sản phẩm phải có từ 5 đến 100 ký tự.');
  if(price<=0||isNaN(price)) errors.push('Giá phải là một số dương lớn hơn 0.');
  if(errors.length>0){alert(errors.join('\n'));return false;}
  return true;
}
function previewImage(input){
  var wrap=document.getElementById('img-preview');
  var img=document.getElementById('preview-img');
  if(input.files&&input.files[0]){
    var r=new FileReader();
    r.onload=function(e){img.src=e.target.result;wrap.style.display='block';};
    r.readAsDataURL(input.files[0]);
  }
}
</script>
</head>
<body>

<nav class="nav">
  <a href="/project1/Product/list" class="brand">SHOP<span>ADMIN</span></a>
  <a href="/project1/Product/list" class="nav-back">← Quay lại</a>
</nav>

<div class="container">
  <h1 class="page-title">Thêm <span>Sản phẩm mới</span></h1>

  <div class="form-card">
    <?php if (!empty($errors)): ?>
    <ul class="error-list">
      <?php foreach ($errors as $error): ?>
      <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <form method="POST" action="/project1/Product/add" onsubmit="return validateForm();" enctype="multipart/form-data">
      <div class="fg">
        <label for="name">Tên sản phẩm</label>
        <input type="text" id="name" name="name" placeholder="Nhập tên sản phẩm..." required>
      </div>
      <div class="fg">
        <label for="description">Mô tả</label>
        <textarea id="description" name="description" placeholder="Mô tả sản phẩm..." required></textarea>
      </div>
      <div class="fg">
        <label for="price">Giá (VNĐ)</label>
        <input type="number" id="price" name="price" step="1000" placeholder="0" required>
      </div>
      <div class="fg">
        <label for="image">Hình ảnh sản phẩm</label>
        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
        <div id="img-preview" class="img-preview">
          <img id="preview-img" src="" alt="Preview">
        </div>
      </div>
      <button type="submit" class="btn-submit">+ Thêm sản phẩm</button>
    </form>
  </div>
</div>

</body>
</html>