<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Nomad Cities'; ?> - 数字游民城市推荐</title>
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/city-grid.css">
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a href="/" class="logo">🌍 Nomad Cities</a>
        <div class="nav-links">
            <form class="search-form" action="/" method="GET">
                <input type="text" name="q" placeholder="搜索城市..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                <button type="submit">搜索</button>
            </form>
            <?php if (\Auth::check()): ?>
                <span class="nav-user">👋 <?php echo htmlspecialchars(\Session::get('username')); ?></span>
                <?php if (\Auth::isAdmin()): ?>
                    <a href="/admin" class="btn btn-sm btn-outline">后台</a>
                <?php endif; ?>
                <a href="/logout" class="btn btn-sm btn-outline">退出</a>
            <?php else: ?>
                <a href="/login" class="btn btn-sm btn-outline">登录</a>
                <a href="/register" class="btn btn-sm btn-primary">注册</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
