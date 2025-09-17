<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstacaoController;

Route::get('/', function () {
    // Redireciona a raiz do site para a lista de estações
    return redirect()->route('estacoes.index');
});

Route::resource('estacoes', EstacaoController::class);
