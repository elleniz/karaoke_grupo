<?php
//versão de routes testando os resource p nao ter q escrever tudo, menos o search :()
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

###### Login ######

Route::get('/login', [\App\Http\Controllers\LoginController::class, 'index'])->name('login');
Route::post('/login', [\App\Http\Controllers\LoginController::class, 'autenticar'])->name('login.autenticar');
Route::get('/logout', [\App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

###### fim Login ######

Route::middleware('autenticado')->group(function () {

    ###### Sala ######

    Route::resource('sala', \App\Http\Controllers\SalaController::class)->except(['show']);
    Route::post(
        '/sala/search',
        [\App\Http\Controllers\SalaController::class, 'search']
    )->name('sala.search');

    ###### fim Sala ######

    ###### Usuario ######

    Route::resource('usuario', \App\Http\Controllers\UsuarioController::class)->except(['show']);
    Route::post(
        '/usuario/search',
        [\App\Http\Controllers\UsuarioController::class, 'search']
    )->name('usuario.search');

    ###### fim Usuario ######

    ###### Produto ######

    Route::resource('produto', \App\Http\Controllers\ProdutoController::class)->except(['show']);
    Route::post(
        '/produto/search',
        [\App\Http\Controllers\ProdutoController::class, 'search']
    )->name('produto.search');

    ###### fim Produto ######

    ###### Playlist ######

    Route::resource('playlist', \App\Http\Controllers\PlaylistController::class)->except(['show']);
    Route::post(
        '/playlist/search',
        [\App\Http\Controllers\PlaylistController::class, 'search']
    )->name('playlist.search');

    ###### fim Playlist ######

    ###### Reserva ######

    Route::get(
        '/reserva/report',
        [\App\Http\Controllers\RelatorioController::class, 'reservas']
    )->name('reserva.report');
    Route::resource('reserva', \App\Http\Controllers\ReservaController::class)->except(['show']);
    Route::post(
        '/reserva/search',
        [\App\Http\Controllers\ReservaController::class, 'search']
    )->name('reserva.search');

    ###### fim Reserva ######

    ###### Compra ######

    Route::get(
        '/compra/report',
        [\App\Http\Controllers\RelatorioController::class, 'compras']
    )->name('compra.report');
    Route::resource('compra', \App\Http\Controllers\CompraController::class)->except(['show']);
    Route::post(
        '/compra/search',
        [\App\Http\Controllers\CompraController::class, 'search']
    )->name('compra.search');

    ###### fim Compra ######

    ###### Musica ######

    Route::resource('musica', \App\Http\Controllers\MusicaController::class)->except(['show']);
    Route::post(
        '/musica/search',
        [\App\Http\Controllers\MusicaController::class, 'search']
    )->name('musica.search');

    ###### fim Musica ######

    ###### Equipamento ######

    Route::get(
        '/equipamento/report',
        [\App\Http\Controllers\RelatorioController::class, 'equipamentos']
    )->name('equipamento.report');
    Route::resource('equipamento', \App\Http\Controllers\EquipamentoController::class)->except(['show']);
    Route::post(
        '/equipamento/search',
        [\App\Http\Controllers\EquipamentoController::class, 'search']
    )->name('equipamento.search');

    ###### fim Equipamento ######

    ###### Grafico ######

    Route::get('/grafico', [\App\Http\Controllers\GraficoController::class, 'index'])->name('grafico');

    ###### fim Grafico ######
});
