@extends('layouts.app')

@section('content')

<div class="auth-container">
    <div class="auth-title">Login</div>

    <form method="POST" action="/login">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password">
        @error('password') <div class="err">{{ $message }}</div> @enderror

        <button class="auth-btn">Login</button>
    </form>

    <div class="auth-link">
        Don’t have an account? <a href="/register">Register</a>
    </div>
</div>

@endsection
