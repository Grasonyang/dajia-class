<?php
// 先匯入 schema.sql，再執行：php test.php（會改動資料，測完請重新匯入）
require __DIR__ . '/tables.php';
$fail = 0;
function check(string $what, bool $ok): void
{
    global $fail;
    if (!$ok) $fail++;
    echo ($ok ? 'OK   ' : 'FAIL ') . $what . PHP_EOL;
}
$names = fn($rows) => array_column($rows, 'name');

check('讀出 4 筆意見', count($submissions->all()) === 4);
check('讀出 4 個區域，key 欄位正常', $regions->find(1)['key'] === 'north');

$errors = $submissions->submit(['name' => '', 'email' => 'not-an-email']);
check('空白和錯誤信箱會被擋，三個錯誤', count($errors) === 3 && count($submissions->all()) === 4);
$evil = "x'); DROP TABLE photos; --";
check('送出成功', $submissions->submit(['name' => $evil, 'email' => 'a@example.com', 'message' => '你好']) === []);
$new = $submissions->find(5);
check('惡意字串被當成普通文字存進去', $new['name'] === $evil && count($photos->all()) === 6);
check('新表單狀態是未處理', $new['status'] === '未處理');
check('改狀態', $submissions->setStatus(5, '已處理') && $submissions->find(5)['status'] === '已處理');
check('不存在的狀態會被拒絕', $submissions->setStatus(5, '亂寫') === false);
$submissions->delete(5);

$order = ['status' => 'ASC', 'submitted_at' => 'DESC'];
$sql = $submissions->sortedBySql($order);
$php = $submissions->sortedByPhp($order);
echo '     SQL: ' . implode(', ', $names($sql)) . PHP_EOL . '     PHP: ' . implode(', ', $names($php)) . PHP_EOL;
check('同狀態內，兩種做法都是新的在前', array_search('Ben', $names($sql)) < array_search('王小明', $names($sql))
    && array_search('Ben', $names($php)) < array_search('王小明', $names($php)));
$t = ['submitted_at' => 'DESC'];
check('依時間排序，兩種做法結果相同', $submissions->sortedBySql($t) === $submissions->sortedByPhp($t));
check('亂傳的排序欄位會被忽略', count($submissions->sortedBySql(['id; DROP TABLE photos' => 'ASC'])) === 4);

$id = $photos->insert(['image' => 'new.jpg', 'title_zh' => '新照片', 'title_en' => 'New', 'hack' => 1]);
check('新增照片，多送的欄位被丟掉', $photos->find($id)['title_zh'] === '新照片');
$photos->update($id, ['title_en' => 'Newer']);
check('修改照片只動指定欄位', $photos->find($id)['title_en'] === 'Newer' && $photos->find($id)['title_zh'] === '新照片');
$photos->delete($id);
check('刪除照片', $photos->find($id) === null);
$settings->update(1, ['value' => '3d']);
check('修改預設展示方式', $settings->find(1)['value'] === '3d');
echo $fail ? "$fail 項失敗\n" : "全部通過\n";
exit($fail ? 1 : 0);
