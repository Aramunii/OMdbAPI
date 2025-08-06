<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rota para buscar filmes com múltiplos filtros (DEVE VIR ANTES das rotas /movies)
Route::get('/search', [MovieController::class, 'search'])->name('movies.search');

// Rota para estatísticas
Route::get('/stats', [MovieController::class, 'stats'])->name('movies.stats');

// Rotas para consulta de filmes
Route::prefix('movies')->group(function () {
    // Listar todos os filmes com filtros
    Route::get('/', [MovieController::class, 'index'])->name('movies.index');
    
    // Buscar filme por ID
    Route::get('/{id}', [MovieController::class, 'show'])->name('movies.show');
    
    // Buscar filmes por título
    Route::get('/search/title/{title}', [MovieController::class, 'searchByTitle'])->name('movies.search.title');
    
    // Buscar filmes por ano
    Route::get('/search/year/{year}', [MovieController::class, 'searchByYear'])->name('movies.search.year');
    
    // Buscar filmes por diretor
    Route::get('/search/director/{director}', [MovieController::class, 'searchByDirector'])->name('movies.search.director');
    
    // Buscar filmes por gênero
    Route::get('/search/genre/{genre}', [MovieController::class, 'searchByGenre'])->name('movies.search.genre');
    
    // Buscar filmes por avaliação IMDb
    Route::get('/search/rating/{rating}', [MovieController::class, 'searchByRating'])->name('movies.search.rating');
    
    // Buscar filmes mais recentes
    Route::get('/latest/{limit?}', [MovieController::class, 'latest'])->name('movies.latest');
    
    // Buscar filmes mais bem avaliados
    Route::get('/top-rated/{limit?}', [MovieController::class, 'topRated'])->name('movies.top-rated');
    
    // Buscar filmes por década
    Route::get('/decade/{decade}', [MovieController::class, 'searchByDecade'])->name('movies.search.decade');
    
    // Buscar filmes por país
    Route::get('/search/country/{country}', [MovieController::class, 'searchByCountry'])->name('movies.search.country');
    
    // Buscar filmes por idioma
    Route::get('/search/language/{language}', [MovieController::class, 'searchByLanguage'])->name('movies.search.language');
});
