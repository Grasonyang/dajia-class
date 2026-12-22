<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/Table.php';

// 意見表單多了「送出時的規則」，所以繼承 Table 再加一個方法
class Submissions extends Table
{
    const STATUSES = ['未處理', '已處理', '無效'];

    public function __construct(mysqli $db)
    {
        parent::__construct($db, 'submissions',
            ['name', 'email', 'message', 'status', 'submitted_at']);
    }

    // 回傳錯誤訊息；空陣列代表成功
    public function submit(array $form): array
    {
        $name = trim($form['name'] ?? '');
        $email = trim($form['email'] ?? '');
        $message = trim($form['message'] ?? '');

        $errors = [];
        if ($name === '') $errors['name'] = '請輸入您的姓名';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = '請輸入有效的電子郵件';
        if ($message === '') $errors['message'] = '請簡述您的計畫';
        if ($errors) return $errors;

        $this->insert([
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'status' => '未處理',
            'submitted_at' => date('Y-m-d H:i:s'),
        ]);
        return [];
    }

    public function setStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::STATUSES, true)) return false;
        $this->update($id, ['status' => $status]);
        return true;
    }
}

// 其他表沒有特別規則，直接用 Table 就好
$submissions = new Submissions($db);
$photos   = new Table($db, 'photos',   ['image', 'title_zh', 'title_en']);
$settings = new Table($db, 'settings', ['name', 'value']);
$regions  = new Table($db, 'regions',  ['key', 'name', 'color', 'summary']);
