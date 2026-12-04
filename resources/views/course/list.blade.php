<!DOCTYPE html>
<html>
<head><title>Courses</title></head>
<body>
@include('components.navbar')
<h1>Courses</h1>
@if(session('success'))<p>{{ session('success') }}</p>@endif
<a href="{{ route('courses.create') }}">Create Course</a>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Actions</th></tr>
    @forelse($courses as $course)
        <tr>
            <td>{{ $course->id }}</td><td>{{ $course->name }}</td>
            <td>{{ $course->duration }} weeks</td><td>{{ number_format($course->fee, 2) }}</td>
            <td>
                <a href="{{ route('courses.show', $course) }}">View</a>
                @can('manage-course', $course)
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No courses found.</td></tr>
    @endforelse
</table>
</body>
</html>
