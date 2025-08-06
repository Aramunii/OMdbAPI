<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Movie;

class FetchOmdbMovies extends Command
{
    protected $signature = 'omdb:fetch {search : Termo de pesquisa para buscar filmes} {--force : Força atualização de filmes existentes}';
    protected $description = 'Busca filmes da API OMDb e salva no banco de dados';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $search = $this->argument('search');
        $force = $this->option('force');
        $apiKey = config('services.omdb.api_key');
        $apiUrl = config('services.omdb.url');

        if (!$apiKey || $apiKey === 'your-omdb-api-key-here') {
            $this->error('API Key do OMDb não configurada. Configure OMDB_API_KEY no arquivo .env');
            return 1;
        }

        $this->info("Buscando filmes com o termo: {$search}");
        if ($force) {
            $this->warn(" Modo FORÇA ativado - filmes existentes serão atualizados");
        }

        try {
            $response = Http::get($apiUrl, [
                'apikey' => $apiKey,
                's' => $search,
                'type' => 'movie'
            ]);

            if (!$response->successful()) {
                $this->error('Erro ao conectar com a API OMDb');
                return 1;
            }

            $data = $response->json();

            if ($data['Response'] === 'False') {
                $this->error('Nenhum filme encontrado para: ' . $search);
                return 1;
            }

            $movies = $data['Search'] ?? [];
            $count = 0;
            $skipped = 0;
            $updated = 0;

            foreach ($movies as $movieData) {
                $this->info("Processando: {$movieData['Title']} ({$movieData['Year']})");

                // Verificar se o filme já existe no banco
                $existingMovie = Movie::where('omdb_id', $movieData['imdbID'])->first();
                
                if ($existingMovie && !$force) {
                    $this->warn("Filme já existe no banco: {$existingMovie->title} ({$existingMovie->year})");
                    $this->line("   ID: {$existingMovie->id} | OMDb ID: {$existingMovie->omdb_id}");
                    $skipped++;
                    continue;
                }

                $detailedResponse = Http::get($apiUrl, [
                    'apikey' => $apiKey,
                    'i' => $movieData['imdbID'],
                    'plot' => 'full'
                ]);

                if ($detailedResponse->successful()) {
                    $detailedData = $detailedResponse->json();

                    if ($detailedData['Response'] === 'True') {
                        if ($existingMovie && $force) {
                            // Atualizar filme existente
                            $existingMovie->update([
                                'title' => $detailedData['Title'],
                                'year' => $detailedData['Year'],
                                'rated' => $detailedData['Rated'],
                                'released' => $detailedData['Released'],
                                'runtime' => $detailedData['Runtime'],
                                'genre' => $detailedData['Genre'],
                                'director' => $detailedData['Director'],
                                'writer' => $detailedData['Writer'],
                                'actors' => $detailedData['Actors'],
                                'plot' => $detailedData['Plot'],
                                'language' => $detailedData['Language'],
                                'country' => $detailedData['Country'],
                                'awards' => $detailedData['Awards'],
                                'poster' => $detailedData['Poster'],
                                'ratings' => $detailedData['Ratings'],
                                'metascore' => $detailedData['Metascore'],
                                'imdb_rating' => $detailedData['imdbRating'],
                                'imdb_votes' => $detailedData['imdbVotes'],
                                'imdb_id' => $detailedData['imdbID'],
                                'type' => $detailedData['Type'],
                                'dvd' => $detailedData['DVD'],
                                'box_office' => $detailedData['BoxOffice'],
                                'production' => $detailedData['Production'],
                                'website' => $detailedData['Website'],
                                'response' => $detailedData['Response']
                            ]);
                            
                            $updated++;
                            $this->info("Atualizado: {$existingMovie->title}");
                        } else {
                            // Criar novo filme
                            $movie = Movie::create([
                                'omdb_id' => $detailedData['imdbID'],
                                'title' => $detailedData['Title'],
                                'year' => $detailedData['Year'],
                                'rated' => $detailedData['Rated'],
                                'released' => $detailedData['Released'],
                                'runtime' => $detailedData['Runtime'],
                                'genre' => $detailedData['Genre'],
                                'director' => $detailedData['Director'],
                                'writer' => $detailedData['Writer'],
                                'actors' => $detailedData['Actors'],
                                'plot' => $detailedData['Plot'],
                                'language' => $detailedData['Language'],
                                'country' => $detailedData['Country'],
                                'awards' => $detailedData['Awards'],
                                'poster' => $detailedData['Poster'],
                                'ratings' => $detailedData['Ratings'],
                                'metascore' => $detailedData['Metascore'],
                                'imdb_rating' => $detailedData['imdbRating'],
                                'imdb_votes' => $detailedData['imdbVotes'],
                                'imdb_id' => $detailedData['imdbID'],
                                'type' => $detailedData['Type'],
                                'dvd' => $detailedData['DVD'],
                                'box_office' => $detailedData['BoxOffice'],
                                'production' => $detailedData['Production'],
                                'website' => $detailedData['Website'],
                                'response' => $detailedData['Response']
                            ]);

                            $count++;
                            $this->info("Salvo: {$movie->title}");
                        }
                    }
                }

                sleep(1);
            }

            $this->newLine();
            $this->info(" Resumo do Processo:");
            $this->line("   • Filmes processados: " . count($movies));
            $this->line("   • Novos filmes salvos: {$count}");
            $this->line("   • Filmes atualizados: {$updated}");
            $this->line("   • Filmes já existentes: {$skipped}");
            $this->line("   • Total no banco: " . Movie::count());
            
            if ($skipped > 0 && !$force) {
                $this->warn("💡 Dica: Use 'php artisan omdb:fetch {$search} --force' para forçar atualização de filmes existentes");
            }
            
            return 0;

        } catch (\Exception $e) {
            $this->error('Erro: ' . $e->getMessage());
            return 1;
        }
    }
}
