<?php
session_start();

if (isset($_SESSION["user"])) {
    header("Location: welcome.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="forms.css"/>
  <title>Login</title>
</head>
<body>
  <div class="konter">
    <div class="azm">
      <h2 style="color: aliceblue; text-align: center; font-size: 36px;">Login</h2>

      <form action="auth.php" method="post">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button class="bton" type="submit">Login</button>
      </form>

      <?php if (isset($_GET["error"])): ?>
        <p style="color: red;">Username atau password salah!</p>
      <?php endif; ?>

      

    </div>
  </div>
</body>
</html>
