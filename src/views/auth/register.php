<?php $pageTitle = '注册'; ?>

<main class="main-content">
    <div class="container" style="max-width: 400px; padding-top: 2rem;">
        <div style="background: var(--bg-card); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 1.5rem; text-align: center;">✨ 注册</h2>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form method="POST" action="/register">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem; color: var(--text-light);">用户名</label>
                    <input type="text" name="username" required minlength="2" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem; color: var(--text-light);">邮箱</label>
                    <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem; color: var(--text-light);">密码</label>
                    <input type="password" name="password" required minlength="6" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.25rem; color: var(--text-light);">确认密码</label>
                    <input type="password" name="confirm_password" required minlength="6" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">注册</button>
            </form>

            <p style="text-align: center; margin-top: 1rem; font-size: 0.875rem; color: var(--text-light);">
                已有账号？<a href="/login" style="color: var(--primary);">登录</a>
            </p>
        </div>
    </div>
</main>
