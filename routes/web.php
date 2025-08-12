<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AutoresController;


Route::get('/registrar/autor',[AutoresController::class,'exibe_formulario'])->name('formulario_autor');

Route::get('/mostra/autor',[AutoresController::class,'exibe_autores'])->name('exibe_autores');

Route::post('/registrar/autor/salvar',[AutoresController::class,'salvar_autor'])->name('formulario_autor_salva');

Route::get('/', function () {
    return view('welcome');
});


Route::get('/primeiraaula', function () {
    return view('paginanova');
});



Route::get('/modal', function () {
    return view('teste_modal');
})->name('modal');





Route::get('/inicial', function () {
    return view('inicial');
})->name('calculadora');


Route::prefix('/usuarios')->group(function () {
    Route::match(['get', 'post'], '/todos', [UserController::class, 'todos']);
 
});



Route::get('/aula', function () {
    return view('inicial');
})->name("mudar");


Route::get('/vinicius', function () {
    return view('inicial');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
