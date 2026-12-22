-- 在 phpMyAdmin 匯入這個檔案（會重建 taiwan_travel 資料庫）
SET NAMES utf8mb4;   -- 沒有這行，中文可能變亂碼
DROP DATABASE IF EXISTS taiwan_travel;
CREATE DATABASE taiwan_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taiwan_travel;

-- 意見表單
CREATE TABLE submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT '未處理',
  submitted_at DATETIME NOT NULL
);

-- 文化美食相簿
CREATE TABLE photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  title_zh VARCHAR(100) NOT NULL,
  title_en VARCHAR(100) NOT NULL
);

-- 網站設定，例如相簿預設的展示方式
CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  value VARCHAR(100) NOT NULL
);

-- 區域指南（`key` 是 MySQL 保留字，要加反引號）
CREATE TABLE regions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(20) NOT NULL,
  name VARCHAR(50) NOT NULL,
  color VARCHAR(10) NOT NULL,
  summary TEXT NOT NULL
);

INSERT INTO submissions (name, email, message, status, submitted_at) VALUES
('王小明', 'ming@example.com', '想問阿里山的日出行程', '未處理', '2026-12-01 09:30:00'),
('Amy',    'amy@example.com',  'Do you have an English guide?', '已處理', '2026-12-03 14:00:00'),
('林小華', 'hua@example.com',  '測試測試', '無效', '2026-12-02 11:20:00'),
('Ben',    'ben@example.com',  'Taroko in winter?', '未處理', '2026-12-04 08:10:00');

INSERT INTO photos (image, title_zh, title_en) VALUES
('cultural-1.jpg', '寺廟禮儀巡禮',     'Temple Etiquette Tour'),
('cultural-2.jpg', '原住民工藝',       'Indigenous Crafts'),
('cultural-3.jpg', '阿里山茶道',       'Alishan Tea Ceremony'),
('culinary-1.jpg', '夜市品嚐',         'Night Market Tasting'),
('culinary-2.jpg', '花蓮產地到餐桌',   'Hualien Farm to Table'),
('culinary-3.jpg', '鳳梨酥手作坊',     'Pineapple Cake Workshop');

INSERT INTO settings (name, value) VALUES ('carousel_mode', 'manual');

INSERT INTO regions (`key`, name, color, summary) VALUES
('north',   '台北市', '#22c55e', '城市活力與自然：台北 101、夜市、九份老街、野柳的獨特地質。'),
('central', '台中市', '#06b6d4', '雲霧山水：日月潭單車環湖、台中藝術、阿里山日出森林。'),
('south',   '台南市', '#f97316', '歷史風味與海灘：台南寺廟、高雄港區藝術、墾丁熱帶海岸。'),
('east',    '花蓮市', '#8b5cf6', '原始海岸與峽谷：太魯閣大理石斷崖、花蓮海洋景觀、台東熱氣球氛圍。');
