<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body {
            /* Uses Laravel's asset() helper to point to public/images/task_bg.png */
            background-image: url('{{ asset("images/task_bg.png") }}');
            background-size: cover; /* Ensures the image covers the whole screen */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents the image from repeating */
            background-attachment: fixed; /* Keeps the background static when scrolling */
        }
        
        /* Added a slight background to the container to make text readable */
        .glass-container {
            background-color: rgba(255, 255, 255, 0.85); 
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    
<div class="container mt-5 glass-container">
    <div class="text-center mb-4">
        <h1>Daily Tasks</h1>
        <div class="row">
            <div class="col-md-12">
                
                {{-- Error Message Display --}}
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger" role="alert">
                        {{ $error }}
                    </div>
                @endforeach

                {{-- Task Input Form --}}
                <form action="/SaveTask" method="POST">
                    @csrf
                    <input type="text" class="form-control" name="task" placeholder="Enter your Task Here">
                    <br>
                    <input type="submit" class="btn btn-primary" value="SAVE">
                    <input type="reset" class="btn btn-warning" value="CLEAR">
                </form>
                <br>

                {{-- Task Table --}}
               <table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Task</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
            <tr>
                {{-- 1. ID --}}
                <td>{{ $task->id }}</td>
                
                {{-- 2. Task Name --}}
                <td>{{ $task->task }}</td>

                {{-- 3. Status (The Badge) --}}
                <td>
                    @if($task->iscompleted)
                        <span class="badge bg-success">Completed</span>
                    @else
                        <span class="badge bg-warning text-dark">Not Completed</span>
                    @endif
                </td>

                {{-- 4. Action (Buttons) --}}
                <td>
                    {{-- Toggle Button --}}
                    @if($task->iscompleted)
                        <a href="/markasnotcompleted/{{$task->id}}" class="btn btn-danger btn-sm">Mark Not Completed</a>
                    @else
                        <a href="/markascompleted/{{$task->id}}" class="btn btn-primary btn-sm">Mark As Completed</a>
                    @endif

                    {{-- Delete Button --}}
                    <a href="/delete/{{$task->id}}" class="btn btn-warning btn-sm ms-2">Delete</a>

                    {{-- Update Button --}}
                    <a href="/updateview/{{$task->id}}" class="btn btn-warning btn-sm">Update</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
                
            </div>
        </div>
    </div>
</div>

</body>
</html>