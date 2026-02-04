<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\controller_animal;
use App\Http\Controllers\controller_duenos;

// Rutas para Animales
Route::get('/animales', [controller_animal::class, 'index']); //Ver animales
Route::post('/animales', [controller_animal::class, 'guardar']); //Añadir un animal
Route::get('/animales/{id}', [controller_animal::class, 'ver']); //Mostrar un animal
Route::put('/animales/{id}', [controller_animal::class, 'editar']); //Modificar animal ya exsitente
Route::delete('/animales/{id}', [controller_animal::class, 'eliminar']); //Eliminar un animal

// Rutas para Dueños (Para poder crearlos y ver la cascada)
Route::get('/duenos', [controller_duenos::class, 'listar']); //Ver dueños y sus animales
Route::post('/duenos', [controller_duenos::class, 'crear']); //Añadir un dueño
Route::delete('/duenos/{id}', [controller_duenos::class, 'eliminar']); //Eliminar dueño

//Aparece despues de hacer el comando api
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');