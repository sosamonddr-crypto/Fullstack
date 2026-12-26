@extends('layout')

@section('title', 'Register | Study Nest')

@section('content')
<section>
  <h2>Register</h2>

  @if ($error)
    <p>{{ $error }}</p>
  @endif

  <form method="post">
    <input type="text" name="username" placeholder="Username" value="{{ $username_typed }}">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Register</button>
  </form>
</section>
@endsection