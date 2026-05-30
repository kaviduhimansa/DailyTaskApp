<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>DailyTaskApp</title>

        {{-- 1. Bootstrap CSS --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

        {{-- 2. NEW: GOOGLE FONTS LINKS (Poppins) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        
       {{-- 3. NEW: CSS TO APPLY THE FONT --}}
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background-image: url('/images/bg.png');
                background-size: cover;
                background-position: center; /* Removed the accidental 'git' here */
                background-attachment: fixed;
                background-repeat: no-repeat;
            }
        </style>

    </head>
    <body>
        
        <div class="container d-flex justify-content-center align-items-center vh-100">
            <div class="text-center">
                
                <h1 class="display-4 fw-bold mb-4">Daily Task App</h1>
                
                <a href="/task" class="btn btn-primary btn-lg">View Tasks</a>

            </div>
        </div>

    </body>
</html>