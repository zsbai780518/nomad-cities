<?php
/**
 * Admin Backend Entry Point
 * 后台管理入口
 */

require_once __DIR__ . '/../../src/core/Database.php';
require_once __DIR__ . '/../../src/core/Router.php';
require_once __DIR__ . '/../../src/core/Session.php';
require_once __DIR__ . '/../../src/core/Auth.php';
require_once __DIR__ . '/../../src/models/City.php';
require_once __DIR__ . '/../../src/controllers/AdminController.php';

Session::start();

$router = new Router();

// ========== Dashboard ==========
$router->get('/admin', function() {
    $controller = new AdminController();
    $controller->dashboard();
});

$router->get('/admin/', function() {
    $controller = new AdminController();
    $controller->dashboard();
});

// ========== 城市管理 ==========
$router->get('/admin/cities', function() {
    $controller = new AdminController();
    $controller->cityList();
});

$router->get('/admin/cities/create', function() {
    $controller = new AdminController();
    $controller->cityCreateForm();
});

$router->post('/admin/cities/create', function() {
    $controller = new AdminController();
    $controller->cityCreate();
});

$router->get('/admin/cities/{id}/edit', function($params) {
    $controller = new AdminController();
    $controller->cityEditForm($params);
});

$router->post('/admin/cities/{id}/update', function($params) {
    $controller = new AdminController();
    $controller->cityUpdate($params);
});

$router->get('/admin/cities/{id}/delete', function($params) {
    $controller = new AdminController();
    $controller->cityDelete($params);
});

// ========== 用户管理 ==========
$router->get('/admin/users', function() {
    $controller = new AdminController();
    $controller->userList();
});

$router->get('/admin/users/{id}/toggle', function($params) {
    $controller = new AdminController();
    $controller->userToggle($params);
});

// ========== 分发 ==========
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['url'] ?? '';
$uri = parse_url($uri, PHP_URL_PATH) ?: '';

$router->dispatch($method, $uri);
