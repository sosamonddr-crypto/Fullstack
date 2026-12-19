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
    'SELECT ResourceID, Title, URL, CourseID, ThumbnailFile
     FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$title = $resource['Title'];
$url = $resource['URL'];
$courseId = $resource['CourseID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $courseId = trim($_POST['course_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if ($url === '' || mb_strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid URL (maximum 255 characters).';
    }

    if ($courseId === '') {
        $errors[] = 'Please choose a course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Courses WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resources
                 SET Title = :title, URL = :url, CourseID = :course,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'url' => $url,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile, // NULL = keep the current image
                'id' => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// The courses for the dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Resource | Study Nest</title>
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
      <h2>Edit resource</h2>

      <?php if ($errors): ?>
        <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($title) ?>">

        <label for="url">URL</label>
        <input type="text" id="url" name="url"
               value="<?= htmlspecialchars($url) ?>">

        <label for="course_id">Course</label>
        <select id="course_id" name="course_id">
          <option value="">-- Choose a course --</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= htmlspecialchars($c['CourseID']) ?>"
              <?= $c['CourseID'] === $courseId ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['CourseName']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Save changes</button>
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