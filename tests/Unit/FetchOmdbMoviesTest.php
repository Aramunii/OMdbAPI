<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class FetchOmdbMoviesTest extends TestCase
{
    public function test_command_validates_api_key()
    {
        Config::set('services.omdb.api_key', 'your-omdb-api-key-here');
        
        $this->artisan('omdb:fetch', ['search' => 'Batman'])
            ->expectsOutput('API Key do OMDb não configurada. Configure OMDB_API_KEY no arquivo .env')
            ->assertExitCode(1);
    }

    public function test_command_handles_api_error_response()
    {
        Config::set('services.omdb.api_key', 'valid-api-key');
        Config::set('services.omdb.url', 'http://www.omdbapi.com/');

        Http::fake([
            'www.omdbapi.com/*' => Http::response([
                'Response' => 'False',
                'Error' => 'Movie not found!'
            ], 200)
        ]);

        $this->artisan('omdb:fetch', ['search' => 'InvalidMovie'])
            ->expectsOutput('Buscando filmes com o termo: InvalidMovie')
            ->expectsOutput('Nenhum filme encontrado para: InvalidMovie')
            ->assertExitCode(1);
    }

    public function test_command_handles_network_error()
    {
        Config::set('services.omdb.api_key', 'valid-api-key');
        Config::set('services.omdb.url', 'http://www.omdbapi.com/');

        Http::fake([
            'www.omdbapi.com/*' => Http::response([], 500)
        ]);

        $this->artisan('omdb:fetch', ['search' => 'Batman'])
            ->expectsOutput('Buscando filmes com o termo: Batman')
            ->expectsOutput('Erro ao conectar com a API OMDb')
            ->assertExitCode(1);
    }
}
