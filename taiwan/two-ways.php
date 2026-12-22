<?php
// 同一件事，兩種做法。執行 php two-ways.php，或用瀏覽器打開
require __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');
$all = fn($sql) => $db->query($sql)->fetch_all(MYSQLI_ASSOC);

// 1. 篩選：南部的景點
$sql1 = $all('SELECT * FROM attractions
    WHERE region_id = 3');

$rows = $all('SELECT * FROM attractions');
$php1 = array_filter($rows,
    fn($row) => $row['region_id'] == 3);

// 2. 排序：先看狀態，同狀態新的在前
$sql2 = $all('SELECT * FROM submissions
    ORDER BY status ASC, submitted_at DESC');

$rows = $all('SELECT * FROM submissions');
usort($rows, fn($a, $b) =>
    $a['status'] <=> $b['status']
    ?: $b['submitted_at'] <=> $a['submitted_at']);
$php2 = $rows;

// 3. 關聯：景點加上區域名稱
$sql3 = $all('SELECT attractions.name,
    regions.name AS region
    FROM attractions
    JOIN regions
    ON regions.id = attractions.region_id');

$names = array_column(
    $all('SELECT * FROM regions'), 'name', 'id');
$php3 = [];
foreach ($all('SELECT * FROM attractions') as $row) {
    $php3[] = ['name' => $row['name'],
        'region' => $names[$row['region_id']]];
}

$show = fn($rows) => implode('、', array_column($rows, 'name'));
echo "篩選 SQL：{$show($sql1)}\n篩選 PHP：{$show($php1)}\n\n";
echo "排序 SQL：{$show($sql2)}\n排序 PHP：{$show($php2)}\n\n";
echo '關聯相同：', $sql3 == $php3 ? '是' : '否', "，例如 {$php3[0]['name']} 在 {$php3[0]['region']}\n";
