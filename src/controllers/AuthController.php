<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Session.php';

/**
 * Auth Controller
 */
class AuthController
{
    /**
     * 登录页面
     */
    public function loginForm(): void
    {
        if (Auth::check()) {
            header('Location: /');
            exit;
        }
        $error = $_GET['error'] ?? '';
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/auth/login.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 处理登录
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($email, $password)) {
            $redirect = $_SESSION['redirect_after_login'] ?? '/';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        }

        header('Location: /login?error=邮箱或密码错误');
        exit;
    }

    /**
     * 注册页面
     */
    public function registerForm(): void
    {
        if (Auth::check()) {
            header('Location: /');
            exit;
        }
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/auth/register.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 处理注册
     */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($username) < 2) {
            header('Location: /register?error=用户名至少2个字符');
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: /register?error=邮箱格式不正确');
            exit;
        }
        if (strlen($password) < 6) {
            header('Location: /register?error=密码至少6个字符');
            exit;
        }
        if ($password !== $confirm) {
            header('Location: /register?error=两次密码不一致');
            exit;
        }

        $result = Auth::register($username, $email, $password);

        if ($result['success']) {
            // 自动登录
            Auth::attempt($email, $password);
            header('Location: /');
        } else {
            header("Location: /register?error={$result['error']}");
        }
        exit;
    }

    /**
     * 登出
     */
    public function logout(): void
    {
        Auth::logout();
        header('Location: /');
        exit;
    }
}
