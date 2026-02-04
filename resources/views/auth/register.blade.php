@extends('layouts.app')

@section('content')

<div class="auth-container">
    <div class="auth-title">Register</div>

    <form method="POST" action="/register">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <div class="err">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password">
        @error('password') <div class="err">{{ $message }}</div> @enderror

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation">

        <button class="auth-btn">Register</button>
    </form>

    <div class="auth-link">
        Already have an account? <a href="/login">Login</a>
    </div>
</div>

@endsection
