@extends('layout')

@section('title', 'Edit Resource | Study Nest')

@section('content')
<section>
  <h2>Edit resource</h2>

  @if ($errors)
    <ul class="errors">
      @foreach ($errors as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="{{ $title }}">

    <label for="url">URL</label>
    <input type="text" id="url" name="url" value="{{ $url }}">

    <label for="course_id">Course</label>
    <select id="course_id" name="course_id">
      <option value="">-- Choose a course --</option>
      @foreach ($courses as $c)
        <option value="{{ $c['CourseID'] }}" @if ($c['CourseID'] == $courseId) selected @endif>
          {{ $c['CourseName'] }}
        </option>
      @endforeach
    </select>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
  </form>
</section>
@endsection