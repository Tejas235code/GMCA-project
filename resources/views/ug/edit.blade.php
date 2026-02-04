@extends('layouts.app')

@section('content')
<div class="form-container">

    <div class="form-title">Edit UG Record</div>

    <form method="POST" action="/ug-update/{{ $record->id }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name',$record->name) }}">
        @error('name') <div class="err">{{ $message }}</div> @enderror

        <label>Enrollment</label>
        <input type="text" name="enrollment" value="{{ old('enrollment',$record->enrollment) }}">
        @error('enrollment') <div class="err">{{ $message }}</div> @enderror

        <label>Mobile</label>
        <input type="text" name="mobile" value="{{ old('mobile',$record->mobile) }}">
        @error('mobile') <div class="err">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email',$record->email) }}">
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course',$record->course) }}">
        @error('course') <div class="err">{{ $message }}</div> @enderror

        <label>College</label>
        <input type="text" name="college" value="{{ old('college',$record->college) }}">
        @error('college') <div class="err">{{ $message }}</div> @enderror

        <label>University</label>
        <input type="text" name="university" value="{{ old('university',$record->university) }}">
        @error('university') <div class="err">{{ $message }}</div> @enderror

        <label>Score Type</label>
        <input type="radio" name="score_type" value="CGPA" {{ $record->score_type=='CGPA'?'checked':'' }}> CGPA
        <input type="radio" name="score_type" value="SPI" {{ $record->score_type=='SPI'?'checked':'' }}> SPI
        <input type="radio" name="score_type" value="Percentage" {{ $record->score_type=='Percentage'?'checked':'' }}> Percentage
        @error('score_type') <div class="err">{{ $message }}</div> @enderror

        <label>Score</label>
        <input type="text" name="score" value="{{ old('score',$record->score) }}">
        @error('score') <div class="err">{{ $message }}</div> @enderror

        <button class="submit-btn">Update</button>
    </form>

</div>
@endsection
