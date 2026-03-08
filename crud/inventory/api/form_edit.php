<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
  echo "<div class='text-danger'>Product not found.</div>";
  exit;
}

function esc($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>

<form
  hx-post="api/update.php"
  hx-encoding="multipart/form-data"
  hx-target="#product-area"
  hx-swap="innerHTML"
>
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Product Name</label>
      <input name="product_name" class="form-control" value="<?=esc($p['product_name'])?>" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Brand Name</label>
      <input name="brand_name" class="form-control" value="<?=esc($p['brand_name'])?>" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Price</label>
      <input name="price" type="number" step="0.01" min="0" class="form-control" value="<?=esc($p['price'])?>" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Stock Quantity</label>
      <input name="stock_qty" type="number" min="0" class="form-control" value="<?=esc($p['stock_qty'])?>" required>
    </div>

    <div class="col-12">
      <label class="form-label">Replace Image (optional)</label>
      <input name="image" type="file" class="form-control" accept="image/*">
      <?php if (!empty($p['image'])): ?>
        <div class="small text-muted mt-1">Current: <?=esc($p['image'])?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2 mt-4">
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-primary">Save Changes</button>
  </div>
</form>