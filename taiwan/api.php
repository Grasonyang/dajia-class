<?php
// 速成寫法：全部擠在一個檔案，用 ?code=數字 分辨是第幾個 API
require __DIR__ . '/common.php';
$code = $_GET['code'] ?? '';
$id = (int) ($_GET['id'] ?? 0);

// 0：讀相簿
if ($code === '0') {
    send($photos->all());
}
// 1：送出意見表單
if ($code === '1') {
    $errors = $submissions->submit($_POST);
    send($errors, $errors ? 422 : 201);
}
// 2：讀展示方式
if ($code === '2') {
    send($settings->find(1)['value']);
}
// 3：登入
if ($code === '3') {
    $ok = login($_POST);
    send(['ok' => $ok], $ok ? 200 : 401);
}

requireLogin();   // 下面的都要先登入

// 4：讀全部意見，可以排序
if ($code === '4') {
    send($submissions->sortedBySql(orderFromUrl()));
}
// 5：改處理狀態
if ($code === '5') {
    $ok = $submissions->setStatus($id, $_POST['status'] ?? '');
    send(['ok' => $ok], $ok ? 200 : 422);
}
// 6：新增照片
if ($code === '6') {
    send($photos->insert($_POST), 201);
}
// 7：修改照片
if ($code === '7') {
    $photos->update($id, $_POST);
    send(['ok' => true]);
}
// 8：刪除照片
if ($code === '8') {
    $photos->delete($id);
    send(['ok' => true]);
}
// 9：改展示方式
if ($code === '9') {
    $settings->update(1, ['value' => $_POST['value'] ?? 'manual']);
    send(['ok' => true]);
}
send(['error' => '沒有這個功能'], 404);
