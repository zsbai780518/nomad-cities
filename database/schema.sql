-- Nomad Cities Database Schema
-- MySQL 8.0+

CREATE DATABASE IF NOT EXISTS `nomad_cities`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `nomad_cities`;

-- ============================================
-- 1. 城市主表
-- ============================================
CREATE TABLE `cities` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name_zh` VARCHAR(100) NOT NULL COMMENT '中文名',
  `name_en` VARCHAR(100) NOT NULL COMMENT '英文名',
  `country` VARCHAR(100) NOT NULL COMMENT '国家',
  `country_code` CHAR(2) NOT NULL COMMENT 'ISO 3166-1 alpha-2',
  `continent` ENUM('Asia','Europe','North America','South America','Africa','Oceania') NOT NULL,
  `latitude` DECIMAL(10, 6) DEFAULT NULL,
  `longitude` DECIMAL(10, 6) DEFAULT NULL,
  `timezone` VARCHAR(50) DEFAULT NULL,
  `currency` VARCHAR(20) DEFAULT NULL COMMENT '货币名称',
  `currency_code` CHAR(3) DEFAULT NULL COMMENT 'ISO 4217',
  `summary` VARCHAR(500) DEFAULT '' COMMENT '一句话简介',
  `description` TEXT DEFAULT NULL COMMENT '详细描述',
  `cover_image` VARCHAR(255) DEFAULT NULL COMMENT '封面图路径',
  `overall_score` DECIMAL(3, 1) DEFAULT 0.0 COMMENT '综合评分 0-5',
  `status` TINYINT(1) DEFAULT 1 COMMENT '1=显示 0=隐藏',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_name_en_country` (`name_en`, `country`),
  KEY `idx_continent` (`continent`),
  KEY `idx_country` (`country`),
  KEY `idx_overall_score` (`overall_score`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='城市主表';

-- ============================================
-- 2. 城市指标数据
-- ============================================
CREATE TABLE `city_metrics` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `city_id` INT UNSIGNED NOT NULL,
  `cost_of_living` DECIMAL(8, 2) DEFAULT NULL COMMENT '月生活成本 USD',
  `internet_speed` DECIMAL(5, 1) DEFAULT NULL COMMENT '网速 Mbps',
  `safety_score` DECIMAL(3, 1) DEFAULT NULL COMMENT '安全指数 0-5',
  `air_quality` DECIMAL(5, 1) DEFAULT NULL COMMENT 'AQI',
  `temperature_avg` DECIMAL(5, 1) DEFAULT NULL COMMENT '年均温度 ℃',
  `temperature_winter` DECIMAL(5, 1) DEFAULT NULL COMMENT '冬季均温 ℃',
  `temperature_summer` DECIMAL(5, 1) DEFAULT NULL COMMENT '夏季均温 ℃',
  `humidity` TINYINT UNSIGNED DEFAULT NULL COMMENT '年均湿度 %',
  `rainfall` SMALLINT UNSIGNED DEFAULT NULL COMMENT '年降雨量 mm',
  `nightlife` DECIMAL(3, 1) DEFAULT NULL COMMENT '夜生活 0-5',
  `walkability` DECIMAL(3, 1) DEFAULT NULL COMMENT '步行友好 0-5',
  `english_proficiency` DECIMAL(3, 1) DEFAULT NULL COMMENT '英语普及度 0-5',
  `visa_free_days` SMALLINT UNSIGNED DEFAULT NULL COMMENT '中国护照免签天数',
  `happiness_index` DECIMAL(3, 1) DEFAULT NULL COMMENT '幸福指数',
  `lgbt_friendly` TINYINT(1) DEFAULT 0 COMMENT 'LGBT友好',
  `startup_score` DECIMAL(3, 1) DEFAULT NULL COMMENT '创业环境 0-5',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_city_id` (`city_id`),
  CONSTRAINT `fk_metrics_city` FOREIGN KEY (`city_id`) REFERENCES `cities`(`id`) ON DELETE CASCADE,
  KEY `idx_cost` (`cost_of_living`),
  KEY `idx_internet` (`internet_speed`),
  KEY `idx_safety` (`safety_score`),
  KEY `idx_air_quality` (`air_quality`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='城市指标数据';

-- ============================================
-- 3. 用户表
-- ============================================
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE COMMENT '用户名',
  `email` VARCHAR(150) NOT NULL UNIQUE COMMENT '邮箱',
  `password_hash` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `bio` VARCHAR(500) DEFAULT '',
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `status` TINYINT(1) DEFAULT 1 COMMENT '1=正常 0=封禁',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `last_login` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户表';

-- ============================================
-- 4. 用户评分
-- ============================================
CREATE TABLE `user_ratings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `city_id` INT UNSIGNED NOT NULL,
  `cost_rating` TINYINT UNSIGNED DEFAULT NULL COMMENT '成本满意度 1-5',
  `safety_rating` TINYINT UNSIGNED DEFAULT NULL COMMENT '安全评分 1-5',
  `internet_rating` TINYINT UNSIGNED DEFAULT NULL COMMENT '网速评分 1-5',
  `overall_rating` TINYINT UNSIGNED DEFAULT NULL COMMENT '综合评分 1-5',
  `comment` TEXT DEFAULT NULL COMMENT '评论',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_user_city` (`user_id`, `city_id`),
  CONSTRAINT `fk_rating_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rating_city` FOREIGN KEY (`city_id`) REFERENCES `cities`(`id`) ON DELETE CASCADE,
  KEY `idx_city_id` (`city_id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户评分';

-- ============================================
-- 5. 后台操作日志
-- ============================================
CREATE TABLE `admin_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `admin_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(100) NOT NULL COMMENT '操作类型',
  `target_type` VARCHAR(50) DEFAULT NULL COMMENT '目标类型 city/user',
  `target_id` INT UNSIGNED DEFAULT NULL,
  `details` JSON DEFAULT NULL COMMENT '操作详情',
  `ip` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_log_admin` FOREIGN KEY (`admin_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='后台操作日志';
