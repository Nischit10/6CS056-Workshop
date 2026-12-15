@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<h1>Create Student</h1>
@include('partials.errors')
<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <p><label>Name <input name="name" value="{{ old('name') }}" required></label></p>
    <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
    <p><label>Phone <input name="phone" value="{{ old('phone') }}" required></label></p>
    <p><label>Address <textarea name="address">{{ old('address') }}</textarea></label></p>
    <p><label>Date of Birth <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"></label></p>
    <button>Create Student</button>
</form>
<a href="{{ route('students.index') }}">Back</a>
@endsection
