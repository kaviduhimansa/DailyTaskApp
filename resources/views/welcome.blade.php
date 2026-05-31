<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>DailyTaskApp - Welcome</title>

        {{-- 1. Bootstrap CSS --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

        {{-- 2. Google Fonts (Poppins) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;800&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        {{-- 3. CSS for Background and Calendar --}}
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background-image: url('/images/bg.png'); /* Your background image */
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
            }

            /* Glassmorphism Container (Made slightly tighter for the smaller calendar) */
            .glass-container {
                background: rgba(255, 255, 255, 0.65); 
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.8);
                border-radius: 20px;
                padding: 25px; /* Reduced padding */
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            }

            /* Calendar Specific CSS */
            .calendar-days div, .calendar-dates div {
                width: 14.28%; 
                text-align: center;
                padding: 8px 0; /* Slightly tighter padding */
                font-size: 0.9rem; /* Slightly smaller text */
            }
            
            .calendar-dates div {
                border-radius: 50%;
                cursor: pointer;
                transition: all 0.2s ease-in-out;
                font-weight: 500;
                color: #2c3e50;
            }

            .calendar-dates div:hover:not(.empty) {
                background-color: rgba(255, 255, 255, 0.9);
                transform: scale(1.1);
            }

            .calendar-dates div.today {
                background-color: #5c6bc0; 
                color: white;
                font-weight: bold;
                box-shadow: 0 4px 10px rgba(92, 107, 192, 0.4);
            }

            .calendar-dates div.empty {
                cursor: default;
            }
        </style>
    </head>
    <body>
        
        {{-- Auth Navigation Buttons (Top Right) --}}
        <div class="position-absolute top-0 end-0 p-4" style="z-index: 100;">
            @if (Route::has('login'))
                @auth
                    {{-- If logged in, show Dashboard button --}}
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary fw-bold rounded-pill px-4 shadow-sm bg-white">Dashboard</a>
                @else
                    {{-- If NOT logged in, show Login and Sign Up --}}
                    <a href="{{ route('login') }}" class="btn btn-outline-primary fw-bold rounded-pill px-4 me-2 shadow-sm bg-white">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">Sign up</a>
                    @endif
                @endauth
            @endif
        </div>

        {{-- Updated Layout: Two Columns --}}
        <div class="container min-vh-100 d-flex align-items-center">
            <div class="row w-100 align-items-center">
                
                {{-- LEFT SIDE: Text and Button --}}
                <div class="col-md-6 text-center text-md-start mb-5 mb-md-0 ps-md-5">
                    <h1 class="display-3 fw-bold mb-4" style="color: #2c3e50; letter-spacing: -2px;">Daily Task App</h1>
                    <p class="lead text-muted mb-5 fw-medium" style="max-width: 400px;">Organize your day, track your goals, and get things done efficiently.</p>
                    <a href="/task" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow fw-bold">View Tasks</a>
                </div>

                {{-- RIGHT SIDE: Smaller Calendar --}}
                <div class="col-md-6 d-flex justify-content-center justify-content-md-end pe-md-5">
                    
                    {{-- Restricted max-width to make the calendar smaller --}}
                    <div class="glass-container w-100" style="max-width: 340px;">
                        {{-- Header with Month and Buttons --}}
                        <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                            <button id="prevMonth" class="btn btn-light btn-sm rounded-circle shadow-sm fw-bold border-0 text-primary">&lt;</button>
                            <h5 id="monthYear" class="mb-0 fw-bold" style="color: #5c6bc0;"></h5>
                            <button id="nextMonth" class="btn btn-light btn-sm rounded-circle shadow-sm fw-bold border-0 text-primary">&gt;</button>
                        </div>

                        {{-- Day Names --}}
                        <div class="calendar-days d-flex text-muted small fw-bold mb-2">
                            <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                        </div>

                        {{-- Date Numbers --}}
                        <div id="calendarDates" class="calendar-dates d-flex flex-wrap">
                            </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- JavaScript for the Calendar Logic --}}
        <script>
            const monthYear = document.getElementById('monthYear');
            const calendarDates = document.getElementById('calendarDates');
            let currentDate = new Date();

            function renderCalendar() {
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();

                const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                monthYear.innerText = `${monthNames[month]} ${year}`;

                const firstDayIndex = new Date(year, month, 1).getDay(); 
                const lastDay = new Date(year, month + 1, 0).getDate(); 

                let datesHTML = "";

                for (let i = 0; i < firstDayIndex; i++) {
                    datesHTML += `<div class="empty"></div>`;
                }

                const today = new Date();
                for (let i = 1; i <= lastDay; i++) {
                    if (i === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                        datesHTML += `<div class="today">${i}</div>`;
                    } else {
                        datesHTML += `<div>${i}</div>`;
                    }
                }

                calendarDates.innerHTML = datesHTML;
            }

            document.getElementById('prevMonth').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            document.getElementById('nextMonth').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            renderCalendar();
        </script>

    </body>
</html>