<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile FROM Resources
     WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resources WHERE ResourceID = :id');
        $del->execute(['id' => $id]);

        // The delete worked: now remove the image file, if there is one.
        if (!empty($resource['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/'
                . basename($resource['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Resource | Study Nest</title>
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
        <li><a href="add.php">Add resource</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <h2>Delete resource</h2>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete
         <strong><?= htmlspecialchars($resource['Title']) ?></strong>?</p>

      <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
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