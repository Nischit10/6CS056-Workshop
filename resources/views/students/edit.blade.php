<!DOCTYPE html>
<html><head><title>Edit Student</title></head><body>
<h1>Edit Student</h1>
@if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf @method('PUT')
    <p><label>Name <input name="name" value="{{ old('name', $student->name) }}" required></label></p>
    <p><label>Email <input type="email" name="email" value="{{ old('email', $student->email) }}" required></label></p>
    <p><label>Phone <input name="phone" value="{{ old('phone', $student->phone) }}" required></label></p>
    <p><label>Address <textarea name="address">{{ old('address', $student->address) }}</textarea></label></p>
    <p><label>Date of Birth <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}"></label></p>
    <button>Update Student</button>
</form>
<a href="{{ route('students.index') }}">Back</a>
</body></html>
