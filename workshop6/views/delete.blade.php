@extends('layout')

@section('title', 'Delete Resource | Study Nest')

@section('content')
<section>
  <h2>Delete resource</h2>

  @if ($error)
    <p class="error">{{ $error }}</p>
  @endif

  <p>Are you sure you want to delete <strong>{{ $resource['Title'] }}</strong>?</p>

  <form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
  </form>
</section>
@endsection