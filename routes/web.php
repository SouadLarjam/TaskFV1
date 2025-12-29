<?php

use Illuminate\Support\Facades\Route;

Route::get('/', App\Livewire\Auth::class);
Route::get('/task', App\Livewire\Task::class);
Route::get('/archive-task', App\Livewire\ArchiveTask::class);


/*Route::get('/', function () {
    return view('auth');
});*/
