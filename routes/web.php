<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;
use Symfony\Component\Routing\Attribute\Route as AttributeRoute;
use Symfony\Component\Routing\Route as RoutingRoute;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Operaciones
Route::get('/sumar/{num1}/{num2}',[OperacionesController::class,'sumar']);
Route::get('/restar/{num1}/{num2}', [OperacionesController::class, 'restar']);
Route::get('/multiplicar/{num1}/{num2}', [OperacionesController::class, 'multiplicar']);
Route::get('/dividir/{num1}/{num2}', [OperacionesController::class, 'dividir']);

//areas
Route::get('/area/cuadrado/{lado}', [OperacionesController::class, 'areaCuadrado']);
Route::get('/area/rectangulo/{base}/{altura}', [OperacionesController::class, 'areaRectangulo']);
Route::get('/area/triangulo/{base}/{altura}', [OperacionesController::class, 'areaTriangulo']);
Route::get('/area/paralelogramo/{base}/{altura}', [OperacionesController::class, 'areaParalelogramo']);
Route::get('/area/circulo/{radio}', [OperacionesController::class, 'areaCirculo']);
Route::get('/area/trapecio/{baseMayor}/{baseMenor}/{altura}', [OperacionesController::class, 'areaTrapecio']);

// cuadratica
Route::get('/cuadratica/{a}/{b}/{c}', [OperacionesController::class, 'cuadratica']);

Route::get('/', function () {
    return view('welcome');
});
