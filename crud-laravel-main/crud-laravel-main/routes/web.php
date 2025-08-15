<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::resource("/games", GameController::class);

Route::get("/games", [GameController::class, 'index']);
Route::get("/games/create", [GameController::class, 'create']);
Route::post("/games", [GameController::class, 'store']);
Route::get('/games/{game}', [GameController::class, 'show']);
//Route::resource('/games', GameController::class)

Route::get('/hello', function () {
    $data = [
        'filmes' => [
            'Homens de Black',
            'Eu, eu mesmo e Irene',
            'Se bebe não case',
            'Shrek 2',
            'Todo Mundo em Pânico'
        ],
        'logado' => false,
        'username' => 'nato-re'
    ];
      $filmes = [
            'Homens de Black',
            'Eu, eu mesmo e Irene',
            'Se bebe não case',
            'Sherek 2',
            'Todo Mundo em Pânico'
        ];
        $logado = false;
        $username = 'nato-re';
    $data_copia = compact('filmes', 'logado', 'username');

    return view('ola', $data_copia);
});

Route::get('/', function () {
    return "Olá mundo";
});

//Route::get("/games", [\App\Http\Controllers\GameController::class, 'index']);
//Route::get("/games/create", [\App\Http\Controllers\GameController::class, 'create']);
//Route::post("/games", [\App\Http\Controllers\GameController::class, 'store']);
