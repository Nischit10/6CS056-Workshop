<!DOCTYPE html>
<html><head><title>Create Course</title></head><body>
<h1>Create Course</h1>
@if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form action="{{ route('courses.store') }}" method="POST">
@csrf
<p><label>Name <input name="name" value="{{ old('name') }}" required></label></p>
<p><label>Description <textarea name="description">{{ old('description') }}</textarea></label></p>
<p><label>Duration <input type="number" name="duration" value="{{ old('duration') }}" required></label></p>
<p><label>Fee <input type="number" step="0.01" name="fee" value="{{ old('fee') }}" required></label></p>
<p><label>Difficulty <select name="difficulty"><option>Easy</option><option>Medium</option><option>Hard</option></select></label></p>
<p><label><input type="checkbox" name="is_active" value="1" checked> Active</label></p>
<button>Create Course</button>
</form><a href="{{ route('courses.index') }}">Back</a>
</body></html>
