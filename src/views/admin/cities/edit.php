<?php $pageTitle = '编辑城市'; ?>
<?php require __DIR__ . '/../../layouts/admin-header.php'; ?>

<h2 class="page-title" style="margin-bottom: 1.5rem;">🏙️ 编辑城市</h2>

<form method="POST" action="/admin/cities/<?php echo $city['id']; ?>/update" class="admin-form">
    <div class="form-row">
        <div class="form-group">
            <label>中文名</label>
            <input type="text" name="name_zh" value="<?php echo htmlspecialchars($city['name_zh']); ?>" required>
        </div>
        <div class="form-group">
            <label>英文名</label>
            <input type="text" name="name_en" value="<?php echo htmlspecialchars($city['name_en']); ?>" required>
        </div>
        <div class="form-group">
            <label>国家</label>
            <input type="text" name="country" value="<?php echo htmlspecialchars($city['country']); ?>" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>综合评分 (0-5)</label>
            <input type="number" name="overall_score" step="0.1" min="0" max="5" value="<?php echo $city['overall_score']; ?>">
        </div>
        <div class="form-group">
            <label>状态</label>
            <select name="status">
                <option value="1" <?php echo $city['status'] == 1 ? 'selected' : ''; ?>>显示</option>
                <option value="0" <?php echo $city['status'] == 0 ? 'selected' : ''; ?>>隐藏</option>
            </select>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 1rem;">
        <label>一句话简介</label>
        <textarea name="summary" rows="2"><?php echo htmlspecialchars($city['summary'] ?? ''); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">保存更改</button>
        <a href="/admin/cities" class="btn btn-outline">取消</a>
    </div>
</form>

<?php require __DIR__ . '/../../layouts/admin-footer.php'; ?>
