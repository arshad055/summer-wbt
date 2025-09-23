<?php
$orderId   = "2025-0001";
$customer  = "Taj Uddin";
$phone     = "+8801XXXXXXXXX";
$address   = "House 12, Road 3, Dhanmondi, Dhaka";
$payment   = "Cash on Delivery";

$items = [
    ["name" => "Tomato",  "qty" => 2, "price" => 4],
    ["name" => "Chicken", "qty" => 1, "price" => 24],
];

$total = 0;
foreach ($items as $item) {
    $total += $item['qty'] * $item['price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Details</title>
  <link rel="stylesheet" href="css/order-details.css">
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
        <span class="breadcrumbs">Orders / Details</span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">

      <h1 class="page-title">Order #<?php echo $orderId; ?></h1>

      <section class="grid-2">
        <div class="card">
          <h2 class="section-title">Summary</h2>
          <p class="muted">Customer: <strong><?php echo $customer; ?></strong></p>
          <p class="muted">Phone: <?php echo $phone; ?></p>
          <p class="muted">Address: <?php echo $address; ?></p>
          <p class="muted">Payment: <?php echo $payment; ?></p>
        </div>

        <div class="card">
          <h2 class="section-title">Status</h2>
          <div class="row-2">
            <label>
              <span>Order Status</span>
              <select class="select">
                <option selected>Pending</option>
                <option>Processing</option>
                <option>Delivered</option>
                <option>Cancelled</option>
              </select>
            </label>
            <label>
              <span>Payment</span>
              <select class="select">
                <option>Unpaid</option>
                <option selected>Paid</option>
              </select>
            </label>
          </div>
          <div class="actions">
            <button class="btn">Update Status</button>
            <a class="btn ghost" href="orders.php">Back to Orders</a>
          </div>
        </div>
      </section>

      <div class="card table-wrap">
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['qty']; ?></td>
                <td>$ <?php echo $item['price']; ?></td>
                <td>$ <?php echo $item['qty'] * $item['price']; ?></td>
              </tr>
            <?php endforeach; ?>
            <tr class="total">
              <td colspan="3" class="right">Total</td>
              <td>$ <?php echo $total; ?></td>
            </tr>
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
