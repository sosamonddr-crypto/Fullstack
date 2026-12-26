@extends('layout')

@section('content')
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
        <input type="search" name="q" placeholder="Search resources" value="{{ $search }}">

        <select name="course">
          <option value="">All courses</option>
          @foreach ($courses as $c)
            <option value="{{ $c['CourseID'] }}" @if ($c['CourseID'] == $courseId) selected @endif>
              {{ $c['CourseName'] }}
            </option>
          @endforeach
        </select>

        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
      </form>

      <div class="card-grid">
        @forelse ($resources as $resource)
          @include('partials.resource-card', ['resource' => $resource])
        @empty
          <p>No resources match your search.</p>
        @endforelse
      </div>

      <p class="pagination">
        @for ($i = 1; $i <= $totalPages; $i++)
          <a href="index.php?{{ http_build_query(['page' => $i, 'q' => $search, 'course' => $courseId]) }}">{{ $i }}</a>
        @endfor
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
@endsection