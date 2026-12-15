<!DOCTYPE html>
<html><head><title>Edit Course</title></head><body>
<h1>Edit Course</h1>
@if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form action="{{ route('courses.update', $course) }}" method="POST">
@csrf @method('PUT')
<p><label>Name <input name="name" value="{{ old('name', $course->name) }}" required></label></p>
<p><label>Description <textarea name="description">{{ old('description', $course->description) }}</textarea></label></p>
<p><label>Duration <input type="number" name="duration" value="{{ old('duration', $course->duration) }}" required></label></p>
<p><label>Fee <input type="number" step="0.01" name="fee" value="{{ old('fee', $course->fee) }}" required></label></p>
<p><label>Difficulty <select name="difficulty">@foreach(['Easy','Medium','Hard'] as $level)<option @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>@endforeach</select></label></p>
<p><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))> Active</label></p>
<button>Update Course</button>
</form><a href="{{ route('courses.index') }}">Back</a>
</body></html>
