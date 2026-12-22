<?php
// SQL 是從 phpMyAdmin 複製來的，再把值換成 ?
require __DIR__ . '/common.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireLogin();
    $stmt = $db->prepare('INSERT INTO `attractions`
        (`region_id`, `name`, `description`) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['region_id'], $_POST['name'], $_POST['description']]);
    send(['id' => $db->insert_id], 201);
}

$stmt = $db->prepare('SELECT * FROM `attractions` WHERE `region_id` = ?');
$stmt->execute([$_GET['region_id'] ?? 0]);
send($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
