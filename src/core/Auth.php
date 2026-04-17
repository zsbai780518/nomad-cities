<?php
require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Database.php';

/**
 * Authentication Manager
 */
class Auth
{
    /**
     * 用户登录
     */
    public static function attempt(string $email, string $password): bool
    {
        $db = new Database();
        $user = $db->queryOne('SELECT * FROM users WHERE email = ? AND status = 1', [$email]);

        if ($user && password_verify($password, $user['password_hash'])) {
            Session::set('user_id', $user['id']);
            Session::set('username', $user['username']);
            Session::set('role', $user['role']);

            // 更新最后登录时间
            $db->execute('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);
            return true;
        }
        return false;
    }

    /**
     * 用户注册
     */
    public static function register(string $username, string $email, string $password): array
    {
        $db = new Database();

        // 检查邮箱是否已存在
        $existing = $db->queryOne('SELECT id FROM users WHERE email = ?', [$email]);
        if ($existing) {
            return ['success' => false, 'error' => '邮箱已被注册'];
        }

        // 检查用户名是否已存在
        $existing = $db->queryOne('SELECT id FROM users WHERE username = ?', [$username]);
        if ($existing) {
            return ['success' => false, 'error' => '用户名已被占用'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $db->execute(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)',
            [$username, $email, $hash]
        );

        return ['success' => true, 'user_id' => $db->lastInsertId()];
    }

    /**
     * 检查是否已登录
     */
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    /**
     * 获取当前用户 ID
     */
    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    /**
     * 检查是否为管理员
     */
    public static function isAdmin(): bool
    {
        return Session::get('role') === 'admin';
    }

    /**
     * 获取当前用户信息
     */
    public static function user(): ?array
    {
        if (!self::check()) return null;
        $db = new Database();
        return $db->queryOne('SELECT id, username, email, avatar, bio, role, created_at FROM users WHERE id = ?', [self::id()]);
    }

    /**
     * 登出
     */
    public static function logout(): void
    {
        Session::destroy();
    }

    /**
     * 需要登录的中间件
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * 需要管理员权限的中间件
     */
    public static function requireAdmin(): void
    {
        if (!self::check() || !self::isAdmin()) {
            http_response_code(403);
            echo '<h1>403 - 无权访问</h1>';
            exit;
        }
    }
}
