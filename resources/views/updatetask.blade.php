<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    
    <div class="container mt-5">
        <div class="text-center">
            <h1>Update Task</h1>
            
            <div class="row">
                <div class="col-md-12">
                    
                    {{-- FORM STARTS HERE --}}
                    {{-- This form sends the data to the POST route '/updatetask' --}}
                    <form action="/updatetask" method="POST">
                        @csrf 
                        
                        {{-- 1. Hidden ID Field --}}
                        {{-- We hide this because the user doesn't need to see it, but the Controller NEEDS it to know which row to update --}}
                        <input type="hidden" name="id" value="{{ $taskdata->id }}">
                        
                        {{-- 2. Task Input Field --}}
                        {{-- value="{{ $taskdata->task }}" puts the OLD text in the box automatically --}}
                        <input type="text" class="form-control" name="task" value="{{ $taskdata->task }}">
                        <br>
                        
                        {{-- 3. Buttons --}}
                        <input type="submit" class="btn btn-warning" value="Update">
                        &nbsp;&nbsp;
                        <a href="/task" class="btn btn-danger">Cancel</a>
                        
                    </form>
                    
                </div>
            </div>
        </div>
    </div>

</body>
</html>