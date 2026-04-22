<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\ChatController;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/signup', [PageController::class, 'signup'])->name('signup');
Route::get('/dashboard', [PageController::class, 'explore'])->name('dashboard');
Route::get('/explore', [PageController::class, 'explore'])->name('explore');
Route::get('/destination/{slug}', [PageController::class, 'destination'])->name('destination.show');
Route::get('/planner', [PageController::class, 'planner'])->name('planner');
Route::post('/planner/generate', [PlannerController::class, 'generate'])->name('planner.generate');
Route::get('/chat', [PageController::class, 'chat'])->name('chat');
Route::post('/chat/reply', [ChatController::class, 'reply'])->name('chat.reply');
Route::get('/journal', [PageController::class, 'journal'])->name('journal');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
