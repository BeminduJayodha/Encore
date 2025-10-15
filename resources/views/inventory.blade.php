<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Inter', sans-serif;
    }

    /* Sidebar */
    .sidebar {
      width: 230px;
      background: #111;
      color: #fff;
      min-height: 100vh;
      padding: 25px 20px;
      position: fixed;
      left: 0;
      top: 0;
    }

    .sidebar h5 {
      color: #fff;
      font-weight: 600;
      margin-bottom: 25px;
    }

    .sidebar a {
      color: #ccc;
      text-decoration: none;
      display: flex;
      align-items: center;
      padding: 8px 0 8px 12px;
      margin-bottom: 5px;
      border-left: 3px solid transparent;
      transition: 0.3s;
    }

    .sidebar a i {
      margin-right: 10px;
      font-size: 16px;
    }

    .sidebar a:hover {
      color: #fff;
    }

    .sidebar a.active {
      color: #fff;
      font-weight: 600;
      border-left: 3px solid #bfc0c1ff; /* blue highlight bar */
      background: rgba(255, 255, 255, 0.05);
    }

    /* Content */
    .content {
      margin-left: 230px;
      padding: 30px;
    }

    /* Status tags */
    .status-active {
      background: #bdfdba;
      color: #04de37;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 500;
    }

    .status-draft {
      background: #d4f3ff;
      color: #0288aa;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 500;
    }

    /* Top controls */
    .top-controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .top-controls .dropdowns select {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 4px 8px;
      font-size: 14px;
      margin-right: 10px;
    }

    /* Search field with icon */
    .search {
      position: relative;
    }
    .search input {
      border-radius: 6px;
      border: 1px solid #ddd;
      padding: 6px 10px 6px 32px;
      width: 200px;
      font-size: 14px;
    }
    .search i {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
      font-size: 14px;
    }

    /* Filter tabs */
    .filter-tabs button {
      border: none;
      background: transparent;
      padding: 8px 15px;
      font-size: 14px;
      transition: 0.3s;
    }
    .filter-tabs button.active {
      border-bottom: 2px solid #000;
      font-weight: 600;
    }

    /* Table */
    .table th, .table td {
      vertical-align: middle;
      font-size: 14px;
    }

    .variant-row {
      background: #fafafa;
      display: none;
    }

    .variant-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }

    .variant-table th {
      background: #f0f0f0;
      border-bottom: 2px solid #ddd;
      font-size: 13px;
      font-weight: 600;
    }

    .variant-table td {
      border-top: 1px solid #e0e0e0; /* divider line between colors */
      font-size: 13px;
      padding: 8px 10px;
    }

    /* Color circle */
    .color-circle {
      display: inline-block;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      margin-right: 10px;
      border: 1px solid #ccc;
      vertical-align: middle;
    }

    /* Eye button */
    .eye-btn {
      cursor: pointer;
      color: #6c757d;
      transition: 0.2s;
      font-size: 18px;
    }
    .eye-btn:hover {
      color: #000;
    }

    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        width: 100%;
        min-height: auto;
      }
      .content {
        margin-left: 0;
        padding: 15px;
      }
    }
  </style>
</head>

<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar">
    <h5>ENCORE Custom</h5>
    <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-bag-check"></i> Orders</a>
    <a href="#" class="active"><i class="bi bi-box-seam"></i> Inventory</a>
    <a href="#"><i class="bi bi-credit-card"></i> Payments</a>
    <a href="#"><i class="bi bi-people"></i> Customers</a>
    <a href="#"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="#"><i class="bi bi-gear"></i> Settings</a>
  </div>

  <!-- Content -->
  <div class="content flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold">Inventory</h2>
      <div>
        <button class="btn btn-outline-secondary btn-sm">Export</button>
        <button class="btn btn-outline-secondary btn-sm">Import</button>
      </div>
    </div>

    <!-- Top controls -->
    <div class="top-controls mb-3">
      <div class="dropdowns">
        <select>
          <option>Number of Product | All</option>
          <option>10</option>
          <option>25</option>
          <option>50</option>
        </select>
        <select>
          <option>Total Product | All</option>
          <option>10</option>
          <option>25</option>
          <option>50</option>
        </select>
      </div>

      <div class="search">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search">
      </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs mb-3">
      <button class="active">All</button>
      <button>Active</button>
      <button>Draft</button>
      <button>Archived</button>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table align-middle table-hover">
        <thead class="table-light">
          <tr>
            <th></th>
            <th>Product</th>
            <th>Status</th>
            <th>Inventory</th>
            <th>Sales channels</th>
            <th>Markets</th>
            <th>Category</th>
            <th>Vendor</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <!-- Row 1 -->
          <tr>
            <td><input type="checkbox"></td>
<td>
  <div class="d-flex align-items-center">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShlHRTbdvHhX9QUFx5ED-TEoXreLtXKkQLCg&s"
         class="rounded me-2"
         style="width:40px; height:40px; object-fit:cover;"
         onerror="this.onerror=null; this.src='https://via.placeholder.com/40?text=No+Image';">
    <div>
      <div>Men's Pro Long Sleeve</div>
      <small class="text-muted">Performance Shirt in DezTek Lite</small>
    </div>
  </div>
</td>

            <td><span class="status-draft">Draft</span></td>
            <td>0 In Stock</td>
            <td>5</td>
            <td>2</td>
            <td>Activewear Tops</td>
            <td>Encore</td>
            <td class="text-center"><i class="bi bi-eye eye-btn" onclick="toggleVariants(1,this)"></i></td>
          </tr>

          <!-- Row 2 -->
          <tr>
            <td><input type="checkbox"></td>
<td>
  <div class="d-flex align-items-center">
    <img src="https://cognativemtb.com/cdn/shop/files/Women_sLSTreesFuchsiaFrontEdited.png?v=1726762949&width=1024"
         class="rounded me-2"
         style="width:40px; height:40px; object-fit:cover;"
         onerror="this.onerror=null; this.src='https://via.placeholder.com/40?text=No+Image';">
    <div>
      <div>Women's Pro Long Sleeve</div>
      <small class="text-muted">Performance Shirt in DezTek Lite</small>
    </div>
  </div>
</td>
            <td><span class="status-active">Active</span></td>
            <td>73 In Stock For 5 Variants</td>
            <td>6</td>
            <td>3</td>
            <td>Activewear Tops</td>
            <td>Encore</td>
            <td class="text-center"><i class="bi bi-eye eye-btn" onclick="toggleVariants(2,this)"></i></td>
          </tr>

<!-- Expanded Variants -->
<tr class="variant-row" id="variantRow2">
  <td colspan="9">
    <table class="variant-table w-100" style="border-collapse: collapse;">
      <thead>
        <tr style="border-bottom: 1px solid #ddd;">
          <th style="padding: 8px; text-align: center;">Variants</th>
          <th style="padding: 8px; text-align: center;">Size</th>
          <th style="padding: 8px; text-align: center;">Stock</th>
          <th style="padding: 8px; text-align: center;">Price</th>
          <th style="padding: 8px; text-align: center;">Discount</th>
          <th style="padding: 8px; text-align: center;"></th>
        </tr>
      </thead>
      <tbody>
        <tr style="text-align: center;">
          <td><span class="color-circle" style="background-color:#048fd0; vertical-align: middle;"></span> Aqua</td>
          <td></td>
          <td>
            <div style="display: inline-block; text-align: left;">
              <strong>23</strong> In Stock For<br>
              <small style="color: gray;">Last Update – <span style="color: #007bff; font-weight: 600;">25 AUG 25</span></small>
            </div>
          </td>
          <td>$68.00</td>
          <td>0</td>
          <td><i class="bi bi-eye" style="cursor:pointer;"></i></td>
        </tr>
        <tr style="text-align: center;">
          <td><span class="color-circle" style="background-color:#0d15f0; vertical-align: middle;"></span> Blue</td>
          <td></td>
          <td>
            <div style="display: inline-block; text-align: left;">
              <strong>10</strong> In Stock For<br>
              <small style="color: gray;">Last Update – <span style="color: #007bff; font-weight: 600;">25 AUG 25</span></small>
            </div>
          </td>
          <td>$68.00</td>
          <td>0</td>
          <td><i class="bi bi-eye" style="cursor:pointer;"></i></td>
        </tr>
        <tr style="text-align: center;">
          <td><span class="color-circle" style="background-color:#000; vertical-align: middle;"></span> Black</td>
          <td></td>
          <td>
            <div style="display: inline-block; text-align: left;">
              <strong>20</strong> In Stock For<br>
              <small style="color: gray;">Last Update – <span style="color: #007bff; font-weight: 600;">25 AUG 25</span></small>
            </div>
          </td>
          <td>$68.00</td>
          <td>0</td>
          <td><i class="bi bi-eye" style="cursor:pointer;"></i></td>
        </tr>
        <tr style="text-align: center;">
          <td><span class="color-circle" style="background-color:#fff; border:1px solid #ccc; vertical-align: middle;"></span> White</td>
          <td></td>
          <td>
            <div style="display: inline-block; text-align: left;">
              <strong>20</strong> In Stock For<br>
              <small style="color: gray;">Last Update – <span style="color: #007bff; font-weight: 600;">25 AUG 25</span></small>
            </div>
          </td>
          <td>$68.00</td>
          <td>0</td>
          <td><i class="bi bi-eye" style="cursor:pointer;"></i></td>
        </tr>
        <tr style="text-align: center;">
          <td><span class="color-circle" style="background-color:#09b64e; vertical-align: middle;"></span> Green</td>
          <td></td>
          <td>
            <div style="display: inline-block; text-align: left;">
              <strong>10</strong> In Stock For<br>
              <small style="color: gray;">Last Update – <span style="color: #007bff; font-weight: 600;">25 AUG 25</span></small>
            </div>
          </td>
          <td>$68.00</td>
          <td>0</td>
          <td><i class="bi bi-eye" style="cursor:pointer;"></i></td>
        </tr>
      </tbody>
    </table>
  </td>
</tr>


                </tbody>
              </table>
            </td>
          </tr>

        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  function toggleVariants(id, icon) {
    const row = document.getElementById(`variantRow${id}`);
    const isVisible = row.style.display === 'table-row';
    row.style.display = isVisible ? 'none' : 'table-row';
    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye');
  }
</script>

</body>
</html>
