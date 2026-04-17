<?php $pageTitle = $city['name_zh']; ?>

<main class="main-content">
    <div class="container">
        <a href="/" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">← 返回首页</a>

        <div class="city-detail" style="margin-top: 1rem;">
            <div class="city-detail-header">
                <h1><?php echo htmlspecialchars($city['name_zh']); ?> <?php echo htmlspecialchars($city['name_en']); ?></h1>
                <div class="country">📍 <?php echo htmlspecialchars($city['country']); ?> · <?php echo htmlspecialchars($city['continent']); ?></div>
                <div style="margin-top: 0.5rem;">
                    ⭐ 综合评分 <strong><?php echo number_format($city['overall_score'], 1); ?></strong> / 5.0
                </div>
            </div>

            <div class="city-detail-body">
                <p style="color: var(--text-light); margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($city['summary'] ?? ''); ?>
                </p>

                <?php if ($city['description']): ?>
                    <p style="margin-bottom: 1.5rem;"><?php echo nl2br(htmlspecialchars($city['description'])); ?></p>
                <?php endif; ?>

                <!-- Key Metrics -->
                <h3 style="margin-bottom: 0.5rem;">📊 城市指标</h3>
                <div class="metrics-grid">
                    <div class="metric-item">
                        <div class="label">月生活成本</div>
                        <div class="value">$<?php echo number_format($city['cost_of_living'] ?? 0); ?></div>
                        <div class="unit">USD</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">网速</div>
                        <div class="value"><?php echo $city['internet_speed'] ?? '-'; ?></div>
                        <div class="unit">Mbps</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">安全评分</div>
                        <div class="value"><?php echo number_format($city['safety_score'] ?? 0, 1); ?></div>
                        <div class="unit">/ 5.0</div>
                        <div class="score-bar">
                            <div class="fill <?php echo ($city['safety_score'] ?? 0) >= 4 ? 'high' : (($city['safety_score'] ?? 0) >= 3 ? 'medium' : 'low'); ?>"
                                 style="width: <?php echo (($city['safety_score'] ?? 0) / 5 * 100); ?>%"></div>
                        </div>
                    </div>
                    <div class="metric-item">
                        <div class="label">空气质量 (AQI)</div>
                        <div class="value"><?php echo $city['air_quality'] ?? '-'; ?></div>
                        <div class="unit">越低越好</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">年均温度</div>
                        <div class="value"><?php echo $city['temperature_avg'] ?? '-'; ?>°C</div>
                        <div class="unit">冬季 <?php echo $city['temperature_winter'] ?? '-'; ?>° / 夏季 <?php echo $city['temperature_summer'] ?? '-'; ?>°</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">湿度</div>
                        <div class="value"><?php echo $city['humidity'] ?? '-'; ?>%</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">夜生活</div>
                        <div class="value"><?php echo number_format($city['nightlife'] ?? 0, 1); ?></div>
                        <div class="unit">/ 5.0</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">步行友好</div>
                        <div class="value"><?php echo number_format($city['walkability'] ?? 0, 1); ?></div>
                        <div class="unit">/ 5.0</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">英语普及度</div>
                        <div class="value"><?php echo number_format($city['english_proficiency'] ?? 0, 1); ?></div>
                        <div class="unit">/ 5.0</div>
                    </div>
                    <div class="metric-item">
                        <div class="label">免签天数</div>
                        <div class="value"><?php echo $city['visa_free_days'] ?? '-'; ?></div>
                        <div class="unit">天 (中国护照)</div>
                    </div>
                </div>

                <!-- User Rating -->
                <div class="rating-section">
                    <h3>📝 用户评价</h3>

                    <?php if ($avgRating && $avgRating['total_reviews'] > 0): ?>
                        <p style="color: var(--text-light); margin-bottom: 1rem;">
                            共 <?php echo $avgRating['total_reviews']; ?> 条评价 ·
                            平均 <?php echo number_format($avgRating['avg_rating'], 1); ?> 星
                        </p>
                    <?php endif; ?>

                    <?php if (\Auth::check()): ?>
                        <form method="POST" action="/city/<?php echo $city['id']; ?>/rate" class="rating-form">
                            <input type="hidden" name="city_id" value="<?php echo $city['id']; ?>">

                            <div class="rating-field">
                                <label>综合评分</label>
                                <select name="overall_rating" required>
                                    <option value="">选择</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($userRating['overall_rating'] ?? 0) == $i ? 'selected' : ''; ?>><?php echo $i; ?> 星</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="rating-field">
                                <label>成本满意度</label>
                                <select name="cost_rating">
                                    <option value="">选择</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($userRating['cost_rating'] ?? 0) == $i ? 'selected' : ''; ?>><?php echo $i; ?> 星</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="rating-field">
                                <label>安全评分</label>
                                <select name="safety_rating">
                                    <option value="">选择</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($userRating['safety_rating'] ?? 0) == $i ? 'selected' : ''; ?>><?php echo $i; ?> 星</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="rating-field">
                                <label>网速评分</label>
                                <select name="internet_rating">
                                    <option value="">选择</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($userRating['internet_rating'] ?? 0) == $i ? 'selected' : ''; ?>><?php echo $i; ?> 星</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <textarea name="comment" placeholder="分享你的体验（选填）"><?php echo htmlspecialchars($userRating['comment'] ?? ''); ?></textarea>
                            <button type="submit" class="btn btn-primary">提交评价</button>
                        </form>
                    <?php else: ?>
                        <p style="color: var(--text-light);">
                            <a href="/login" style="color: var(--primary);">登录</a> 后提交评价
                        </p>
                    <?php endif; ?>

                    <!-- Reviews List -->
                    <?php if (!empty($ratings)): ?>
                        <div class="reviews">
                            <?php foreach ($ratings as $review): ?>
                                <div class="review-item">
                                    <div class="review-header">
                                        <span class="review-user">👤 <?php echo htmlspecialchars($review['username']); ?></span>
                                        <span class="review-date"><?php echo date('Y-m-d', strtotime($review['created_at'])); ?></span>
                                    </div>
                                    <?php if ($review['overall_rating']): ?>
                                        <div class="review-stars">
                                            <?php echo str_repeat('⭐', (int)$review['overall_rating']); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($review['comment']): ?>
                                        <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Similar Cities -->
                <?php if (!empty($similar)): ?>
                    <div class="similar-section">
                        <h3>🌍 相似城市</h3>
                        <div class="city-grid" style="margin-top: 1rem;">
                            <?php foreach ($similar as $sim): ?>
                                <a href="/city/<?php echo $sim['id']; ?>" class="city-card">
                                    <div class="city-card-cover">
                                        🌆
                                        <span class="city-card-score">⭐ <?php echo number_format($sim['overall_score'], 1); ?></span>
                                    </div>
                                    <div class="city-card-body">
                                        <div class="city-card-name"><?php echo htmlspecialchars($sim['name_zh']); ?></div>
                                        <div class="city-card-country"><?php echo htmlspecialchars($sim['country']); ?></div>
                                        <div class="city-card-metrics">
                                            <?php if ($sim['cost_of_living']): ?>
                                                <span class="metric-tag cost">$<?php echo number_format($sim['cost_of_living']); ?>/月</span>
                                            <?php endif; ?>
                                            <?php if ($sim['internet_speed']): ?>
                                                <span class="metric-tag internet">📶 <?php echo $sim['internet_speed']; ?> Mbps</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
