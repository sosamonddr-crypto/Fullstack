<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Study Nest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <h1>Study Nest</h1>
      <p class="tagline">Free study resources, made by students for students</p>
    </div>
    <nav>
      <ul class="nav-list">
        <li><a href="index.php">Home</a></li>
        <li><a href="register.php">Register</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <h2>Login</h2>

      <?php if ($error): ?>
          <p><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <form method="post">
          <input type="text" name="username" placeholder="Username">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Login</button>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-wide">
      <p>&copy; 2026 Study Nest. Built with HTML, CSS, PHP and MySQL.</p>
    </div>
  </footer>

</body>
</html>