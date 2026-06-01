<?php include 'app/views/shares/header.php'; ?>

<?php
$orderId = $_SESSION['last_order_id'] ?? substr(time(), -6);
$bankId = 'MB'; // MB Bank
$accountNo = '0987654321'; // Giả lập số tài khoản
$accountName = 'CÔNG TY TNHH PT SPORT';
$description = 'WB' . $orderId;
$qrUrl = 'https://img.vietqr.io/image/' . $bankId . '-' . $accountNo . '-compact2.png?amount=' . $total . '&addInfo=' . urlencode($description) . '&accountName=' . urlencode($accountName);
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow text-center border-0" style="border-radius: 16px; overflow: hidden;">
      <div class="card-header text-white" style="background:#10b981">
        <h4 class="mb-0">🏦 Chuyển khoản Ngân hàng</h4>
      </div>
      <div class="card-body p-4" style="background:#1c1c1f;">
        <p class="text-muted">Quét mã QR bằng App Ngân hàng của bạn để thanh toán tự động</p>

        <div style="background:#fff; border-radius:12px; padding:14px; display:inline-block; margin:10px auto; border:1px solid #2d2d30">
          <img src="<?php echo $qrUrl; ?>" alt="VietQR" width="220" height="220"
               onerror="this.outerHTML='<div style=\'padding:40px;color:#10b981\'>Không tải được mã QR. Vui lòng chuyển khoản thủ công.</div>'">
        </div>

        <div class="list-group mt-3 text-left border-0">
          <div class="list-group-item d-flex justify-content-between align-items-center" style="background:#27272a; border-color:#3f3f46; color:#fff;">
            <span>Ngân hàng</span>
            <strong>MB Bank (Quân Đội)</strong>
          </div>
          <div class="list-group-item d-flex justify-content-between align-items-center" style="background:#27272a; border-color:#3f3f46; color:#fff;">
            <span>Số tài khoản</span>
            <div>
              <strong id="acc-no"><?php echo $accountNo; ?></strong>
              <button class="btn btn-sm btn-outline-success ml-2 py-0" onclick="copyText('acc-no')">Sao chép</button>
            </div>
          </div>
          <div class="list-group-item d-flex justify-content-between align-items-center" style="background:#27272a; border-color:#3f3f46; color:#fff;">
            <span>Chủ tài khoản</span>
            <strong><?php echo $accountName; ?></strong>
          </div>
          <div class="list-group-item d-flex justify-content-between align-items-center" style="background:#27272a; border-color:#3f3f46; color:#fff;">
            <span>Số tiền</span>
            <strong class="text-success"><?php echo number_format($total, 0, ',', '.'); ?> VND</strong>
          </div>
          <div class="list-group-item d-flex justify-content-between align-items-center" style="background:#27272a; border-color:#3f3f46; color:#fff;">
            <span>Nội dung chuyển khoản</span>
            <div>
              <strong id="transfer-desc"><?php echo $description; ?></strong>
              <button class="btn btn-sm btn-outline-success ml-2 py-0" onclick="copyText('transfer-desc')">Sao chép</button>
            </div>
          </div>
          <div class="list-group-item d-flex justify-content-between align-items-center" style="background:#27272a; border-color:#3f3f46; color:#fff;">
            <span>Thời gian thanh toán còn lại</span>
            <strong class="text-danger" id="timer">15:00</strong>
          </div>
        </div>

        <div class="alert alert-warning mt-3 text-left" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3); color: #f59e0b;">
          ⚠️ <strong>Quan trọng:</strong> Hãy sao chép chính xác nội dung chuyển khoản <strong><?php echo $description; ?></strong> để hệ thống tự động duyệt đơn hàng.
        </div>

        <div class="d-flex gap-2 justify-content-center mt-4">
          <a href="/webbanhang/Product/orderConfirmation" class="btn btn-success btn-lg px-4" style="background:#10b981; border-color:#10b981;">
            ✅ Tôi đã chuyển khoản xong
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function copyText(elementId) {
  var text = document.getElementById(elementId).innerText;
  navigator.clipboard.writeText(text).then(function() {
    alert("Đã sao chép: " + text);
  }, function(err) {
    console.error('Lỗi khi sao chép: ', err);
  });
}

var secs = 900;
var iv = setInterval(function() {
  secs--;
  var el = document.getElementById('timer');
  if (!el) { clearInterval(iv); return; }
  if (secs <= 0) { el.textContent='Hết hạn'; el.style.color='red'; clearInterval(iv); return; }
  var m = String(Math.floor(secs/60)).padStart(2,'0');
  var s = String(secs%60).padStart(2,'0');
  el.textContent = m+':'+s;
  if (secs < 60) el.style.color='red';
}, 1000);
</script>

<?php include 'app/views/shares/footer.php'; ?>
