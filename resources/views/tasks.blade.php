<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body {
            background-image: url('{{ asset("images/task_bg.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Modern Glassmorphism Container */
        .glass-container {
            background: rgba(255, 255, 255, 0.65); 
            backdrop-filter: blur(12px); /* Creates the frosted glass look */
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Styling the heading */
        .page-title {
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: -0.5px;
        }

        /* Smooth Table Container */
        .table-wrapper {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* Make table background transparent so the wrapper handles it */
        .table {
            --bs-table-bg: transparent; 
            margin-bottom: 0;
        }
        
        .table thead th {
            color: #5c6bc0; /* Soft modern blue */
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        /* NEW: Due date badge styling */
        .due-date-badge {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .due-date-overdue {
            background-color: #fdecea;
            color: #c0392b;
        }

        .due-date-today {
            background-color: #fff8e1;
            color: #b8860b;
        }

        .due-date-upcoming {
            background-color: #eaf6ec;
            color: #2e7d32;
        }
    </style>
</head>
<body>
    
<div class="container mt-5 mb-5 glass-container">
    <div class="text-center mb-5">
        
        <a href="/" class="text-decoration-none">
            <h1 class="page-title mb-4">Daily Tasks</h1>
        </a>
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                {{-- Error Message Display --}}
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                        {{ $error }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforeach

               {{-- Modern Inline Task Input Form with Calendar --}}
                <form action="/SaveTask" method="POST" class="mb-5">
                    @csrf
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden bg-white border">
                        
                        {{-- Task Name Input --}}
                        <input type="text" class="form-control border-0 px-4 shadow-none" name="task" placeholder="What do you need to do today?" required>
                        
                        {{-- Simple Calendar / Date Input --}}
                        <input type="date" class="form-control border-0 border-start shadow-none text-muted" name="task_date" style="max-width: 170px;" required>
                        
                        {{-- Buttons --}}
                        <button class="btn btn-primary px-4 fw-bold" type="submit">SAVE</button>
                        <a href="/deleteall" class="btn btn-danger px-4 border-start fw-bold text-decoration-none d-flex align-items-center" onclick="return confirm('Are you sure you want to delete ALL tasks? This cannot be undone!')">
                            CLEAR ALL
                        </a>
                    </div>
                </form>

                {{-- Clean Task Table --}}
                <div class="table-wrapper">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Task</th>
                                    <th>Due Date</th> {{-- NEW: Due Date Header --}}
                                    <th>Time Added</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    <tr>
                                        {{-- 1. ID --}}
                                        <td class="ps-4 text-muted fw-bold">#{{ $task->id }}</td>
                                        
                                        {{-- 2. Task Name --}}
                                        <td class="fw-medium text-dark">{{ $task->task }}</td>

                                        {{-- 3. Due Date (NEW) --}}
                                        <td>
                                            @if($task->task_date)
                                                @php
                                                    $dueDate = \Carbon\Carbon::parse($task->task_date);
                                                    $isOverdue = $dueDate->isPast() && !$dueDate->isToday() && !$task->iscompleted;
                                                    $isToday = $dueDate->isToday();
                                                @endphp
                                                <span class="due-date-badge {{ $isOverdue ? 'due-date-overdue' : ($isToday ? 'due-date-today' : 'due-date-upcoming') }}">
                                                    {{ $dueDate->format('M d, Y') }}
                                                    @if($isOverdue) (Overdue) @elseif($isToday) (Today) @endif
                                                </span>
                                            @else
                                                <span class="text-muted small">No due date</span>
                                            @endif
                                        </td>

                                        {{-- 4. Time Added --}}
                                        <td class="text-muted small fw-medium">
                                            {{ $task->created_at->format('h:i A') }}
                                        </td>

                                        {{-- 5. Status --}}
                                        <td>
                                            @if($task->iscompleted)
                                                <span class="badge rounded-pill bg-success px-3 py-2 shadow-sm">Completed</span>
                                            @else
                                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2 shadow-sm">Pending</span>
                                            @endif
                                        </td>

                                        {{-- 6. Action (Buttons) --}}
                                        <td class="pe-4 text-end">
                                            @if($task->iscompleted)
                                                <a href="/markasnotcompleted/{{$task->id}}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Revert</a>
                                            @else
                                                <a href="/markascompleted/{{$task->id}}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">Complete</a>
                                            @endif

                                            <a href="/updateview/{{$task->id}}" class="btn btn-info btn-sm text-white rounded-pill px-3 ms-1 shadow-sm">Edit</a>
                                            <a href="/delete/{{$task->id}}" class="btn btn-danger btn-sm rounded-pill px-3 ms-1 shadow-sm">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>