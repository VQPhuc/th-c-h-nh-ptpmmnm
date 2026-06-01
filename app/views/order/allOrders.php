<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="font-weight-bold">⚙️ Quản lý đơn hàng (Admin)</h2>
    <span class="badge badge-success px-3 py-2 font-weight-bold" style="background:#10b981;">ADMINISTRATOR</span>
</div>

<?php if (empty($orders)): ?>
    <div class="card shadow-sm border-0" style="border-radius:12px;">
        <div class="card-body text-center py-5" style="background:#1c1c1f;">
            <span style="font-size:4rem;">📦</span>
            <h4 class="mt-3 text-muted">Hiện tại chưa có đơn hàng nào hệ thống.</h4>
        </div>
    </div>
<?php else: ?>
    <div class="card shadow-lg border-0" style="border-radius:12px; overflow:hidden;">
        <div class="card-body p-0" style="background:#1c1c1f;">
            <div class="table-responsive">
                <table class="table table-hover mb-0 text-white" style="background:#1c1c1f;">
                    <thead style="background:#27272a; color:#fff;">
                        <tr>
                            <th class="border-0">Mã đơn</th>
                            <th class="border-0">Tài khoản đặt</th>
                            <th class="border-0">Người nhận</th>
                            <th class="border-0">Ngày đặt</th>
                            <th class="border-0" style="width: 250px;">Trạng thái cập nhật</th>
                            <th class="border-0 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr style="border-bottom: 1px solid #2d2d30;">
                                <td class="align-middle font-weight-bold" style="color:#10b981;">#<?php echo $order->id; ?></td>
                                <td class="align-middle text-info"><?php echo htmlspecialchars($order->username ?? 'Khách vãng lai', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="align-middle">
                                    <div class="font-weight-bold"><?php echo htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($order->phone, ENT_QUOTES, 'UTF-8'); ?></small>
                                </td>
                                <td class="align-middle text-muted"><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                                <td class="align-middle">
                                    <form method="POST" action="/webbanhang/Order/updateStatus/<?php echo $order->id; ?>" class="d-flex align-items-center m-0">
                                        <select name="status" class="form-control form-control-sm mr-2" style="background:#27272a; color:#fff; border-color:#3f3f46; border-radius:6px;">
                                            <?php foreach ($statusLabels as $val => $label): ?>
                                                <option value="<?php echo $val; ?>" <?php echo $order->status === $val ? 'selected' : ''; ?>>
                                                    <?php echo $label; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success font-weight-bold" style="background:#10b981; border-color:#10b981;">Lưu</button>
                                    </form>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="/webbanhang/Order/detail/<?php echo $order->id; ?>" class="btn btn-outline-success btn-sm font-weight-bold">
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
