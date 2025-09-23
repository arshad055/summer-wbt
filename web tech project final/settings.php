<?php
$employee = [
    "full_name" => "Employee User",
    "email"     => "employee@example.com",
    "phone"     => "+8801XXXXXXXXX",
    "role"      => "Employee",
    "address"   => "Dhaka, Bangladesh"
];

$profile_message = "";
$password_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["profile_submit"])) {
    $employee["full_name"] = $_POST["full_name"] ?? $employee["full_name"];
    $employee["email"]     = $_POST["email"] ?? $employee["email"];
    $employee["phone"]     = $_POST["phone"] ?? $employee["phone"];
    $employee["address"]   = $_POST["address"] ?? $employee["address"];

    $profile_message = "✅ Profile updated successfully!";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["password_submit"])) {
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($new_password === $confirm_password && !empty($new_password)) {
        $password_message = "✅ Password updated successfully!";
    } else {
        $password_message = "❌ Passwords do not match!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings</title>
  <link rel="stylesheet" href="css/settings.css">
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
      <a href="orders.php">Orders</a>
      <a href="settings.php" aria-current="page">Settings</a>
      <div class="nav-right">
        <span class="breadcrumbs">Settings</span>
        <span class="avatar" title="You"></span>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="container">

      <h1 class="page-title">Profile & Settings</h1>

      <section class="card form">
        <?php if($profile_message): ?>
            <p style="color:green;font-weight:bold;"><?php echo $profile_message; ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="row-2">
              <label>
                <span>Full Name</span>
                <input class="input" type="text" name="full_name" value="<?php echo htmlspecialchars($employee['full_name']); ?>">
              </label>
              <label>
                <span>Email</span>
                <input class="input" type="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>">
              </label>
            </div>

            <div class="row-2">
              <label>
                <span>Phone</span>
                <input class="input" type="tel" name="phone" value="<?php echo htmlspecialchars($employee['phone']); ?>">
              </label>
              <label>
                <span>Role</span>
                <input class="input" type="text" value="<?php echo htmlspecialchars($employee['role']); ?>" disabled>
              </label>
            </div>

            <label>
              <span>Address</span>
              <textarea class="textarea" rows="3" name="address"><?php echo htmlspecialchars($employee['address']); ?></textarea>
            </label>

            <div class="actions">
              <button class="btn" type="submit" name="profile_submit">Save Profile</button>
              <a class="btn ghost" href="index.php">Back</a>
            </div>
        </form>
      </section>

      <div class="divider"></div>

      <section class="card form">
        <?php if($password_message): ?>
            <p style="color:green;font-weight:bold;"><?php echo $password_message; ?></p>
        <?php endif; ?>
        <form method="post">
            <h2 class="section-title">Change Password</h2>
            <div class="row-2">
              <label>
                <span>New Password</span>
                <input class="input" type="password" name="new_password">
              </label>
              <label>
                <span>Confirm Password</span>
                <input class="input" type="password" name="confirm_password">
              </label>
            </div>
            <div class="actions">
              <button class="btn" type="submit" name="password_submit">Update Password</button>
            </div>
        </form>
      </section>

    </div>
  </main>

  <footer class="site-footer">
    <p>© Supershop Employee</p>
  </footer>

</body>
</html>
