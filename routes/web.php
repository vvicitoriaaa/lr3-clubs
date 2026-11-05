<?php

use App\Http\Controllers\ClubController;
use Illuminate\Support\Facades\Route;

// Главная страница сразу ведёт на список клубов
Route::redirect('/', '/clubs');

// Одна строка создаёт все пути: index, create, store, show, edit, update, destroy
Route::resource('clubs', ClubController::class);
