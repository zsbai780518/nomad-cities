<?php $pageTitle = '登录'; ?>

<main class="main-content">
    <div class="container" style="max-width: 400px; padding-top: 2rem;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 1.5rem; text-align: center;">🔐 登录</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="/login">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem; color: var(--text-light);">邮箱</label>
                    <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem; color: var(--text-light);">密码</label>
                    <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">登录</button>
            </form>

            <p style="text-align: center; margin-top: 1rem; font-size: 0.875rem; color: var(--text-light);">
                还没有账号？<a href="/register" style="color: var(--primary);">注册</a>
            </p>

            <div style="margin-top: 1rem; padding: 0.75rem; background: var(--bg); border-radius: 8px; font-size: 0.8rem; color: var(--text-light);">
                <strong>测试账号：</strong><br>
                管理员: admin@nomadcities.com / admin123<br>
                普通用户: demo@nomadcities.com / admin123
            </div>
        </div>
    </div>
</main>
