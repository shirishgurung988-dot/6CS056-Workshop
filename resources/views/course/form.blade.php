@php($course = $course ?? new \App\Models\Course(['is_active' => true]))
<label>Name</label>
<input type="text" name="name" value="{{ old('name', $course->name) }}" required>
@error('name')<p>{{ $message }}</p>@enderror
<label>Description</label>
<textarea name="description">{{ old('description', $course->description) }}</textarea>
<label>Duration (weeks)</label>
<input type="number" name="duration" min="1" value="{{ old('duration', $course->duration) }}" required>
<label>Fee</label>
<input type="number" name="fee" min="0" step="0.01" value="{{ old('fee', $course->fee) }}" required>
<label>Difficulty</label>
<select name="difficulty" required>
    @foreach(['Easy', 'Medium', 'Hard'] as $level)
        <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
    @endforeach
</select>
<input type="hidden" name="is_active" value="0">
<label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))> Active</label>
