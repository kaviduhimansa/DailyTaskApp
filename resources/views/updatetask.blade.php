<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task</title>
    
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    {{-- Google Fonts (Poppins) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('/images/bg.png'); /* Using the same background as your welcome page */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
        
        /* Modern Glassmorphism Container */
        .glass-container {
            background: rgba(255, 255, 255, 0.65); 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    
<div class="container min-vh-100 d-flex justify-content-center align-items-center">
    
    {{-- We restrict the max-width so the form isn't stretched too wide on big screens --}}
    <div class="glass-container w-100" style="max-width: 600px;">
        
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #2c3e50; letter-spacing: -1px;">Update Task</h2>
            <p class="text-muted small">Make changes to your task details below.</p>
        </div>

        {{-- Error Message Display --}}
        @foreach($errors->all() as $error)
            <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                {{ $error }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endforeach

        {{-- Form --}}
        {{-- Uses the named route to prevent 404 URL mismatch errors --}}
        <form action="{{ route('task.update') }}" method="POST">
            @csrf
            
            {{-- Hidden input to pass the ID of the task being updated --}}
            <input type="hidden" name="id" value="{{ $taskdata->id }}">

            {{-- Task Name Input --}}
            <div class="mb-4">
                <label class="form-label fw-semibold text-muted ms-2">Task Description</label>
                <input type="text" class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4" name="task" value="{{ $taskdata->task }}" required>
            </div>

            {{-- Task Date Input --}}
            <div class="mb-5">
                <label class="form-label fw-semibold text-muted ms-2">Target Date</label>
                <input type="date" class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4 text-muted" name="task_date" value="{{ $taskdata->task_date }}">
            </div>

            {{-- Action Buttons --}}
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-bold">Update</button>
                
                {{-- Returns to dashboard --}}
                <a href="/dashboard" class="btn btn-light btn-lg rounded-pill px-5 shadow-sm fw-bold text-secondary">Cancel</a>
            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>