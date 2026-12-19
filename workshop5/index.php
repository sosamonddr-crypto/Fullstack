<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// What the visitor typed or chose (from the address bar)
$search = trim($_GET['q'] ?? '');
$courseId = trim($_GET['course'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Build the WHERE part from fixed SQL text only
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseId !== '') {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resources r
             INNER JOIN Courses c ON r.CourseID = c.CourseID';

// Count the matching rows, using the SAME FROM, JOIN and WHERE
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.URL, r.ThumbnailFile,
               c.CourseName, c.Description, c.Level, c.DurationWeeks'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// The courses for the filter dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Nest | Student Learning Resource Platform</title>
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
        <li><a href="#home">Home</a></li>
        <li><a href="add.php">Add resource</a></li>
        <li><a href="#courses">Resources</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#announcements">Announcements</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section id="home" class="hero">
      <figure>
        <img src="images/hero.jpg" alt="Colourful abstract circles with the words Learn, Build, Share">
        <figcaption>Figure 1: Our motto, Learn. Build. Share.</figcaption>
      </figure>
      <div class="hero-text">
        <h2>Welcome to Study Nest</h2>
        <p>Study Nest collects the notes, guides and practice tasks that helped us get through our first year. Pick a subject below, work through the materials at your own speed, and come back whenever you need a refresher.</p>
        <p>Not sure where to start? Try the <a href="#tutorials">beginner tutorials</a>.</p>
      </div>
    </section>

    <div class="layout">
      <div class="content">

        <section id="courses">
          <h2>Study Resources</h2>

          <form method="get" action="index.php" class="search-form">
            <input type="search" name="q" placeholder="Search resources"
                   value="<?= htmlspecialchars($search) ?>">

            <select name="course">
              <option value="">All courses</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?= htmlspecialchars($c['CourseID']) ?>"
                  <?= $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c['CourseName']) ?>
                </option>
              <?php endforeach; ?>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
          </form>

          <div class="card-grid">
            <?php if (!$resources): ?>
              <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($resources as $row): ?>
            <article class="card">
              <?php if (!empty($row['ThumbnailFile'])): ?>
                <img src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>" alt="<?= htmlspecialchars($row['Title']) ?>">
              <?php else: ?>
                <img src="images/library.jpg" alt="">
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['Title']) ?></h3>
              <p><?= htmlspecialchars($row['CourseName']) ?>: <?= htmlspecialchars($row['Description'] ?? '') ?></p>
              <p class="meta">
                <span class="badge"><?= htmlspecialchars($row['Level']) ?></span>
                <span class="duration"><?= formatDuration((int) $row['DurationWeeks']) ?></span>
              </p>
              <a href="<?= htmlspecialchars($row['URL']) ?>" target="_blank" rel="noopener">Open resource</a>
              <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
            </article>
            <?php endforeach; ?>
          </div>

          <p class="pagination">
            <?php
            // Keep the search and filter values in every page link.
            for ($i = 1; $i <= $totalPages; $i++) {
                $linkParams = ['page' => $i];
                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($courseId !== '') {
                    $linkParams['course'] = $courseId;
                }
                $url = 'index.php?' . http_build_query($linkParams);
                echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
            }
            ?>
          </p>
        </section>

        <section id="tutorials">
          <h2>Beginner Tutorials</h2>
          <article class="tutorial">
            <h3>Your first web page</h3>
            <p>A short walk through the structure of an HTML document:</p>
            <ol>
              <li>Create a file called <code>index.html</code></li>
              <li>Add the doctype, <code>html</code>, <code>head</code> and <code>body</code> tags</li>
              <li>Put a heading and a paragraph inside the body</li>
              <li>Open the file in your browser and check it</li>
            </ol>
          </article>
          <article class="tutorial">
            <h3>Study habits that actually work</h3>
            <figure class="side-figure">
              <img src="images/library.jpg" alt="Green poster with the words Study Skills">
              <figcaption>Small, regular sessions beat last-minute cramming.</figcaption>
            </figure>
            <ul>
              <li>Study in blocks of 25 to 30 minutes, then take a short break</li>
              <li>Write notes in your own words instead of copying</li>
              <li>Test yourself with past questions</li>
              <li>Sleep properly before an exam</li>
            </ul>
          </article>
        </section>

        <section id="media">
          <h2>Watch &amp; Listen</h2>
          <div class="media-row">
            <figure>
              <video controls poster="images/video-poster.jpg" width="320">
                <source src="media/intro.mp4" type="video/mp4">
                Your browser does not support the video tag.
              </video>
              <figcaption>A short intro to Study Nest</figcaption>
            </figure>
            <figure>
              <audio controls>
                <source src="media/study-tune.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
              </audio>
              <figcaption>A calm tune to play while you study</figcaption>
            </figure>
          </div>
        </section>

      </div>

      <aside class="sidebar">
        <section id="announcements">
          <h2>Announcements</h2>
          <article class="note">
            <h3>New SQL guide</h3>
            <p>A joins cheat sheet is now live in the Databases section.</p>
          </article>
          <article class="note">
            <h3>Study group</h3>
            <p>Open study group every Thursday after class.</p>
          </article>
        </section>
        <section>
          <h2>Quick Links</h2>
          <ul>
            <li><a href="https://github.com" target="_blank" rel="noopener">GitHub</a></li>
            <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a></li>
            <li><a href="https://www.ncsc.gov.uk" target="_blank" rel="noopener">NCSC</a></li>
          </ul>
        </section>
      </aside>
    </div>
  </main>

  <footer class="site-footer">
    <div>
      <h3>Study Nest</h3>
      <p>Made for 5CS045 Full Stack Web Development.</p>
    </div>
    <div>
      <h3>Explore</h3>
      <ul>
        <li><a href="#courses">Resources</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#media">Media</a></li>
      </ul>
    </div>
    <div class="footer-wide">
      <p>&copy; 2026 Study Nest. Built with HTML, CSS, PHP and MySQL.</p>
    </div>
  </footer>

</body>
</html>