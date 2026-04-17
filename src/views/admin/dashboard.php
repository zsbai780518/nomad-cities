<?php $pageTitle = 'Dashboard'; ?>
<?php require __DIR__ . '/../layouts/admin-header.php'; ?>

<h2 class="page-title">📊 Dashboard</h2>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏙️</div>
        <div class="stat-value"><?php echo $stats['total_cities']; ?></div>
        <div class="stat-label">城市总数</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-value"><?php echo $stats['total_users']; ?></div>
        <div class="stat-label">注册用户</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-value"><?php echo $stats['total_ratings']; ?></div>
        <div class="stat-label">用户评价</div>
    </div>
</div>

<h3 style="margin: 1.5rem 0 1rem;">大洲分布</h3>
<table class="data-table">
    <thead>
        <tr>
            <th>大洲</th>
            <th>城市数量</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stats['cities_by_continent'] as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['continent']); ?></td>
                <td><?php echo $row['count']; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/admin-footer.php'; ?>
