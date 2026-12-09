<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SalasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GlowController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/

// Rota da página inicial
Route::get('/', [HomeController::class, 'index'])->name('home.index');

// Rota do dashboard (autenticada)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Rotas de posts (autenticadas)
Route::resource('/posts', PostController::class)
    ->middleware(['auth']);

// Rotas de salas
Route::get('/salas/{mentor_id}', [SalasController::class, 'index'])->name('salas.index');
Route::get('/salas/post/{post_id}', [SalasController::class, 'show'])->name('salas.show');

// Rota para adicionar um comentário
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

// Rota para curtir um post
Route::post('/posts/{post}/like', [LikeController::class, 'store'])->name('like.store');

// Rota para excluir um comentário
Route::delete('comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

// Rota para excluir um like
Route::delete('likes/{postId}', [LikeController::class, 'destroy'])->name('like.destroy');

// Rotas de perfil (autenticadas)
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// Rotas de glows (autenticadas)
Route::middleware('auth')->group(function () {
    Route::get('/glows', [GlowController::class, 'index'])->name('glows.index');
    Route::post('/glows', [GlowController::class, 'store'])->name('glows.store');
    Route::put('/glows/{glow}', [GlowController::class, 'update'])->name('glows.update');
    Route::delete('/glows/{glow}', [GlowController::class, 'destroy'])->name('glows.destroy');
});

// routes/web.php
Route::post('/glows/{glow}/like', [GlowController::class, 'like'])->name('glows.like');
Route::post('/glows/{glow}/unlike', [GlowController::class, 'unlike'])->name('glows.unlike');


// Rota de atualização de perfil (autenticada)
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Inclui rotas de autenticação
require __DIR__.'/auth.php';
