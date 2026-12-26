@extends('layout')

@section('title', 'Login | Study Nest')

@section('content')
<section>
  <h2>Login</h2>

  @if ($error)
    <p>{{ $error }}</p>
  @endif

  <form method="post">
    <input type="text" name="username" placeholder="Username" value="{{ $username_typed }}">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
  </form>
</section>
@endsection