<?php
/**
 * Frontend Entry Point
 * 路由分发入口
 */

// 加载核心类
require_once __DIR__ . '/../src/core/Database.php';
require_once __DIR__ . '/../src/core/Router.php';
require_once __DIR__ . '/../src/core/Session.php';
require_once __DIR__ . '/../src/core/Auth.php';
require_once __DIR__ . '/../src/models/City.php';
require_once __DIR__ . '/../src/models/Rating.php';
require_once __DIR__ . '/../src/controllers/HomeController.php';
require_once __DIR__ . '/../src/controllers/CityController.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';

// 启动 Session
Session::start();

// 初始化路由
$router = new Router();

// ========== 首页 ==========
$router->get('/', function() {
    $controller = new HomeController();
    $controller->index();
});

// ========== 城市详情页 ==========
$router->get('/city/{id}', function($params) {
    $controller = new CityController();
    $controller->show($params);
});

// ========== 提交评分 ==========
$router->post('/city/{id}/rate', function($params) {
    $controller = new CityController();
    $controller->submitRating();
});

// ========== 登录 ==========
$router->get('/login', function() {
    $controller = new AuthController();
    $controller->loginForm();
});

$router->post('/login', function() {
    $controller = new AuthController();
    $controller->login();
});

// ========== 注册 ==========
$router->get('/register', function() {
    $controller = new AuthController();
    $controller->registerForm();
});

$router->post('/register', function() {
    $controller = new AuthController();
    $controller->register();
});

// ========== 登出 ==========
$router->get('/logout', function() {
    $controller = new AuthController();
    $controller->logout();
});

// ========== 分发请求 ==========
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['url'] ?? '';

// 移除查询字符串
$uri = parse_url($uri, PHP_URL_PATH) ?: '';

$router->dispatch($method, $uri);
