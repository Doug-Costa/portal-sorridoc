<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ChamadoController;
use App\Http\Controllers\AlertaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/empresa/login', [AuthController::class, 'empresaLogin']);

Route::middleware(['cors', 'auth:jwt_admin'])->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // Admin-only routes
    Route::middleware(['auth.admin'])->group(function () {
        // Super Admin Only
        Route::middleware(['auth.admin:super_admin'])->group(function () {
            Route::apiResource('admins', AdminController::class);
        });

        // Super Admin & Admin Only
        Route::middleware(['auth.admin:super_admin,admin'])->group(function () {
            Route::get('/logs', [AdminController::class, 'logs']);
            Route::get('/funcionarios/{funcionario}/historico', [FuncionarioController::class, 'historico']);
        });

        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        
        // Empresa management
        Route::apiResource('empresas', EmpresaController::class);
        Route::get('/empresas/{empresa}/funcionarios', [EmpresaController::class, 'funcionarios']);
        Route::get('/empresas/{empresa}/documentos', [EmpresaController::class, 'documentos']);
        
        // Funcionario management
        Route::apiResource('funcionarios', FuncionarioController::class);
        Route::get('/funcionarios/{funcionario}/documentos', [FuncionarioController::class, 'documentos']);
        Route::post('/funcionarios/{funcionario}/mover-empresa', [FuncionarioController::class, 'moverEmpresa']);
        
        // Documento management
        Route::apiResource('documentos', DocumentoController::class);
        Route::get('/documentos/{documento}/download', [DocumentoController::class, 'download']);
        Route::post('/documentos/upload', [DocumentoController::class, 'upload']);
        Route::get('/documentos/vencendo', [DocumentoController::class, 'vencendo']);
        Route::get('/documentos/vencidos', [DocumentoController::class, 'vencidos']);
        
        // Chamado management
        Route::apiResource('chamados', ChamadoController::class);
        Route::post('/chamados/{chamado}/responder', [ChamadoController::class, 'responder']);
        Route::post('/chamados/{chamado}/fechar', [ChamadoController::class, 'fechar']);
        Route::get('/chamados/abertos', [ChamadoController::class, 'abertos']);
        
        // Alerta management
        Route::apiResource('alertas', AlertaController::class);
        Route::post('/alertas/{alerta}/resolver', [AlertaController::class, 'resolver']);
        Route::get('/alertas/pendentes', [AlertaController::class, 'pendentes']);
        Route::get('/alertas/urgentes', [AlertaController::class, 'urgentes']);
    });
});

// Public routes for empresas and funcionários
Route::get('/public/empresas/{cnpj}/info', [EmpresaController::class, 'publicInfo']);
Route::get('/public/funcionarios/{cpf}/documentos', [FuncionarioController::class, 'publicDocumentos']);
Route::get('/public/documentos/{documento}/download', [DocumentoController::class, 'publicDownload']);

// Landing page route
Route::get('/', function () {
    return view('landing');
});
