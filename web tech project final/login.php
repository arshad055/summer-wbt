<?php
$loginError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === "employee@supershop.com" && $password === "123456") {
        header("Location: index.php");
        exit;
    } else {
        $loginError = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee • Login</title>
  <link rel="stylesheet" href="css/auth.css">
</head>
<body>

  <main class="auth">
    <form class="panel" action="login.php" method="post">
      <h1 class="title">Employee Login</h1>

      <?php if ($loginError): ?>
        <p style="color:red; text-align:center;"><?php echo $loginError; ?></p>
      <?php endif; ?>

      <label>
        <span>Email</span>
        <input class="input" type="email" name="email" placeholder="you@example.com" required>
      </label>
      <label>
        <span>Password</span>
        <input class="input" type="password" name="password" placeholder="••••••••" required>
      </label>
      <button class="btn" type="submit">Sign in</button>
      <p class="muted center">By continuing you agree to our terms.</p>
    </form>
  </main>

</body>
</html>
