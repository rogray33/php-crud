<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT image FROM products WHERE id=:id");
$stmt->execute([':id'=>$id]);
$row = $stmt->fetch();

if ($row && !empty($row['image']) && file_exists(__DIR__ . '/../uploads/' . $row['image'])) {
  @unlink(__DIR__ . '/../uploads/' . $row['image']);
}

$del = $pdo->prepare("DELETE FROM products WHERE id=:id");
$del->execute([':id'=>$id]);

require __DIR__ . '/list.php';