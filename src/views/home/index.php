<?php $pageTitle = '首页'; ?>

<section class="hero">
    <div class="container">
        <h1>发现全球最适合远程工作的城市</h1>
        <p>基于生活成本、网速、安全、气候等维度，为你找到理想的数字游民目的地</p>
    </div>
</section>

<main class="main-content">
    <div class="container">
        <!-- Filters -->
        <form class="filters-bar" method="GET" action="/">
            <div class="filter-group">
                <label>大洲</label>
                <select name="continent">
                    <option value="">全部</option>
                    <?php foreach ($continents as $c): ?>
                        <option value="<?php echo htmlspecialchars($c['continent']); ?>"
                            <?php echo ($_GET['continent'] ?? '') === $c['continent'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['continent']); ?> (<?php echo $c['count']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>月成本 ≥ ($)</label>
                <input type="number" name="cost_min" value="<?php echo htmlspecialchars($_GET['cost_min'] ?? ''); ?>" placeholder="最低">
            </div>
            <div class="filter-group">
                <label>月成本 ≤ ($)</label>
                <input type="number" name="cost_max" value="<?php echo htmlspecialchars($_GET['cost_max'] ?? ''); ?>" placeholder="最高">
            </div>
            <div class="filter-group">
                <label>安全 ≥</label>
                <input type="number" name="safety_min" step="0.5" max="5" value="<?php echo htmlspecialchars($_GET['safety_min'] ?? ''); ?>" placeholder="0-5">
            </div>
            <div class="filter-group">
                <label>网速 ≥ (Mbps)</label>
                <input type="number" name="internet_min" value="<?php echo htmlspecialchars($_GET['internet_min'] ?? ''); ?>" placeholder="Mbps">
            </div>
            <div class="filter-group">
                <label>排序</label>
                <select name="sort">
                    <option value="overall_score" <?php echo ($_GET['sort'] ?? '') === 'overall_score' ? 'selected' : ''; ?>>综合评分</option>
                    <option value="cost_of_living" <?php echo ($_GET['sort'] ?? '') === 'cost_of_living' ? 'selected' : ''; ?>>生活成本</option>
                    <option value="internet_speed" <?php echo ($_GET['sort'] ?? '') === 'internet_speed' ? 'selected' : ''; ?>>网速</option>
                    <option value="safety_score" <?php echo ($_GET['sort'] ?? '') === 'safety_score' ? 'selected' : ''; ?>>安全评分</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="align-self: flex-end;">筛选</button>
            <a href="/" class="btn btn-outline" style="align-self: flex-end;">重置</a>
        </form>

        <!-- City Grid -->
        <?php if (empty($result['data'])): ?>
            <p style="text-align:center; color: var(--text-light); padding: 3rem;">没有找到匹配的城市，试试其他筛选条件？</p>
        <?php else: ?>
            <div class="city-grid">
                <?php foreach ($result['data'] as $city): ?>
                    <a href="/city/<?php echo $city['id']; ?>" class="city-card">
                        <div class="city-card-cover">
                            🌆
                            <span class="city-card-score">⭐ <?php echo number_format($city['overall_score'], 1); ?></span>
                        </div>
                        <div class="city-card-body">
                            <div class="city-card-name"><?php echo htmlspecialchars($city['name_zh']); ?></div>
                            <div class="city-card-country"><?php echo htmlspecialchars($city['name_en']); ?>, <?php echo htmlspecialchars($city['country']); ?></div>
                            <div class="city-card-summary"><?php echo htmlspecialchars($city['summary'] ?? ''); ?></div>
                            <div class="city-card-metrics">
                                <?php if ($city['cost_of_living']): ?>
                                    <span class="metric-tag cost">$<?php echo number_format($city['cost_of_living']); ?>/月</span>
                                <?php endif; ?>
                                <?php if ($city['internet_speed']): ?>
                                    <span class="metric-tag internet">📶 <?php echo $city['internet_speed']; ?> Mbps</span>
                                <?php endif; ?>
                                <?php if ($city['safety_score']): ?>
                                    <span class="metric-tag safety">🛡️ <?php echo number_format($city['safety_score'], 1); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($result['last_page'] > 1): ?>
                <div class="pagination">
                    <?php if ($result['page'] > 1): ?>
                        <a href="?page=<?php echo $result['page'] - 1; ?>&<?php echo http_build_query(array_intersect_key($_GET, array_flip(['q','continent','cost_min','cost_max','safety_min','internet_min','sort']))); ?>">上一页</a>
                    <?php endif; ?>
                    <span class="active"><?php echo $result['page']; ?> / <?php echo $result['last_page']; ?></span>
                    <?php if ($result['page'] < $result['last_page']): ?>
                        <a href="?page=<?php echo $result['page'] + 1; ?>&<?php echo http_build_query(array_intersect_key($_GET, array_flip(['q','continent','cost_min','cost_max','safety_min','internet_min','sort']))); ?>">下一页</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>
