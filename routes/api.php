<?php

use App\Http\Controllers\MedicoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/medicos', [MedicoController::class, 'store']);
Route::get('/medicos', [MedicoController::class, 'index']);
Route::get('/medicos/{id}', [MedicoController::class, 'show']);
Route::put('/medicos', [MedicoController::class, 'update']);
Route::delete('/medicos/{id}', [MedicoController::class, 'delete']);
Route::get('/medicos-especialista', [MedicoController::class, 'especialista']);
Route::get('/medicos-cpf', [MedicoController::class, 'cpf']);
