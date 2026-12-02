<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "HTML, CSS and the basics of building pages that work on any screen.",
      "image" => "images/web.jpg",
      "alt" => "Teal poster for the Web Development course",
      "category" => ["Level" => "Beginner", "Length" => 6],
      "link" => "https://developer.mozilla.org/en-US/docs/Learn",
      "linkText" => "MDN Learn Web"
    ],
    [
      "title" => "Cybersecurity",
      "description" => "Common attacks, how defences work, and hands-on practice labs.",
      "image" => "images/cyber.jpg",
      "alt" => "Dark blue poster for the Cybersecurity course",
      "category" => ["Level" => "Intermediate", "Length" => 8],
      "link" => "https://portswigger.net/web-security",
      "linkText" => "Web Security Academy"
    ],
    [
      "title" => "Computational Maths",
      "description" => "Logic, sets, functions and the maths that sits behind programming.",
      "image" => "images/maths.jpg",
      "alt" => "Yellow poster for the Computational Mathematics course",
      "category" => ["Level" => "Beginner", "Length" => 5],
      "link" => "https://www.khanacademy.org/math",
      "linkText" => "Khan Academy Maths"
    ],
    [
      "title" => "Databases & SQL",
      "description" => "Design tables, write queries and understand joins step by step.",
      "image" => "images/database.jpg",
      "alt" => "Orange poster for the Databases and SQL course",
      "category" => ["Level" => "Beginner", "Length" => 1],
      "link" => "https://www.w3schools.com/sql/",
      "linkText" => "SQL Reference"
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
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
        <li><a href="#courses">Courses</a></li>
        <li><a href="#beginner">Beginner</a></li>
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
          <h2>Popular Courses</h2>
          <div class="card-grid">
            <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <p class="meta">
                <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span class="duration"><?= formatDuration($course["category"]["Length"]) ?></span>
              </p>
              <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($course["linkText"]) ?></a>
            </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="beginner">
          <h2>Beginner Courses</h2>
          <div class="card-grid">
            <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <p class="meta">
                <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span class="duration"><?= formatDuration($course["category"]["Length"]) ?></span>
              </p>
              <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($course["linkText"]) ?></a>
            </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="glance">
          <h2>Course at a Glance</h2>
          <ul>
            <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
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
        <li><a href="#courses">Courses</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#media">Media</a></li>
      </ul>
    </div>
    <div class="footer-wide">
      <p>&copy; 2026 Study Nest. Built with HTML and CSS only.</p>
    </div>
  </footer>

</body>
</html>
