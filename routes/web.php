<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Landing page
Route::get('/', function () {
    return view('landing');
});

// Admin routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::get('/empresas', function () {
        return view('admin.empresas');
    })->name('empresas');
    
    Route::get('/funcionarios', function () {
        return view('admin.funcionarios');
    })->name('funcionarios');
    
    Route::get('/documentos', function () {
        return view('admin.documentos');
    })->name('documentos');
    
    Route::get('/chamados', function () {
        return view('admin.chamados');
    })->name('chamados');
    
    Route::get('/alertas', function () {
        return view('admin.alertas');
    })->name('alertas');
    
    Route::get('/logs', function () {
        return view('admin.logs');
    })->name('logs');
});

// Empresa routes
Route::middleware(['auth:empresa'])->prefix('empresa')->name('empresa.')->group(function () {
    Route::get('/dashboard', function () {
        return view('empresa.dashboard');
    })->name('dashboard');
    
    Route::get('/funcionarios', function () {
        return view('empresa.funcionarios');
    })->name('funcionarios');
    
    Route::get('/documentos', function () {
        return view('empresa.documentos');
    })->name('documentos');
    
    Route::get('/chamados', function () {
        return view('empresa.chamados');
    })->name('chamados');
});

// Funcionário routes (public access with CPF/Date validation)
Route::prefix('funcionario')->name('funcionario.')->group(function () {
    Route::get('/documentos', function () {
        return view('funcionario.documentos');
    })->name('documentos');
});

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/empresa/login', function () {
    return view('auth.empresa-login');
})->name('empresa.login');

Route::post('/empresa/login', [AuthController::class, 'empresaLogin']);
