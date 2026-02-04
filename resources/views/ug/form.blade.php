@extends('layouts.app')

@section('content')
<div class="form-container">

    <div class="form-title">UG Details Form</div>

    <form method="POST" action="/ug-store">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <div class="err">{{ $message }}</div> @enderror

        <label>Enrollment</label>
        <input type="text" name="enrollment" value="{{ old('enrollment') }}">
        @error('enrollment') <div class="err">{{ $message }}</div> @enderror

        <label>Mobile</label>
        <input type="text" name="mobile" value="{{ old('mobile') }}">
        @error('mobile') <div class="err">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course') }}">
        @error('course') <div class="err">{{ $message }}</div> @enderror

        <label>College</label>
        <input type="text" name="college" value="{{ old('college') }}">
        @error('college') <div class="err">{{ $message }}</div> @enderror

        <label>University</label>
        <input type="text" name="university" value="{{ old('university') }}">
        @error('university') <div class="err">{{ $message }}</div> @enderror

        <label>Score Type</label>
        <input type="radio" name="score_type" value="CGPA"> CGPA
        <input type="radio" name="score_type" value="SPI"> SPI
        <input type="radio" name="score_type" value="Percentage"> Percentage
        @error('score_type') <div class="err">{{ $message }}</div> @enderror

        <label>Score</label>
        <input type="text" name="score" value="{{ old('score') }}">
        @error('score') <div class="err">{{ $message }}</div> @enderror

        <button class="submit-btn">Submit</button>
    </form>

</div>
@endsection
