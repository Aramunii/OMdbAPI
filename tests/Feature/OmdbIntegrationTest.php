<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class OmdbIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_workflow_from_api_to_database_to_endpoints()
    {
        Http::fake([
            'www.omdbapi.com/*' => Http::sequence()
                ->push([
                    'Response' => 'True',
                    'Search' => [
                        [
                            'Title' => 'Batman Begins',
                            'Year' => '2005',
                            'imdbID' => 'tt0372784',
                            'Type' => 'movie',
                            'Poster' => 'https://example.com/poster.jpg'
                        ]
                    ]
                ])
                ->push([
                    'Response' => 'True',
                    'Title' => 'Batman Begins',
                    'Year' => '2005',
                    'Rated' => 'PG-13',
                    'Released' => '15 Jun 2005',
                    'Runtime' => '140 min',
                    'Genre' => 'Action, Crime, Drama',
                    'Director' => 'Christopher Nolan',
                    'Writer' => 'Bob Kane, David S. Goyer',
                    'Actors' => 'Christian Bale, Michael Caine, Ken Watanabe',
                    'Plot' => 'When his parents are killed...',
                    'Language' => 'English, Urdu, Mandarin',
                    'Country' => 'United States, United Kingdom',
                    'Awards' => 'Nominated for 1 Oscar',
                    'Poster' => 'https://example.com/poster.jpg',
                    'Ratings' => [
                        ['Source' => 'Internet Movie Database', 'Value' => '8.2/10']
                    ],
                    'Metascore' => '70',
                    'imdbRating' => '8.2',
                    'imdbVotes' => '1,447,000',
                    'imdbID' => 'tt0372784',
                    'Type' => 'movie',
                    'DVD' => '09 Oct 2005',
                    'BoxOffice' => '$206,852,432',
                    'Production' => 'Warner Bros. Pictures',
                    'Website' => 'N/A',
                    'Response' => 'True'
                ])
        ]);

        $this->artisan('omdb:fetch', ['search' => 'Batman'])
            ->expectsOutput('Buscando filmes com o termo: Batman')
            ->expectsOutput('Processando: Batman Begins (2005)')
            ->expectsOutput('✓ Salvo: Batman Begins')
            ->expectsOutput('Processo concluído! 1 filmes foram salvos/atualizados.')
            ->assertExitCode(0);

        $this->assertDatabaseHas('movies', [
            'title' => 'Batman Begins',
            'year' => '2005',
            'director' => 'Christopher Nolan'
        ]);

        $response = $this->getJson('/api/movies');
        $response->assertStatus(200)
                ->assertJsonCount(1, 'data')
                ->assertJson([
                    'pagination' => [
                        'total' => 1
                    ]
                ]);

        $movie = Movie::where('title', 'Batman Begins')->first();
        $response = $this->getJson("/api/movies/{$movie->id}");
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'title' => 'Batman Begins',
                        'year' => '2005',
                        'director' => 'Christopher Nolan'
                    ]
                ]);
    }

    public function test_api_endpoints_with_real_data()
    {
        Movie::factory()->create([
            'title' => 'Batman Begins',
            'year' => '2005',
            'director' => 'Christopher Nolan',
            'genre' => 'Action, Crime, Drama',
            'imdb_rating' => '8.2'
        ]);

        Movie::factory()->create([
            'title' => 'The Dark Knight',
            'year' => '2008',
            'director' => 'Christopher Nolan',
            'genre' => 'Action, Crime, Drama',
            'imdb_rating' => '9.0'
        ]);

        $response = $this->getJson('/api/movies');
        $response->assertStatus(200)
                ->assertJsonCount(2, 'data');

        $response = $this->getJson('/api/movies?title=Batman');
        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');

        $response = $this->getJson('/api/movies?director=Nolan');
        $response->assertStatus(200)
                ->assertJsonCount(2, 'data');

        $response = $this->getJson('/api/movies?year=2008');
        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_error_handling()
    {
        $response = $this->getJson('/api/movies/999');
        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Filme não encontrado'
                ]);

        $response = $this->postJson('/api/movies', ['title' => 'Test']);
        $response->assertStatus(405);
    }
}
