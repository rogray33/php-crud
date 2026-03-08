<?php
require_once __DIR__ . '/../config/db.php';

function safe_name($name) {
  $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
  return $name;
}

$product_name = trim($_POST['product_name'] ?? '');
$brand_name   = trim($_POST['brand_name'] ?? '');
$price        = (float)($_POST['price'] ?? 0);
$stock_qty    = (int)($_POST['stock_qty'] ?? 0);

if ($product_name === '' || $brand_name === '') {
  http_response_code(400);
  echo "Missing required fields.";
  exit;
}

$imageFile = null;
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

  $imageFile = time() . "_" . safe_name($_FILES['image']['name']);
  move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $imageFile);
}

$stmt = $pdo->prepare("INSERT INTO products(product_name, brand_name, price, stock_qty, image)
                       VALUES(:pn,:bn,:pr,:sq,:img)");
$stmt->execute([
  ':pn' => $product_name,
  ':bn' => $brand_name,
  ':pr' => $price,
  ':sq' => $stock_qty,
  ':img' => $imageFile
]);

$_GET['q'] = $_GET['q'] ?? '';
require __DIR__ . '/list.php';