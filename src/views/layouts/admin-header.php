<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? '后台管理'; ?> - Nomad Cities</title>
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
<nav class="navbar admin-navbar">
    <div class="container">
        <a href="/" class="logo">🌍 Nomad Cities 后台</a>
        <div class="nav-links">
            <a href="/" class="btn btn-sm btn-outline">返回前台</a>
            <a href="/logout" class="btn btn-sm btn-outline">退出</a>
        </div>
    </div>
</nav>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <ul>
            <li><a href="/admin" class="<?php echo ($_SERVER['REQUEST_URI'] === '/admin') ? 'active' : ''; ?>">📊 Dashboard</a></li>
            <li><a href="/admin/cities" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/admin/cities') !== false ? 'active' : ''; ?>">🏙️ 城市管理</a></li>
            <li><a href="/admin/users" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active' : ''; ?>">👥 用户管理</a></li>
        </ul>
    </aside>
    <main class="admin-main">
