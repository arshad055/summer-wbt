<?php
$product = [
    "id"          => "MEAT-014",
    "name"        => "Beef (1kg)",
    "category"    => "Meat",
    "description" => "Fresh local beef, tender and halal certified.",
    "stock"       => 0,
    "price"       => 720,
    "status"      => "Out of Stock",
    "image"       => "assets/products/beef.png"
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product["stock"]  = $_POST["stock"] ?? $product["stock"];
    $product["price"]  = $_POST["price"] ?? $product["price"];
    $product["status"] = $_POST["status"] ?? $product["status"];

    $message = "✅ Product updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Details - <?php echo $product['name']; ?></title>
  <link rel="stylesheet" href="css/product-details.css">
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
        <span class="breadcrumbs">Products / <?php echo $product['name']; ?></span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">

      <h1 class="page-title"><?php echo $product['name']; ?></h1>

      <?php if (!empty($message)): ?>
        <p style="color:green; font-weight:bold;"><?php echo $message; ?></p>
      <?php endif; ?>

      <section class="grid-2">
        <div class="card media">
          <div class="thumb">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
          </div>
        </div>

        <form class="card form" action="" method="post">
          <h2 class="section-title">Update Stock & Price</h2>

          <label>
            <span>SKU</span>
            <input class="input" type="text" value="<?php echo $product['id']; ?>" disabled>
          </label>

          <div class="row-2">
            <label>
              <span>Current Stock</span>
              <input class="input" type="number" name="stock" value="<?php echo $product['stock']; ?>" min="0">
            </label>
            <label>
              <span>Price (৳)</span>
              <input class="input" type="number" name="price" value="<?php echo $product['price']; ?>" min="0" step="1">
            </label>
          </div>

          <label>
            <span>Status</span>
            <select class="select" name="status">
              <option <?php echo $product['status'] === "Active" ? "selected" : ""; ?>>Active</option>
              <option <?php echo $product['status'] === "Inactive" ? "selected" : ""; ?>>Inactive</option>
              <option <?php echo $product['status'] === "Out of Stock" ? "selected" : ""; ?>>Out of Stock</option>
            </select>
          </label>

          <div class="actions">
            <button class="btn" type="submit">Save Changes</button>
            <a class="btn ghost" href="products.php">Back to Products</a>
          </div>
        </form>
      </section>

      <div class="card spec">
        <h2 class="section-title">Product Details</h2>
        <div class="row-2">
          <label>
            <span>Name</span>
            <input class="input" type="text" value="<?php echo $product['name']; ?>" readonly>
          </label>
          <label>
            <span>Category</span>
            <input class="input" type="text" value="<?php echo $product['category']; ?>" readonly>
          </label>
        </div>
        <label>
          <span>Description</span>
          <textarea class="textarea" rows="4" readonly><?php echo $product['description']; ?></textarea>
        </label>
      </div>

    </div>
  </main>

  <footer class="site-footer">
    <p>© Supershop Employee</p>
  </footer>

</body>
</html>
