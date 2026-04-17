<?php $pageTitle = '城市管理'; ?>
<?php require __DIR__ . '/../../layouts/admin-header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2 class="page-title" style="margin: 0;">🏙️ 城市管理</h2>
    <a href="/admin/cities/create" class="btn btn-primary">+ 新增城市</a>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>中文名</th>
            <th>英文名</th>
            <th>国家</th>
            <th>大洲</th>
            <th>评分</th>
            <th>月成本</th>
            <th>网速</th>
            <th>安全</th>
            <th>状态</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($result['data'] as $city): ?>
            <tr>
                <td><?php echo $city['id']; ?></td>
                <td><?php echo htmlspecialchars($city['name_zh']); ?></td>
                <td><?php echo htmlspecialchars($city['name_en']); ?></td>
                <td><?php echo htmlspecialchars($city['country']); ?></td>
                <td><?php echo htmlspecialchars($city['continent']); ?></td>
                <td>⭐ <?php echo number_format($city['overall_score'], 1); ?></td>
                <td>$<?php echo number_format($city['cost_of_living'] ?? 0); ?></td>
                <td><?php echo $city['internet_speed'] ?? '-'; ?> Mbps</td>
                <td><?php echo number_format($city['safety_score'] ?? 0, 1); ?></td>
                <td>
                    <?php if ($city['status']): ?>
                        <span class="badge badge-success">显示</span>
                    <?php else: ?>
                        <span class="badge badge-danger">隐藏</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/admin/cities/<?php echo $city['id']; ?>/edit" class="btn btn-sm btn-outline">编辑</a>
                    <a href="/admin/cities/<?php echo $city['id']; ?>/delete" class="btn btn-sm btn-danger"
                       onclick="return confirm('确定删除 <?php echo htmlspecialchars($city['name_zh']); ?>？')">删除</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($result['last_page'] > 1): ?>
    <div class="pagination" style="margin-top: 1.5rem;">
        <?php if ($result['page'] > 1): ?>
            <a href="?page=<?php echo $result['page'] - 1; ?>">上一页</a>
        <?php endif; ?>
        <span class="active"><?php echo $result['page']; ?> / <?php echo $result['last_page']; ?></span>
        <?php if ($result['page'] < $result['last_page']): ?>
            <a href="?page=<?php echo $result['page'] + 1; ?>">下一页</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../../layouts/admin-footer.php'; ?>
