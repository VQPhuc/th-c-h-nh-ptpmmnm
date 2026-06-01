<?php include 'app/views/shares/header.php'; ?>

<h2 class="font-weight-bold mb-4">📋 Đơn hàng của tôi</h2>

<?php if (empty($orders)): ?>
    <div class="card shadow-sm border-0" style="border-radius:12px; overflow:hidden;">
        <div class="card-body text-center py-5" style="background:#1c1c1f;">
            <span style="font-size:4rem;">📦</span>
            <h4 class="mt-3 text-muted">Bạn chưa đặt đơn hàng nào.</h4>
            <a href="/webbanhang/Product" class="btn btn-success mt-3" style="background:#10b981; border-color:#10b981;">🛍️ Mua sắm ngay</a>
        </div>
    </div>
<?php else: ?>
    <div class="card shadow-lg border-0" style="border-radius:12px; overflow:hidden;">
        <div class="card-body p-0" style="background:#1c1c1f;">
            <div class="table-responsive">
                <table class="table table-hover mb-0 text-white" style="background:#1c1c1f;">
                    <thead style="background:#27272a; color:#fff;">
                        <tr>
                            <th class="border-0">Mã đơn hàng</th>
                            <th class="border-0">Ngày đặt</th>
                            <th class="border-0">Người nhận</th>
                            <th class="border-0">Số điện thoại</th>
                            <th class="border-0">Trạng thái</th>
                            <th class="border-0 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr style="border-bottom: 1px solid #2d2d30;">
                                <td class="align-middle font-weight-bold" style="color:#10b981;">#<?php echo $order->id; ?></td>
                                <td class="align-middle text-muted"><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                                <td class="align-middle"><?php echo htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="align-middle text-muted"><?php echo htmlspecialchars($order->phone, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="align-middle">
                                    <span class="badge badge-<?php echo $statusColors[$order->status] ?? 'secondary'; ?> px-3 py-2 font-weight-bold">
                                        <?php echo $statusLabels[$order->status] ?? $order->status; ?>
                                    </span>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="/webbanhang/Order/detail/<?php echo $order->id; ?>" class="btn btn-success btn-sm font-weight-bold" style="background:#10b981; border-color:#10b981;">
                                        🔍 Chi tiết
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
