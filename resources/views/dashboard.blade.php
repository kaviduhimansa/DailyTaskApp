<x-app-layout>
    {{-- Breeze Navigation Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Daily Tasks') }}
        </h2>
    </x-slot>

    {{-- 1. Bootstrap CSS (Scoped for the task content) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- 2. Your Custom Glassmorphism Styles --}}
    <style>
        .dashboard-background {
            background-image: url('{{ asset("images/task_bg.png") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: calc(100vh - 73px); /* Accounts for the Breeze navbar height */
            padding-top: 3rem;
            padding-bottom: 3rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .glass-container {
            background: rgba(255, 255, 255, 0.65); 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .page-title {
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: -0.5px;
        }

        .table-wrapper {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .table {
            --bs-table-bg: transparent; 
            margin-bottom: 0;
        }
        
        .table thead th {
            color: #5c6bc0; 
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }
    </style>

    {{-- 3. Your Task Content --}}
    <div class="dashboard-background">
        <div class="container glass-container">
            <div class="text-center mb-5">
                
                <h1 class="page-title mb-4">Daily Tasks</h1>
                
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        
                        {{-- Error Message Display --}}
                        @foreach($errors->all() as $error)
                            <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                                {{ $error }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endforeach

                        {{-- Modern Inline Task Input Form --}}
                        <form action="/SaveTask" method="POST" class="mb-5">
                            @csrf
                            <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden bg-white border">
                                <input type="text" class="form-control border-0 px-4 shadow-none" name="task" placeholder="What do you need to do today?" required>
                                
                                {{-- Calendar / Date Input --}}
                                <input type="date" class="form-control border-0 border-start shadow-none text-muted" name="task_date" style="max-width: 170px;" required>
                                
                                <button class="btn btn-primary px-4 fw-bold" type="submit">SAVE</button>
                                <a href="/deleteall" class="btn btn-danger px-4 border-start fw-bold text-decoration-none d-flex align-items-center" onclick="return confirm('Are you sure you want to delete ALL tasks? This cannot be undone!')">
                                    CLEAR ALL
                                </a>
                            </div>
                        </form>

                        {{-- Clean Task Table --}}
                        <div class="table-wrapper text-start">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">ID</th>
                                            <th>Task</th>
                                            <th>Target Date</th>
                                            <th>Time Added</th>
                                            <th>Status</th>
                                            <th class="pe-4 text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tasks as $task)
                                            <tr>
                                                <td class="ps-4 text-muted fw-bold">#{{ $task->id }}</td>
                                                <td class="fw-medium text-dark">{{ $task->task }}</td>
                                                
                                                {{-- Target Date Display --}}
                                                <td class="text-primary fw-bold">
                                                    @if($task->task_date)
                                                        {{ date('M d, Y', strtotime($task->task_date)) }}
                                                    @else
                                                        <span class="text-muted small">No Date</span>
                                                    @endif
                                                </td>

                                                <td class="text-muted small fw-medium">
                                                    {{ $task->created_at->format('h:i A') }}
                                                </td>

                                                <td>
                                                    @if($task->iscompleted)
                                                        <span class="badge rounded-pill bg-success px-3 py-2 shadow-sm">Completed</span>
                                                    @else
                                                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2 shadow-sm">Pending</span>
                                                    @endif
                                                </td>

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
    </div>
</x-app-layout>