<?php
$products = [
  [
    "sku" => "VEG-001",
    "name" => "Potato (1kg)",
    "category" => "Vegetables",
    "price" => 45,
    "stock" => 120,
    "status" => "Active",
    "link" => "product-potato.php"
  ],
  [
    "sku" => "FRU-112",
    "name" => "Apple (1kg)",
    "category" => "Fruits",
    "price" => 220,
    "stock" => 14,
    "status" => "Low",
    "link" => "product-apple.php"
  ],
  [
    "sku" => "MEAT-014",
    "name" => "Beef (1kg)",
    "category" => "Meat",
    "price" => 720,
    "stock" => 0,
    "status" => "Out",
    "link" => "product-beef.php"
  ]
];

function getStatusBadge($status) {
  switch ($status) {
    case "Active": return "<span class='badge good'>Active</span>";
    case "Low": return "<span class='badge warn'>Low</span>";
    case "Out": return "<span class='badge bad'>Out</span>";
    default: return "<span class='badge'>$status</span>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Products</title>
  <link rel="stylesheet" href="css/products.css">
</head>
<body>

  <header class="site">
    <nav class="nav">
      <div class="brand">
        <img class="logo" src="assets/logo.svg" alt="Logo">
        <span class="name">Supershop • Employee</span>
      </div>
      <a href="index.php">Dashboard</a>
      <a href="products.php" aria-current="page">Products</a>
      <a href="orders.php">Orders</a>
      <a href="settings.php">Settings</a>
      <div class="nav-right">
        <span class="breadcrumbs">Products</span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">
      <h1 class="page-title">Products</h1>
      <p class="muted">Edit details, update stock, or deactivate items. 
        <strong>Adding is disabled</strong> for employees.</p>

      <div class="toolbar">
        <input class="input" type="search" placeholder="Search by name or SKU">
        <div class="filters">
          <select class="select">
            <option>All Categories</option>
            <option>Vegetables</option>
            <option>Fruits</option>
            <option>Meat</option>
            <option>Fish</option>
          </select>
        </div>
      </div>

      <div class="card table-wrap">
        <table>
          <thead>
            <tr>
              <th>SKU</th>
              <th>Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $p): ?>
              <tr>
                <td><?php echo $p["sku"]; ?></td>
                <td><a class="btn ghost" href="<?php echo $p["link"]; ?>">
                  <?php echo htmlspecialchars($p["name"]); ?></a></td>
                <td><?php echo $p["category"]; ?></td>
                <td>৳ <?php echo $p["price"]; ?></td>
                <td><?php echo $p["stock"]; ?></td>
                <td><?php echo getStatusBadge($p["status"]); ?></td>
                <td>
                  <a class="btn" href="<?php echo $p["link"]; ?>">Update Stock</a>
                  <a class="btn ghost" href="#">Deactivate</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <footer class="site-footer">
    <p>© Supershop Employee</p>
  </footer>

</body>
</html>
