<?php
// 一張資料表 = 一個物件。會變的只有表名和欄位，動作都一樣。
class Table
{
    public function __construct(
        protected mysqli $db,
        protected string $table,
        protected array $fields
    ) {}

    // 值一律走 ?，不要自己把使用者輸入接進 SQL
    protected function run(string $sql, array $values = []): mysqli_stmt
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }

    // 只留下這張表真的有的欄位，多送的欄位會被丟掉
    protected function only(array $data): array
    {
        return array_intersect_key($data, array_flip($this->fields));
    }

    public function all(): array
    {
        return $this->run("SELECT * FROM `$this->table`")
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array
    {
        return $this->run("SELECT * FROM `$this->table` WHERE id = ?", [$id])
            ->get_result()->fetch_assoc();
    }

    public function insert(array $data): int
    {
        $data = $this->only($data);
        $cols = '`' . implode('`, `', array_keys($data)) . '`';
        $marks = implode(', ', array_fill(0, count($data), '?'));
        $this->run("INSERT INTO `$this->table` ($cols) VALUES ($marks)", array_values($data));
        return $this->db->insert_id;
    }

    public function update(int $id, array $data): void
    {
        $data = $this->only($data);
        if (!$data) return;
        $sets = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $this->run("UPDATE `$this->table` SET $sets WHERE id = ?", [...array_values($data), $id]);
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM `$this->table` WHERE id = ?", [$id]);
    }

    // 排序做法 A：交給 SQL。$order 例如 ['status' => 'ASC', 'submitted_at' => 'DESC']
    // 欄位名不能用 ?，所以要先檢查它在 $fields 裡
    public function sortedBySql(array $order): array
    {
        $parts = [];
        foreach ($order as $field => $dir) {
            if (!in_array($field, $this->fields, true)) continue;
            $parts[] = "`$field` " . ($dir === 'DESC' ? 'DESC' : 'ASC');
        }
        $by = $parts ? ' ORDER BY ' . implode(', ', $parts) : '';
        return $this->run("SELECT * FROM `$this->table`$by")
            ->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 排序做法 B：全部撈出來，用 PHP 陣列排
    public function sortedByPhp(array $order): array
    {
        $rows = $this->all();
        usort($rows, function ($a, $b) use ($order) {
            foreach ($order as $field => $dir) {
                if (!in_array($field, $this->fields, true)) continue;
                $result = $a[$field] <=> $b[$field];
                if ($result !== 0) return $dir === 'DESC' ? -$result : $result;
            }
            return 0;
        });
        return $rows;
    }
}
