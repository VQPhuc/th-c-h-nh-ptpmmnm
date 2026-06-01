<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="font-weight-bold">👥 Quản lý người dùng</h2>
    <span class="badge badge-success px-3 py-2 font-weight-bold" style="background:#10b981;">ADMIN PANEL</span>
</div>

<div class="card shadow-lg border-0" style="border-radius:12px; overflow:hidden;">
    <div class="card-body p-0" style="background:#1c1c1f;">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-white" style="background:#1c1c1f;">
                <thead style="background:#27272a; color:#fff;">
                    <tr>
                        <th class="border-0">ID</th>
                        <th class="border-0">Avatar</th>
                        <th class="border-0">Username</th>
                        <th class="border-0">Họ và tên</th>
                        <th class="border-0">Email</th>
                        <th class="border-0">Vai trò</th>
                        <th class="border-0">Xác thực</th>
                        <th class="border-0 text-center">Trạng thái</th>
                        <th class="border-0 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr style="border-bottom: 1px solid #2d2d30;">
                            <td class="align-middle text-muted"><?php echo $u->id; ?></td>
                            <td class="align-middle">
                                <?php if (!empty($u->avatar) && file_exists($u->avatar)): ?>
                                    <img src="/webbanhang/<?php echo htmlspecialchars($u->avatar, ENT_QUOTES, 'UTF-8'); ?>"
                                         style="width:36px; height:36px; border-radius:50%; object-fit:cover; border: 1px solid #2d2d30;">
                                <?php else: ?>
                                    <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:36px; height:36px; border: 1px solid #3f3f46; font-size: 1.1rem;">
                                        👤
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle font-weight-bold" style="color:#10b981;"><?php echo htmlspecialchars($u->username, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="align-middle"><?php echo htmlspecialchars($u->fullname, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="align-middle text-muted small"><?php echo htmlspecialchars($u->email ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="align-middle">
                                <span class="badge badge-<?php echo ($u->role === 'admin') ? 'danger' : 'secondary'; ?> px-2 py-1">
                                    <?php echo strtoupper($u->role); ?>
                                </span>
                                <!-- Nút đổi vai trò -->
                                <a href="/webbanhang/account/toggleRole/<?php echo $u->id; ?>" 
                                   class="btn btn-sm btn-outline-success border-0 p-0 ml-1 font-weight-bold" 
                                   style="font-size: 0.75rem;"
                                   onclick="return confirm('Bạn có chắc chắn muốn thay đổi vai trò của tài khoản này?')">
                                    [Thay đổi]
                                </a>
                            </td>
                            <td class="align-middle">
                                <?php if ($u->is_verified == 1): ?>
                                    <span class="badge badge-success font-weight-bold px-2 py-1" style="background-color:#10b981;">Đã kích hoạt</span>
                                <?php else: ?>
                                    <span class="badge badge-warning text-dark font-weight-bold px-2 py-1">Chưa kích hoạt</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-center">
                                <?php if ($u->status === 'active'): ?>
                                    <span class="badge badge-success font-weight-bold px-2.5 py-1.5" style="border-radius:4px; font-size:0.8rem; background:#10b981;">✓ Hoạt động</span>
                                <?php else: ?>
                                    <span class="badge badge-danger font-weight-bold px-2.5 py-1.5" style="border-radius:4px; font-size:0.8rem;">🔒 Đã khóa</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-center">
                                <?php if ($u->status === 'active'): ?>
                                    <a href="/webbanhang/account/toggleLock/<?php echo $u->id; ?>" 
                                       class="btn btn-danger btn-sm font-weight-bold"
                                       onclick="return confirm('Bạn có muốn KHÓA tài khoản <?php echo $u->username; ?> không?')">
                                        🔒 Khóa
                                    </a>
                                <?php else: ?>
                                    <a href="/webbanhang/account/toggleLock/<?php echo $u->id; ?>" 
                                       class="btn btn-success btn-sm font-weight-bold" style="background:#10b981; border-color:#10b981;"
                                       onclick="return confirm('Bạn có muốn MỞ KHÓA tài khoản <?php echo $u->username; ?> không?')">
                                        🔓 Mở khóa
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
