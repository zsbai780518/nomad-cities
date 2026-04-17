/**
 * Nomad Cities - Frontend JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {

    // 搜索表单 - 回车提交
    const searchInput = document.querySelector('.search-form input[name="q"]');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    }

    // 评分表单 - 星号显示
    const ratingSelects = document.querySelectorAll('.rating-form select');
    ratingSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            const value = parseInt(this.value);
            if (value > 0) {
                this.style.fontWeight = '600';
                this.style.color = '#ca8a04';
            } else {
                this.style.fontWeight = '';
                this.style.color = '';
            }
        });
    });

    // 筛选表单 - 自动提交（可选）
    const filters = document.querySelectorAll('.filters-bar select, .filters-bar input');
    filters.forEach(function(filter) {
        if (filter.name !== 'q') {
            filter.addEventListener('change', function() {
                // 可选：自动提交筛选
                // this.form.submit();
            });
        }
    });

    // 城市卡片加载动画
    const cards = document.querySelectorAll('.city-card');
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(function(card, index) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.3s, transform 0.3s';
        card.style.transitionDelay = (index * 0.05) + 's';
        observer.observe(card);
    });

    // 确认对话框
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    console.log('🌍 Nomad Cities loaded');
});
