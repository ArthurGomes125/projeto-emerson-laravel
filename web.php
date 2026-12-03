<?php

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'login');
    Route::view('/login', 'login')->name('login');
    Route::view('/cadastro', 'cadastro')->name('cadastro');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/cardapio', 'dashboard')->name('cardapio');
    Route::view('/produtos', 'produtos')->name('produtos.index');
    Route::view('/categorias', 'categorias')->name('categorias.index');
    Route::post('/logout', function () {
        Illuminate\Support\Facades\Auth::logout();

        return redirect()->route('login');
    })->name('logout');
});
