/**
 * Nomad Cities - Admin JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {

    // 删除确认
    document.querySelectorAll('.btn-danger').forEach(function(btn) {
        if (btn.textContent.includes('删除')) {
            btn.addEventListener('click', function(e) {
                if (!confirm('确定要删除吗？此操作不可撤销。')) {
                    e.preventDefault();
                }
            });
        }
    });

    // 表单验证增强
    const forms = document.querySelectorAll('.admin-form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let allFilled = true;

            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.style.borderColor = '#ef4444';
                    allFilled = false;
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!allFilled) {
                e.preventDefault();
                alert('请填写所有必填字段');
            }
        });

        // 输入时清除红色边框
        form.querySelectorAll('input, select, textarea').forEach(function(field) {
            field.addEventListener('input', function() {
                this.style.borderColor = '';
            });
        });
    });

    // 实时预览评分
    const scoreInput = document.querySelector('input[name="overall_score"]');
    if (scoreInput) {
        scoreInput.addEventListener('input', function() {
            const val = parseFloat(this.value);
            if (val >= 4) {
                this.style.color = '#22c55e';
            } else if (val >= 3) {
                this.style.color = '#f59e0b';
            } else {
                this.style.color = '#ef4444';
            }
        });
    }

    // 统计数字动画
    const statValues = document.querySelectorAll('.stat-value');
    statValues.forEach(function(el) {
        const target = parseInt(el.textContent);
        if (!isNaN(target) && target > 0) {
            let current = 0;
            const increment = Math.ceil(target / 20);
            const timer = setInterval(function() {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = current;
            }, 50);
        }
    });

    console.log('🔧 Admin panel loaded');
});
