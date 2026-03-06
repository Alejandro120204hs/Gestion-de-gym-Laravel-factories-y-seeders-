<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\GestionClienteController;

// Rutas de clientes-----------------------------
// Ruta para mostrar la lista de los clientes
Route::get('/clientes', [GestionClienteController::class, 'index']);
// Ruta para mostrar el formulario de creación de un nuevo cliente
Route::get('/clientes/create', [GestionClienteController::class, 'create']);
// Ruta para guardar el nuevo cliente en la base de datos
Route::post('/clientes', [GestionClienteController::class, 'store'])->name('clientes.store');
// Ruta para mostrar los detalles de un cliente específico
Route::get('/clientes/show/{cliente}', [GestionClienteController::class, 'show']);
// Ruta para mostrar el formulario de editar un cliente
Route::get('/clientes/edit/{gestionCliente}', [GestionClienteController::class, 'edit']);
// Ruta para actualizar los datos de un cliente
Route::put('/clientes/update/{gestionCliente}', [GestionClienteController::class, 'update']);
// Ruta para eliminar un cliente
Route::delete('/clientes/delete/{gestionCliente}', [GestionClienteController::class, 'destroy']);

// Rutas de planes-----------------------------
// Ruta para mostrar la lista de los planes
Route::get('/planes', [PlanController::class, 'index']);
// Ruta para mostrar el formulario de creacion de un nuevo plan
Route::get('/planes/create', [PlanController::class, 'create']);
// Ruta para guardar el nuevo plan en la base de datos
Route::post('/planes', [PlanController::class, 'store'])->name('planes.store)');
// Ruta para mostrar los detalles de un plan específico
Route::get('/planes/show/{plan}', [PlanController::class, 'show']);
// Ruta para mostrar el formulario de editar un plan
Route::get('/planes/edit/{plan}', [PlanController::class, 'edit']);
// Ruta para actualizar los datos de un plan
Route::put('/planes/update/{plan}', [PlanController::class, 'update']);
// Ruta para eliminar un plan
Route::delete('/planes/delete/{plan}', [PlanController::class, 'destroy']);