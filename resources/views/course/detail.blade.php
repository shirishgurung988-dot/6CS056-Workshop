<!DOCTYPE html>
<html>
<head><title>{{ $course->name }}</title></head>
<body>
@include('components.navbar')
<h1>{{ $course->name }}</h1>
<p>{{ $course->description }}</p>
<p>Duration: {{ $course->duration }} weeks</p>
<p>Fee: {{ number_format($course->fee, 2) }}</p>
<p>Difficulty: {{ $course->difficulty }}</p>
<p>Active: {{ $course->is_active ? 'Yes' : 'No' }}</p>
<a href="{{ route('courses.index') }}">Back</a>
</body>
</html>
