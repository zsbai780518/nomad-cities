<?php $pageTitle = '新增城市'; ?>
<?php require __DIR__ . '/../../layouts/admin-header.php'; ?>

<h2 class="page-title" style="margin-bottom: 1.5rem;">🏙️ 新增城市</h2>

<form method="POST" action="/admin/cities/create" class="admin-form">
    <h3>基本信息</h3>
    <div class="form-row">
        <div class="form-group">
            <label>中文名 *</label>
            <input type="text" name="name_zh" required>
        </div>
        <div class="form-group">
            <label>英文名 *</label>
            <input type="text" name="name_en" required>
        </div>
        <div class="form-group">
            <label>国家 *</label>
            <input type="text" name="country" required>
        </div>
        <div class="form-group">
            <label>国家代码 (ISO)</label>
            <input type="text" name="country_code" maxlength="2" placeholder="CN">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>大洲 *</label>
            <select name="continent" required>
                <option value="Asia">Asia</option>
                <option value="Europe">Europe</option>
                <option value="North America">North America</option>
                <option value="South America">South America</option>
                <option value="Africa">Africa</option>
                <option value="Oceania">Oceania</option>
            </select>
        </div>
        <div class="form-group">
            <label>综合评分 (0-5)</label>
            <input type="number" name="overall_score" step="0.1" min="0" max="5" value="0">
        </div>
        <div class="form-group">
            <label>状态</label>
            <select name="status">
                <option value="1">显示</option>
                <option value="0">隐藏</option>
            </select>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 1rem;">
        <label>一句话简介</label>
        <textarea name="summary" rows="2" placeholder="简短描述这个城市的特点..."></textarea>
    </div>

    <h3 style="margin-top: 1.5rem;">指标数据</h3>
    <div class="form-row">
        <div class="form-group">
            <label>月生活成本 (USD)</label>
            <input type="number" name="cost_of_living" step="0.01" value="0">
        </div>
        <div class="form-group">
            <label>网速 (Mbps)</label>
            <input type="number" name="internet_speed" step="0.1" value="0">
        </div>
        <div class="form-group">
            <label>安全评分 (0-5)</label>
            <input type="number" name="safety_score" step="0.1" min="0" max="5" value="0">
        </div>
        <div class="form-group">
            <label>空气质量 (AQI)</label>
            <input type="number" name="air_quality" step="0.1" value="0">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>年均温度 (°C)</label>
            <input type="number" name="temperature_avg" step="0.1" value="0">
        </div>
        <div class="form-group">
            <label>湿度 (%)</label>
            <input type="number" name="humidity" min="0" max="100" value="0">
        </div>
        <div class="form-group">
            <label>夜生活 (0-5)</label>
            <input type="number" name="nightlife" step="0.1" min="0" max="5" value="0">
        </div>
        <div class="form-group">
            <label>步行友好 (0-5)</label>
            <input type="number" name="walkability" step="0.1" min="0" max="5" value="0">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>英语普及度 (0-5)</label>
            <input type="number" name="english_proficiency" step="0.1" min="0" max="5" value="0">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">创建城市</button>
        <a href="/admin/cities" class="btn btn-outline">取消</a>
    </div>
</form>

<?php require __DIR__ . '/../../layouts/admin-footer.php'; ?>
