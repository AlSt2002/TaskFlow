<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('home');


Route::resource('projects', ProjectController::class);
Route::resource('projects.tasks', TaskController::class);

Route::post('/projects/{project}/tasks/reorder', [TaskController::class, 'reorder'])
    ->name('projects.tasks.reorder');
