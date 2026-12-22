<?php
// 每支 API 都會用到的工具
require_once __DIR__ . '/tables.php';
session_start();

function send(mixed $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// 題目規定帳號 admin、密碼 1234
function login(array $form): bool
{
    if (($form['user'] ?? '') !== 'admin' || ($form['password'] ?? '') !== '1234') return false;
    session_regenerate_id(true);
    $_SESSION['admin'] = true;
    return true;
}

function requireLogin(): void
{
    if (empty($_SESSION['admin'])) send(['error' => '請先登入'], 401);
}

// PHP 只會幫 POST 填好 $_POST，PUT 要自己從 php://input 讀
function input(): array
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') return $_POST;
    parse_str(file_get_contents('php://input'), $data);
    return $data;
}

// 存上傳的圖片，回傳檔名；不是圖片就回傳 null
function saveImage(?array $file): ?string
{
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    $size = @getimagesize($file['tmp_name']);   // 不是圖片會得到 false
    $ext = $types[$size[2] ?? 0] ?? null;
    if (!$ext) return null;
    $name = uniqid('photo-') . '.' . $ext;
    move_uploaded_file($file['tmp_name'], __DIR__ . '/images/' . $name);
    return $name;
}

// ?sort=status&dir=ASC&sort2=submitted_at&dir2=DESC 變成主排序和次排序
function orderFromUrl(): array
{
    $order = [];
    if (!empty($_GET['sort']))  $order[$_GET['sort']]  = $_GET['dir']  ?? 'ASC';
    if (!empty($_GET['sort2'])) $order[$_GET['sort2']] ??= $_GET['dir2'] ?? 'ASC';
    return $order;
}
