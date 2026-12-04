<!DOCTYPE html>
<html>
<head><title>Create Course</title></head>
<body>
@include('components.navbar')
<h1>Create Course</h1>
<form action="{{ route('courses.store') }}" method="POST">
    @csrf
    @include('course.form')
    <button type="submit">Create</button>
</form>
</body>
</html>
