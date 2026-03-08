<?php
require_once __DIR__ . '/../config/db.php';

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT * FROM products";

if ($q !== '') {
  $sql .= " WHERE product_name LIKE :q";
  $params[':q'] = "%$q%";
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$total = 0;
foreach ($rows as $r) {
  $total += ((float) $r['price']) * ((int) $r['stock_qty']);
}

function money($n)
{
  return number_format((float) $n, 2);
}

function esc($s)
{
  return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
?>

<div class="table-responsive">
  <table id="productTable" class="table table-striped table-bordered"">
    <thead class=" table-light">
    <tr>
      <th style="width: 3%;">No.</th>
      <th style="width: 28%;">Product Name</th>
      <th style="width: 16%;">Brand</th>
      <th style="width: 14%;">Price</th>
      <th style="width: 16%;">Stock Quantity</th>
      <th style="width: 14%;">Stock Status</th>
      <th style="width: 12%;">Actions</th>
    </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-4">No products found.</td>
        </tr>
      <?php endif; ?>

      <?php foreach ($rows as $r): ?>
        <?php
        // $status = ((int) $r['stock_qty'] > 0) ? 'In Stock' : 'Out of Stock';
        $stock_qty = (int) $r['stock_qty'];

        if ($stock_qty <= 0) {
          $status = '<span class="badge bg-danger">Out of Stock</span>';
        } elseif ($stock_qty < 5) {
          $status = '<span class="badge bg-warning text-dark">Low Stock</span>';
        } else {
          $status = '<span class="badge bg-success">In Stock</span>';
        }

        $img = 'uploads/default.png';
        if (!empty($r['image']) && file_exists(__DIR__ . '/../uploads/' . $r['image'])) {
          $img = 'uploads/' . rawurlencode($r['image']);
        }
        ?>
        <tr>
          <td><?= esc($r['id']) ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <img src="<?= $img ?>" alt="product" style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
              <span><?= esc($r['product_name']) ?></span>
            </div>
          </td>

          <td><?= esc($r['brand_name']) ?></td>
          <td>$<?= money($r['price']) ?></td>
          <td><?= esc($r['stock_qty']) ?></td>

          <td><?= $status ?></td>
          <td>
            <div class="d-flex gap-2">
              <button class="btn btn-warning btn-sm" hx-get="api/form_edit.php?id=<?= (int) $r['id'] ?>"
                hx-target="#edit-modal-body" hx-swap="innerHTML" type="button">
                <i class="bi bi-pencil-square text-light"></i>
              </button>

              <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?= $r['id'] ?>)"> <i
                  class="bi bi-trash"></i>
              </button>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
  $(document).ready(function () {
    $('#productTable').DataTable({
      pageLength: 10,
      lengthMenu: [10, 25, 50, 100]
    });
  });
</script>

<h5 class="mt-3 fw-bold">Total Price: $<?= money($total) ?></h5>