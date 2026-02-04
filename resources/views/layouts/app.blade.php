<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WTP Project</title>
    <link rel="stylesheet" href="{{ asset('css/indexstyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/form_theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/record_style.css') }}">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=1">

</head>
<body>

@include('layouts.header')

<main>
    @yield('content')
</main>

@include('layouts.footer')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="score_type"]');
    const scoreBox = document.getElementById('scoreBox');

    if (!radios || !scoreBox) return;

    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            scoreBox.style.display = 'block';
        });
    });
});
</script>

</body>
</html>
