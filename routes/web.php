<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/task', function () {
$data = \App\Models\Task::all();

    return view('tasks')->with('tasks', $data);
});

/*controller */
Route::post('/SaveTask', [TaskController::class, 'store']);

Route::get('/markascompleted/{id}', [TaskController::class, 'UpdateTaskAsCompleted']);

Route::get('/markasnotcompleted/{id}', [TaskController::class, 'updateTaskAsNotCompleted']);

Route::get('/delete/{id}', [TaskController::class, 'deleteTask']);
Route::get('/updateview/{id}', [TaskController::class, 'updateview']);
// This handles the form submission from the Update page
Route::post('/updatetask', [TaskController::class, 'updatetask']);

Route::get('/deleteall', [App\Http\Controllers\TaskController::class, 'deleteAll']);
Route::post('/updatetasks', [App\Http\Controllers\TaskController::class, 'updateTask']);