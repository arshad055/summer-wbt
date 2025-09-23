<?php
$orders = [
    [
        "id" => "2025-0001",
        "customer" => "Taj Uddin",
        "items" => "Tomato x2, Chicken x1",
        "total" => 32,
        "status" => "Pending",
        "placed" => "Sep 08, 2025 • 10:05"
    ],
    [
        "id" => "2025-0002",
        "customer" => "Riya Sultana",
        "items" => "Beef x1, Grapes x1",
        "total" => 54,
        "status" => "Delivered",
        "placed" => "Sep 07, 2025 • 17:40"
    ],
    [
        "id" => "2025-0003",
        "customer" => "Hasan Mahmud",
        "items" => "Onion x3, Banana x6",
        "total" => 18,
        "status" => "Processing",
        "placed" => "Sep 09, 2025 • 09:25"
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders</title>
  <link rel="stylesheet" href="css/orders.css">
</head>
<body>

  <header class="site">
    <nav class="nav">
      <div class="brand">
        <img class="logo" src="assets/logo.svg" alt="Logo">
        <span class="name">Supershop • Employee</span>
      </div>
      <a href="index.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="orders.php" aria-current="page">Orders</a>
      <a href="settings.php">Settings</a>
      <div class="nav-right">
        <span class="breadcrumbs">Orders</span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">

      <h1 class="page-title">Orders</h1>

      <div class="card table-wrap">
        <table>
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Total</th>
              <th>Status</th>
              <th>Placed</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo $order['customer']; ?></td>
                <td><?php echo $order['items']; ?></td>
                <td>$ <?php echo $order['total']; ?></td>
                <td>
                  <?php
                    $class = "badge";
                    if ($order['status'] === "Pending") $class .= " warn";
                    elseif ($order['status'] === "Delivered") $class .= " good";
                    elseif ($order['status'] === "Processing") $class .= " good";
                  ?>
                  <span class="<?php echo $class; ?>">
                    <?php echo $order['status']; ?>
                  </span>
                </td>
                <td><?php echo $order['placed']; ?></td>
                <td><a class="btn" href="order-details.php?id=<?php echo $order['id']; ?>">View</a></td>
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
