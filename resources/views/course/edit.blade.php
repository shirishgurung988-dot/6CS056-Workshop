<!DOCTYPE html>
<html>
<head><title>Edit Course</title></head>
<body>
@include('components.navbar')
<h1>Edit Course</h1>
<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf @method('PUT')
    @include('course.form')
    <button type="submit">Update</button>
</form>
</body>
</html>
