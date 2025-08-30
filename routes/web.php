<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstanceController;
use App\Http\Controllers\InstanceGroupController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OpenRouterController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('instances', InstanceController::class);
    Route::get('/instances/import/evolution', [App\Http\Controllers\EvolutionInstanceController::class, 'import'])->name('instances.import');
    Route::get('/evolution-instances/fetch', [App\Http\Controllers\EvolutionInstanceController::class, 'fetch'])->name('evolution-instances.fetch');
    Route::post('/evolution-instances', [App\Http\Controllers\EvolutionInstanceController::class, 'store'])->name('evolution-instances.store');
    Route::post('/evolution-instances/sync', [App\Http\Controllers\EvolutionInstanceController::class, 'sync'])->name('evolution-instances.sync');

    Route::resource('instance-groups', InstanceGroupController::class)->name('index', 'instance-groups.index');
    
    // Rotas para configuração do OpenRouter
    Route::get('/openrouter/config', [OpenRouterController::class, 'index'])->name('openrouter.config');
    Route::post('/openrouter/config', [OpenRouterController::class, 'store'])->name('openrouter.store');
    Route::post('/openrouter/test', [OpenRouterController::class, 'test'])->name('openrouter.test');
    
    // Rotas para gerenciamento de mensagens
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::get('/messages/reports', [MessageController::class, 'reports'])->name('messages.reports');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/retry', [MessageController::class, 'retry'])->name('messages.retry');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.delete');
});

require __DIR__.'/auth.php';
