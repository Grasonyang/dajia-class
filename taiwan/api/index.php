<?php
// 整齊寫法：網址說「哪一種資料」，HTTP 方法說「做什麼」
// .htaccess 會把 api/photos/3 變成 $_GET['path'] = 'photos/3'
require __DIR__ . '/../common.php';

$parts = explode('/', $_GET['path'] ?? '');
$name = $parts[0];
$id = (int) ($parts[1] ?? 0);
$route = $_SERVER['REQUEST_METHOD'] . ' ' . $name;   // 例如 "PUT photos"

switch ($route) {
    case 'GET photos':
        send($photos->all());
    case 'GET mode':
        send($settings->find(1)['value']);
    case 'POST submissions':
        $errors = $submissions->submit(input());
        send($errors, $errors ? 422 : 201);
    case 'POST login':
        $ok = login(input());
        send(['ok' => $ok], $ok ? 200 : 401);
}

requireLogin();   // 下面的都要先登入

switch ($route) {
    case 'POST photos':
        send($photos->insert(input()), 201);
    case 'PUT photos':
        $photos->update($id, input());
        send(['ok' => true]);
    case 'DELETE photos':
        $photos->delete($id);
        send(['ok' => true]);

    case 'GET submissions':
        // 想改用 PHP 排序，換成 sortedByPhp 就好
        send($submissions->sortedBySql(orderFromUrl()));
    case 'PUT submissions':
        $ok = $submissions->setStatus($id, input()['status'] ?? '');
        send(['ok' => $ok], $ok ? 200 : 422);

    case 'PUT mode':
        $ok = in_array(input()['value'] ?? '', ['manual', 'auto', '3d'], true);
        if ($ok) $settings->update(1, ['value' => input()['value']]);
        send(['ok' => $ok], $ok ? 200 : 422);

    case 'DELETE login':
        $_SESSION = [];
        send(['ok' => true]);

    case 'POST upload':
        $image = saveImage($_FILES['file'] ?? null);
        if (!$image) send(['error' => '請選擇 JPG、PNG 或 WebP 圖片'], 422);
        send(['image' => $image], 201);
}
send(['error' => '沒有這個 API'], 404);
