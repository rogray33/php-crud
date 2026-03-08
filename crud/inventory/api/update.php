<?php
require_once __DIR__ . '/../config/db.php';

function safe_name($name) {
  $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
  return $name;
}

$id           = (int)($_POST['id'] ?? 0);
$product_name = trim($_POST['product_name'] ?? '');
$brand_name   = trim($_POST['brand_name'] ?? '');
$price        = (float)($_POST['price'] ?? 0);
$stock_qty    = (int)($_POST['stock_qty'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=:id");
$stmt->execute([':id'=>$id]);
$old = $stmt->fetch();
if (!$old) { http_response_code(404); echo "Not found"; exit; }

$imageFile = $old['image'];

if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
  $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
  $allow = ['jpg','jpeg','png','webp','gif'];
  if (!in_array($ext, $allow, true)) {
    http_response_code(400);
    echo "Invalid image type.";
    exit;
  }

  if (!is_dir(__DIR__ . '/../uploads')) {
    mkdir(__DIR__ . '/../uploads', 0777, true);
  }

  // delete old file
  if (!empty($old['image']) && file_exists(__DIR__ . '/../uploads/' . $old['image'])) {
    @unlink(__DIR__ . '/../uploads/' . $old['image']);
  }

  $imageFile = time() . "_" . safe_name($_FILES['image']['name']);
  move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $imageFile);
}

$upd = $pdo->prepare("UPDATE products
  SET product_name=:pn, brand_name=:bn, price=:pr, stock_qty=:sq, image=:img
  WHERE id=:id");
$upd->execute([
  ':pn'=>$product_name,
  ':bn'=>$brand_name,
  ':pr'=>$price,
  ':sq'=>$stock_qty,
  ':img'=>$imageFile,
  ':id'=>$id
]);

require __DIR__ . '/list.php';