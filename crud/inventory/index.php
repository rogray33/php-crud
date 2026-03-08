<?php // index.php ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Product Inventory Management</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- DataTables -->
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <style>
    .loading-overlay {
      position: fixed;
      inset: 0;
      background: rgba(255, 255, 255, .65);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 99999;
    }

    .loading-overlay.show {
      display: flex;
    }
  </style>
</head>

<body class="bg-light">

  <!-- Global Loading -->
  <div id="loadingOverlay" class="loading-overlay">
    <div class="text-center">
      <div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status"></div>
      <div class="mt-2 fw-semibold">Loading...</div>
    </div>
  </div>

  <div class="container py-4">
    <h1 class="fw-bold mb-4">Product Inventory Management</h1>

    <div class="card shadow-sm">
      <div class="card-body p-4">

        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            Add New Product
          </button>

          <h4 class="mb-0 fw-semibold">Product List</h4>

          <div class="d-flex gap-2">
            <input id="q" class="form-control" style="min-width: 260px;" placeholder="Search by product name" name="q"
              hx-get="api/list.php" hx-trigger="keyup changed delay:300ms" hx-target="#product-area"
              hx-swap="innerHTML">
            <button class="btn btn-secondary" hx-get="api/list.php" hx-include="#q" hx-target="#product-area"
              hx-swap="innerHTML" type="button">
              Search
            </button>
          </div>
        </div>

        <div id="product-area" hx-get="api/list.php" hx-trigger="load" hx-swap="innerHTML"></div>
      </div>
    </div>
  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-semibold">Add Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <form id="addProductForm" hx-post="api/create.php" hx-encoding="multipart/form-data" hx-target="#product-area"
            hx-swap="innerHTML">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Product Name</label>
                <input name="product_name" class="form-control" placeholder="Enter product name" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Brand Name</label>
                <input name="brand_name" class="form-control" placeholder="Enter product brand" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Price</label>
                <input name="price" type="number" step="0.01" min="0" class="form-control"
                  placeholder="Enter product price" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Stock Quantity</label>
                <input name="stock_qty" type="number" min="0" class="form-control" placeholder="Enter stock quantity"
                  required>
              </div>

              <div class="col-12">
                <label class="form-label">Image</label>
                <input name="image" type="file" class="form-control" accept="image/*">
              </div>
            </div>

            <div class="modal-footer px-0 pb-0 mt-4">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>

  <!-- Delete Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 border-0 shadow">

        <div class="modal-header border-0">
          <h5 class="modal-title text-danger fw-bold">
            Delete Product
          </h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body text-center pt-0">
          <p class="fs-5 mb-0">
            Are you sure you want to delete this product?
          </p>
        </div>

        <div class="modal-footer border-0 justify-content-center">

          <button class="btn btn-light px-4" data-bs-dismiss="modal">
            Cancel
          </button>

          <button id="confirmDeleteBtn" class="btn btn-danger px-4">
            Delete
          </button>

        </div>

      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-semibold">Edit Product</h5>
          <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="edit-modal-body">
          <!-- edit form loads here -->
        </div>
      </div>
    </div>
  </div>
  <script src="https://unpkg.com/htmx.org@1.9.12"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const loadingOverlay = document.getElementById('loadingOverlay');
    const addModalEl = document.getElementById('addModal');
    const editModalEl = document.getElementById('editModal');

    const addModal = new bootstrap.Modal(addModalEl);
    const editModal = new bootstrap.Modal(editModalEl);

    function showLoading() {
      loadingOverlay.classList.add('show');
    }

    function hideLoading() {
      loadingOverlay.classList.remove('show');
    }

    document.body.addEventListener('htmx:beforeRequest', function () {
      showLoading();
    });

    document.body.addEventListener('htmx:afterRequest', function () {
      hideLoading();
    });

    document.body.addEventListener('htmx:afterSwap', function (evt) {
      if (evt.detail.target && evt.detail.target.id === 'edit-modal-body') {
        editModal.show();
      }
    });

    document.body.addEventListener('htmx:afterOnLoad', function (evt) {
      const path = evt.detail.pathInfo.requestPath;

      if (path.includes('api/create.php')) {
        addModal.hide();
        document.getElementById('addProductForm').reset();
      }

      if (path.includes('api/update.php')) {
        editModal.hide();
      }
    });


    let deleteProductID = null;

    const deleteModal = new bootstrap.Modal(
      document.getElementById('deleteModal')
    );

    function openDeleteModal(id) {
      deleteProductID = id;
      deleteModal.show();
    }

    document.getElementById('confirmDeleteBtn')
      .addEventListener('click', function () {

        if (!deleteProductID) return;

        htmx.ajax('POST', 'api/delete.php', {
          target: '#product-area',
          swap: 'innerHTML',
          values: { id: deleteProductID }
        });

        deleteModal.hide();
      });


  </script>
</body>

</html>