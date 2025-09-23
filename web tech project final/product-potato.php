<?php
$product = [
  "sku" => "VEG-001",
  "name" => "Potato (1kg)",
  "category" => "Vegetables",
  "stock" => 120,
  "price" => 45,
  "status" => "Active",
  "description" => "Fresh potatoes sourced daily.",
  "image" => "assets/products/potato.png"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product["stock"] = $_POST["stock"] ?? $product["stock"];
    $product["price"] = $_POST["price"] ?? $product["price"];
    $product["status"] = $_POST["status"] ?? $product["status"];
    $product["name"] = $_POST["name"] ?? $product["name"];
    $product["category"] = $_POST["category"] ?? $product["category"];
    $product["description"] = $_POST["description"] ?? $product["description"];


    echo "<p style='color:green;text-align:center;'>Product updated successfully!</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Details</title>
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
        <span class="breadcrumbs">Products / Details</span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">

      <h1 class="page-title"><?php echo htmlspecialchars($product["name"]); ?></h1>

      <section class="grid-2">
        <div class="card media">
          <div class="thumb">
            <img src="<?php echo $product["image"]; ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
          </div>
        </div>

        <form class="card form" action="" method="post">
          <h2 class="section-title">Update Stock & Price</h2>

          <label>
            <span>SKU</span>
            <input class="input" type="text" value="<?php echo $product["sku"]; ?>" disabled>
          </label>

          <div class="row-2">
            <label>
              <span>Current Stock</span>
              <input class="input" type="number" name="stock" value="<?php echo $product["stock"]; ?>" min="0">
            </label>
            <label>
              <span>Price (৳)</span>
              <input class="input" type="number" name="price" value="<?php echo $product["price"]; ?>" min="0" step="1">
            </label>
          </div>

          <label>
            <span>Status</span>
            <select class="select" name="status">
              <option <?php if ($product["status"]==="Active") echo "selected"; ?>>Active</option>
              <option <?php if ($product["status"]==="Inactive") echo "selected"; ?>>Inactive</option>
              <option <?php if ($product["status"]==="Out of Stock") echo "selected"; ?>>Out of Stock</option>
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
            <input class="input" type="text" name="name" value="<?php echo htmlspecialchars($product["name"]); ?>">
          </label>
          <label>
            <span>Category</span>
            <input class="input" type="text" name="category" value="<?php echo htmlspecialchars($product["category"]); ?>">
          </label>
        </div>
        <label>
          <span>Description</span>
          <textarea class="textarea" name="description" rows="4"><?php echo htmlspecialchars($product["description"]); ?></textarea>
        </label>
      </div>

    </div>
  </main>

  <footer class="site-footer">
    <p>© Supershop Employee</p>
  </footer>

</body>
</html>
