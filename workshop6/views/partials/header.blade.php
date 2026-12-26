<header class="site-header">
  <div class="brand">
    <h1>Study Nest</h1>
    <p class="tagline">Free study resources, made by students for students</p>
  </div>
  <nav>
    <ul class="nav-list">
      <li><a href="index.php#home">Home</a></li>
      <li><a href="add.php">Add resource</a></li>
      <li><a href="index.php#courses">Resources</a></li>
      <li><a href="index.php#tutorials">Tutorials</a></li>
      <li><a href="index.php#media">Media</a></li>
      <li><a href="index.php#announcements">Announcements</a></li>
      @if ($username)
        <li>Hello, {{ $username }}</li>
        <li><a href="logout.php">Logout</a></li>
      @else
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      @endif
    </ul>
  </nav>
</header>