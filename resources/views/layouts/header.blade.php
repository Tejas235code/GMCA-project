<!-- TOP HEADER -->
<div class="top-header">

    <!-- LEFT: PROFILE IMAGE LOGIN -->
    <div class="left-profiles">
        <div class="profile-group">

            <form method="POST" action="/photo-login" class="profile-item">
                @csrf
                <input type="hidden" name="photo" value="tejas">
                <button style="border:none;background:none">
                    <img src="{{ asset('images/tejas.jpeg') }}">
                </button>
                <span>Tejas</span>
            </form>

            <form method="POST" action="/photo-login" class="profile-item">
                @csrf
                <input type="hidden" name="photo" value="devansh">
                <button style="border:none;background:none">
                    <img src="{{ asset('images/devansh.jpeg') }}">
                </button>
                <span>Devansh</span>
            </form>

            <form method="POST" action="/photo-login" class="profile-item">
                @csrf
                <input type="hidden" name="photo" value="pritam">
                <button style="border:none;background:none">
                    <img src="{{ asset('images/pritam.jpg') }}">
                </button>
                <span>Pritam</span>
            </form>

        </div>
    </div>

    <!-- CENTER: WELCOME -->
    <div class="welcome-text">
        <h1>Welcome to Devansh, Pritam and Tejas Webpage</h1>
        <h2><b>Group No:-7</b></h2>

        @if(auth()->check())
            <p style="color:green">Welcome, {{ auth()->user()->name }}</p>
        @else
            <p style="color:white">Welcome Guest</p>
        @endif
    </div>

    <!-- RIGHT: LOGO -->
    <div class="welcome-logo">
        <img src="{{ asset('images/clg logo.jpeg') }}">
    </div>

</div>

<!-- NAV BAR -->
<div class="nav-bar">
    <div class="nav-title">
        
    </div>

    <div class="menu">
        <a href="/">Home</a>
        <a href="/about">About Us</a>
        <a href="/services">Services</a>
        <a href="/contact">Contact</a>
     @if(auth()->check())
            <a href="/ug-form">UG Form</a>
            <a href="/ug-list">View Records</a>
            <a href="/calc">Calculator</a>
            
        @endif


        <!-- <a href="/ug-form" target="_blank">UG Info</a> -->

       @if(auth()->check())
            <form method="POST" action="/logout" style="display:inline">
                @csrf
                <button style="background:none;border:none;color:white;cursor:pointer">
                    Logout
                </button>
            </form>
        @else
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        @endif

    </div>
</div>
