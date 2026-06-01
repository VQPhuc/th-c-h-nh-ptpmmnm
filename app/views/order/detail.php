<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="font-weight-bold">🧾 Chi tiết đơn hàng #<?php echo $order->id; ?></h3>
    <?php if (SessionHelper::isAdmin()): ?>
        <a href="/webbanhang/Order/allOrders" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
    <?php else: ?>
        <a href="/webbanhang/Order/myOrders" class="btn btn-outline-secondary btn-sm">← Đơn hàng của tôi</a>
    <?php endif; ?>
</div>

<div class="row">
    <!-- Thông tin đơn hàng -->
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-dark text-white"><strong>📌 Thông tin đơn hàng</strong></div>
            <div class="card-body">
                <p><strong>Mã đơn:</strong> #<?php echo $order->id; ?></p>
                <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></p>
                <p><strong>Người nhận:</strong> <?php echo htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>SĐT:</strong> <?php echo htmlspecialchars($order->phone, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order->address, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Trạng thái:</strong>
                    <span class="badge badge-<?php echo $statusColors[$order->status] ?? 'secondary'; ?> px-3 py-2">
                        <?php echo $statusLabels[$order->status] ?? $order->status; ?>
                    </span>
                </p>
            </div>
        </div>

        <!-- Admin: cập nhật trạng thái -->
        <?php if (SessionHelper::isAdmin()): ?>
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark"><strong>⚙️ Cập nhật trạng thái</strong></div>
            <div class="card-body">
                <form method="POST" action="/webbanhang/Order/updateStatus/<?php echo $order->id; ?>">
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <?php foreach ($statusLabels as $val => $label): ?>
                            <option value="<?php echo $val; ?>" <?php echo $order->status === $val ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning btn-block font-weight-bold">
                        💾 Lưu trạng thái
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Danh sách sản phẩm -->
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white"><strong>🛍️ Sản phẩm trong đơn</strong></div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-center">SL</th>
                            <th class="text-right">Đơn giá</th>
                            <th class="text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php foreach ($items as $item): ?>
                        <?php $subtotal = $item->price * $item->quantity; $total += $subtotal; ?>
                        <tr>
                            <td>
                                <?php if ($item->image): ?>
                                    <img src="/webbanhang/<?php echo htmlspecialchars($item->image, ENT_QUOTES, 'UTF-8'); ?>"
                                         style="width:40px;height:40px;object-fit:cover;border-radius:4px;" class="mr-2">
                                <?php endif; ?>
                                <?php echo htmlspecialchars($item->product_name ?? 'Sản phẩm đã xóa', ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td class="text-center"><?php echo $item->quantity; ?></td>
                            <td class="text-right"><?php echo number_format($item->price, 0, ',', '.'); ?>đ</td>
                            <td class="text-right"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <th colspan="3" class="text-right">Tổng cộng:</th>
                            <th class="text-right"><?php echo number_format($total, 0, ',', '.'); ?>đ</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
