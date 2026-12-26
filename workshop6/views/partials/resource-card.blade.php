<article class="card">
  @if (!empty($resource['ThumbnailFile']))
    <img src="uploads/{{ rawurlencode($resource['ThumbnailFile']) }}" alt="{{ $resource['Title'] }}">
  @else
    <img src="images/library.jpg" alt="">
  @endif
  <h3>{{ $resource['Title'] }}</h3>
  <p>{{ $resource['CourseName'] }}: {{ $resource['Description'] ?? '' }}</p>
  <p class="meta">
    <span class="badge">{{ $resource['Level'] }}</span>
    <span class="duration">{{ formatDuration((int) $resource['DurationWeeks']) }}</span>
  </p>
  <a href="{{ $resource['URL'] }}" target="_blank" rel="noopener">Open resource</a>
  <a href="edit.php?id={{ (int) $resource['ResourceID'] }}">Edit</a>
  <a href="delete.php?id={{ (int) $resource['ResourceID'] }}">Delete</a>
</article>