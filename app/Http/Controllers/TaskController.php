<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'task' => 'required|max:100|min:5',
    ]);

    $task = new \App\Models\Task;
    $task->task = $request->task; 
    $task->save();

    // FIX IS HERE: Use redirect, not view
    return redirect()->back();
}
public function UpdateTaskAsCompleted($id)
    {
        // 1. Find the specific task using the ID from the URL
        $task = \App\Models\Task::find($id);

        // 2. Change the 'iscompleted' value to 1 (True)
        $task->iscompleted = 1;

        // 3. Save the update to the database
        $task->save();

        // 4. Redirect back so you can see the change immediately
        return redirect()->back();
    }
public function updateTaskAsNotCompleted($id)
    {
        $task = \App\Models\Task::find($id);
        
        $task->iscompleted = 0; // Set to 0 (False) to mark as Not Done
        $task->save();
        
        return redirect()->back();
    }
public function deleteTask($id)
    {
        $task = \App\Models\Task::find($id); // 1. Find the task
        
        $task->delete(); // 2. Delete it
        
        return redirect()->back(); // 3. Go back to the list
    }
public function updateview($id)
    {
        // 1. Find the specific task in the database using the ID
        $task = \App\Models\Task::find($id);

        // 2. Load the 'updatetask.blade.php' view
        // 3. Pass the task data to the view so we can show it in the text box
        return view('updatetask')->with('taskdata', $task);
    }



    public function updatetask(Request $request)
    {
        $id = $request->id;       // Get the hidden ID
        $task = $request->task;   // Get the new text

        $data = \App\Models\Task::find($id); // Find the row
        $data->task = $task;      // Update the text
        $data->save();            // Save to DB

        return redirect('/task'); // Go back to the main list
    }
public function deleteAll() {
    // This deletes all tasks from the database and resets the IDs
    Task::truncate(); 
    
    return redirect()->back();
}
}
