<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;

class MovieTest extends TestCase
{
    use RefreshDatabase;

    public function test_omdb_fetch_command_works()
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
    }

    public function test_can_list_movies()
    {
        Movie::factory()->create([
            'title' => 'Test Movie',
            'year' => '2023',
            'director' => 'Test Director'
        ]);

        $response = $this->getJson('/api/movies');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'pagination'
                ]);
    }

    public function test_can_filter_movies_by_title()
    {
        Movie::factory()->create(['title' => 'Batman Begins']);
        Movie::factory()->create(['title' => 'Superman']);

        $response = $this->getJson('/api/movies?title=Batman');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_can_filter_movies_by_year()
    {
        Movie::factory()->create(['year' => '2020']);
        Movie::factory()->create(['year' => '2021']);

        $response = $this->getJson('/api/movies?year=2020');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_can_filter_movies_by_director()
    {
        Movie::factory()->create(['director' => 'Christopher Nolan']);
        Movie::factory()->create(['director' => 'Steven Spielberg']);

        $response = $this->getJson('/api/movies?director=Nolan');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_can_show_single_movie()
    {
        $movie = Movie::factory()->create();

        $response = $this->getJson("/api/movies/{$movie->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $movie->id,
                        'title' => $movie->title
                    ]
                ]);
    }

    public function test_returns_404_for_nonexistent_movie()
    {
        $response = $this->getJson('/api/movies/999');

        $response->assertStatus(404);
    }

    public function test_cannot_create_movie_via_api()
    {
        $response = $this->postJson('/api/movies', [
            'title' => 'Test Movie'
        ]);

        $response->assertStatus(405);
    }

    public function test_cannot_update_movie_via_api()
    {
        $movie = Movie::factory()->create();

        $response = $this->putJson("/api/movies/{$movie->id}", [
            'title' => 'Updated Title'
        ]);

        $response->assertStatus(405);
    }

    public function test_cannot_delete_movie_via_api()
    {
        $movie = Movie::factory()->create();

        $response = $this->deleteJson("/api/movies/{$movie->id}");

        $response->assertStatus(405);
    }

    public function test_pagination_works_correctly()
    {
        Movie::factory()->count(25)->create();

        $response = $this->getJson('/api/movies');

        $response->assertStatus(200)
                ->assertJsonCount(20, 'data')
                ->assertJson([
                    'pagination' => [
                        'current_page' => 1,
                        'per_page' => 20,
                        'total' => 25
                    ]
                ]);
    }

    public function test_can_access_second_page()
    {
        Movie::factory()->count(25)->create();

        $response = $this->getJson('/api/movies?page=2');

        $response->assertStatus(200)
                ->assertJsonCount(5, 'data')
                ->assertJson([
                    'pagination' => [
                        'current_page' => 2,
                        'per_page' => 20,
                        'total' => 25
                    ]
                ]);
    }

    public function test_combines_multiple_filters()
    {
        Movie::factory()->create([
            'title' => 'Batman Begins',
            'year' => '2005',
            'director' => 'Christopher Nolan'
        ]);
        Movie::factory()->create([
            'title' => 'Batman Returns',
            'year' => '1992',
            'director' => 'Tim Burton'
        ]);
        Movie::factory()->create([
            'title' => 'Superman',
            'year' => '2005',
            'director' => 'Christopher Nolan'
        ]);

        $response = $this->getJson('/api/movies?title=Batman&year=2005&director=Nolan');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    public function test_api_returns_correct_json_structure()
    {
        Movie::factory()->create([
            'title' => 'Test Movie',
            'year' => '2023',
            'director' => 'Test Director',
            'genre' => 'Action, Drama',
            'plot' => 'Test plot',
            'imdb_rating' => '8.5',
            'poster' => 'https://example.com/poster.jpg'
        ]);

        $response = $this->getJson('/api/movies');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'omdb_id',
                            'title',
                            'year',
                            'director',
                            'genre',
                            'plot',
                            'imdb_rating',
                            'poster',
                            'created_at',
                            'updated_at'
                        ]
                    ],
                    'pagination' => [
                        'current_page',
                        'last_page',
                        'per_page',
                        'total'
                    ]
                ]);
    }

    public function test_single_movie_returns_complete_data()
    {
        $movie = Movie::factory()->create([
            'title' => 'Test Movie',
            'year' => '2023',
            'director' => 'Test Director',
            'genre' => 'Action, Drama',
            'plot' => 'Test plot',
            'imdb_rating' => '8.5',
            'poster' => 'https://example.com/poster.jpg',
            'ratings' => [
                ['Source' => 'IMDb', 'Value' => '8.5/10']
            ]
        ]);

        $response = $this->getJson("/api/movies/{$movie->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $movie->id,
                        'title' => 'Test Movie',
                        'year' => '2023',
                        'director' => 'Test Director',
                        'genre' => 'Action, Drama',
                        'plot' => 'Test plot',
                        'imdb_rating' => '8.5',
                        'poster' => 'https://example.com/poster.jpg',
                        'ratings' => [
                            ['Source' => 'IMDb', 'Value' => '8.5/10']
                        ]
                    ]
                ]);
    }
}
