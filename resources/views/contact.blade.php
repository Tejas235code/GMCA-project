@extends('layouts.app')

@section('content')
<div class="container single">
    <h2>Contact Us</h2>

    <form class="contact-form">
        <div class="contact-grid">
            <div>
                <label>Name:</label>
                <input type="text" placeholder="Enter Name">
            </div>

            <div>
                <label>Email:</label>
                <input type="email" placeholder="Enter Email">
            </div>

            <div class="full-width">
                <label>Address:</label>
                <textarea rows="4" placeholder="Enter Address"></textarea>
            </div>
        </div>

        <input type="submit" value="Submit">
    </form>
</div>
@endsection
