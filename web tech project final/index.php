<?php
$lowStock = 4;
$activeProducts = 128;
$ordersToPrepare = 7;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee • Dashboard</title>
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

  <header class="site">
    <nav class="nav">
      <div class="brand">
        <img class="logo" src="assets/logo.svg" alt="Logo">
        <span class="name">Supershop • Employee</span>
      </div>
      <a href="index.php" aria-current="page">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="orders.php">Orders</a>
      <a href="settings.php">Settings</a>
      <div class="nav-right">
        <span class="breadcrumbs">Dashboard</span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">
      <h1 class="page-title">Overview</h1>
      <p class="muted">Employee can only manage existing products and orders. Adding or deleting products is disabled.</p>

      <section class="grid-3">
        <div class="card kpi">
          <div class="label">Low Stock Items</div>
          <div class="value"><?php echo $lowStock; ?></div>
        </div>
        <div class="card kpi">
          <div class="label">Active Products</div>
          <div class="value"><?php echo $activeProducts; ?></div>
        </div>
        <div class="card kpi">
          <div class="label">Orders to Prepare</div>
          <div class="value"><?php echo $ordersToPrepare; ?></div>
        </div>
      </section>

      <div class="divider"></div>

      <section class="card">
        <h2 class="section-title">Quick Links</h2>
        <div class="quick-links">
          <a class="btn" href="products.php">Go to Products</a>
          <a class="btn ghost" href="orders.php">Go to Orders</a>
          <a class="btn ghost" href="settings.php">Profile & Settings</a>
        </div>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    <p>© Supershop Employee</p>
  </footer>

</body>
</html>
