# 🌍 Nomad Cities - 数字游民城市推荐系统

类似 Nomad List 的城市推荐 Web 系统，基于 **LAMP 架构**（Linux + Apache + MySQL 8 + PHP 8）构建。

## 🚀 快速开始

### 方式一：Docker 一键启动（推荐）

```bash
# 1. 克隆/下载项目
cd nomad-cities

# 2. 启动所有服务
docker-compose up -d

# 3. 访问网站
# 前台: http://localhost:8080
# 后台: http://localhost:8080/admin
# phpMyAdmin: http://localhost:8081
```

### 方式二：本地 LAMP 环境

```bash
# 1. 配置 Apache 指向 public/ 目录
# 2. 创建数据库并导入 schema
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql

# 3. 修改 src/config/database.php 中的数据库连接信息
# 4. 访问 http://localhost
```

## 📁 项目结构

```
nomad-cities/
├── public/                    # Web 根目录
│   ├── index.php             # 前台入口
│   ├── admin/index.php       # 后台入口
│   ├── css/                  # 样式文件
│   │   ├── main.css          # 全局样式
│   │   ├── city-grid.css     # 城市卡片样式
│   │   └── admin.css         # 后台样式
│   ├── js/                   # JavaScript
│   │   ├── app.js            # 前台逻辑
│   │   └── admin.js          # 后台逻辑
│   └── .htaccess             # URL 重写规则
├── src/
│   ├── config/               # 配置文件
│   │   └── database.php      # 数据库连接
│   ├── core/                 # 核心类
│   │   ├── Database.php      # PDO 封装
│   │   ├── Router.php        # 路由系统
│   │   ├── Auth.php          # 认证管理
│   │   └── Session.php       # 会话管理
│   ├── models/               # 数据模型
│   │   ├── City.php          # 城市模型
│   │   └── Rating.php        # 评分模型
│   ├── controllers/          # 控制器
│   │   ├── HomeController.php
│   │   ├── CityController.php
│   │   ├── AuthController.php
│   │   └── AdminController.php
│   └── views/                # 视图模板
│       ├── layouts/          # 布局模板
│       ├── home/             # 首页
│       ├── cities/           # 城市页面
│       ├── auth/             # 登录/注册
│       └── admin/            # 后台页面
├── database/
│   ├── schema.sql            # 建表语句
│   └── seed.sql              # 示例数据（25个城市）
├── docker-compose.yml        # Docker 配置
├── .env.example              # 环境变量模板
└── README.md
```

## ✨ 功能特性

### 前台功能
- **首页** - Hero 区域 + 城市卡片网格
- **搜索筛选** - 按大洲/成本/安全/网速筛选
- **排序** - 综合评分/生活成本/网速/安全评分
- **城市详情** - 多维度指标展示 + 用户评价
- **用户系统** - 注册/登录/评分

### 后台管理
- **Dashboard** - 数据统计 + 大洲分布
- **城市管理** - 增删改查 + 状态切换
- **用户管理** - 列表查看 + 封禁/解封

## 🔐 默认账号

| 角色 | 邮箱 | 密码 |
|------|------|------|
| 管理员 | admin@nomadcities.com | admin123 |
| 普通用户 | demo@nomadcities.com | admin123 |

## 🗄️ 数据库表

| 表名 | 说明 |
|------|------|
| `cities` | 城市主表（名称、国家、简介等） |
| `city_metrics` | 城市指标（成本、网速、安全等） |
| `users` | 用户表 |
| `user_ratings` | 用户评分 |
| `admin_logs` | 后台操作日志 |

## 📊 城市指标维度

- 💰 月生活成本 (USD)
- 📶 网速 (Mbps)
- 🛡️ 安全评分 (0-5)
- 🌬️ 空气质量 (AQI)
- 🌡️ 温度 (年均/冬季/夏季)
- 💧 湿度 (%)
- 🌧️ 年降雨量 (mm)
- 🎉 夜生活 (0-5)
- 🚶 步行友好 (0-5)
- 🗣️ 英语普及度 (0-5)
- 🛂 免签天数 (中国护照)
- 😊 幸福指数
- 🌈 LGBT 友好
- 🚀 创业环境 (0-5)

## 🛡️ 安全特性

- PDO 预处理语句（防 SQL 注入）
- `password_hash()` 密码加密（bcrypt）
- Session + CSRF Token 防护
- XSS 过滤（htmlspecialchars）
- CSP / X-Frame-Options 安全头
- 目录列表禁用（Options -Indexes）

## 🔧 技术栈

- **后端**: PHP 8.x（OOP + MVC 风格）
- **数据库**: MySQL 8.0
- **Web 服务器**: Apache 2.4
- **前端**: HTML5 + CSS3 + Vanilla JS
- **部署**: Docker Compose

## 📝 API 路由

| 方法 | 路径 | 说明 |
|------|------|------|
| GET | `/` | 首页（城市列表 + 筛选） |
| GET | `/city/{id}` | 城市详情 |
| POST | `/city/{id}/rate` | 提交城市评分 |
| GET | `/login` | 登录页 |
| POST | `/login` | 处理登录 |
| GET | `/register` | 注册页 |
| POST | `/register` | 处理注册 |
| GET | `/logout` | 登出 |
| GET | `/admin` | 后台 Dashboard |
| GET | `/admin/cities` | 城市管理列表 |
| GET | `/admin/cities/create` | 新增城市 |
| POST | `/admin/cities/create` | 创建城市 |
| GET | `/admin/cities/{id}/edit` | 编辑城市 |
| POST | `/admin/cities/{id}/update` | 更新城市 |
| GET | `/admin/cities/{id}/delete` | 删除城市 |
| GET | `/admin/users` | 用户管理 |
| GET | `/admin/users/{id}/toggle` | 封禁/解封 |

---

> 🌍 **Nomad Cities** - 发现全球最适合远程工作的城市
