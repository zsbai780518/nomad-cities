<?php $pageTitle = '用户管理'; ?>
<?php require __DIR__ . '/../../layouts/admin-header.php'; ?>

<h2 class="page-title" style="margin-bottom: 1.5rem;">👥 用户管理</h2>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>用户名</th>
            <th>邮箱</th>
            <th>角色</th>
            <th>状态</th>
            <th>注册时间</th>
            <th>最后登录</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge badge-warning">管理员</span>
                    <?php else: ?>
                        <span class="badge badge-success">用户</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user['status']): ?>
                        <span class="badge badge-success">正常</span>
                    <?php else: ?>
                        <span class="badge badge-danger">封禁</span>
                    <?php endif; ?>
                </td>
                <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                <td><?php echo $user['last_login'] ? date('Y-m-d H:i', strtotime($user['last_login'])) : '从未'; ?></td>
                <td>
                    <?php if ($user['role'] !== 'admin'): ?>
                        <a href="/admin/users/<?php echo $user['id']; ?>/toggle" class="btn btn-sm btn-outline">
                            <?php echo $user['status'] ? '封禁' : '解封'; ?>
                        </a>
                    <?php else: ?>
                        <span style="color: var(--text-light); font-size: 0.8rem;">不可操作</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../../layouts/admin-footer.php'; ?>
