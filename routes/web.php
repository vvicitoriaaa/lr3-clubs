<?php

use App\Http\Controllers\ClubController;
use Illuminate\Support\Facades\Route;

// Главная страница сразу ведёт на список клубов
Route::redirect('/', '/clubs');

// Одна строка создаёт все пути контроллера
Route::resource('clubs', ClubController::class);
