<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $tasks = App\Models\Task::all();
        return view('dashboard', compact('tasks'));
    })->name('dashboard');

    Route::get('/task', function () {
        $tasks = App\Models\Task::all();
        return view('tasks', compact('tasks'));
    })->name('task.index');

    Route::post('/SaveTask', [TaskController::class, 'store'])->name('task.store');
    Route::post('/updatetask', [TaskController::class, 'updatetask'])->name('task.update');
    Route::get('/updateview/{id}', [TaskController::class, 'updateview'])->name('task.updateview');
    Route::get('/markascompleted/{id}', [TaskController::class, 'UpdateTaskAsCompleted'])->name('task.complete');
    Route::get('/markasnotcompleted/{id}', [TaskController::class, 'updateTaskAsNotCompleted'])->name('task.notcompleted');
    Route::get('/delete/{id}', [TaskController::class, 'deleteTask'])->name('task.delete');
    Route::get('/deleteall', [TaskController::class, 'deleteAll'])->name('task.deleteall');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';
