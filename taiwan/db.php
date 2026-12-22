<?php
// 全站只在這裡連線一次
// XAMPP：資料庫在自己電腦，帳號 root、密碼空白
// Docker：compose.yaml 會用 DB_HOST 告訴我們資料庫在哪個容器
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli(getenv('DB_HOST') ?: '127.0.0.1', 'root', '', 'taiwan_travel');
$db->set_charset('utf8mb4');
date_default_timezone_set('Asia/Taipei');   // XAMPP 預設不是台灣時間
