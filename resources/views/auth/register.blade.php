@extends('layouts.app')
@section('title', 'Register')
@section('content')
<h1>Register</h1>
@include('partials.errors')
<form action="{{ route('register.submit') }}" method="POST">
    @csrf
    <p><label>Name <input name="name" value="{{ old('name') }}" required></label></p>
    <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
    <p><label>Password <input type="password" name="password" required></label></p>
    <p><label>Confirm Password <input type="password" name="password_confirmation" required></label></p>
    <button type="submit">Register</button>
</form>
@endsection
