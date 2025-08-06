<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    public function definition()
    {
        return [
            'omdb_id' => 'tt' . $this->faker->numberBetween(1000000, 9999999),
            'title' => $this->faker->sentence(3),
            'year' => $this->faker->year(),
            'rated' => $this->faker->randomElement(['PG', 'PG-13', 'R', 'G']),
            'released' => $this->faker->date(),
            'runtime' => $this->faker->numberBetween(90, 180) . ' min',
            'genre' => $this->faker->randomElement(['Action', 'Drama', 'Comedy', 'Thriller']),
            'director' => $this->faker->name(),
            'writer' => $this->faker->name(),
            'actors' => $this->faker->name() . ', ' . $this->faker->name(),
            'plot' => $this->faker->paragraph(),
            'language' => 'English',
            'country' => 'USA',
            'awards' => $this->faker->optional()->sentence(),
            'poster' => $this->faker->imageUrl(),
            'ratings' => [
                ['Source' => 'Internet Movie Database', 'Value' => $this->faker->randomFloat(1, 1, 10)],
                ['Source' => 'Rotten Tomatoes', 'Value' => $this->faker->numberBetween(0, 100) . '%']
            ],
            'metascore' => $this->faker->numberBetween(0, 100),
            'imdb_rating' => $this->faker->randomFloat(1, 1, 10),
            'imdb_votes' => $this->faker->numberBetween(1000, 1000000),
            'imdb_id' => 'tt' . $this->faker->numberBetween(1000000, 9999999),
            'type' => 'movie',
            'dvd' => $this->faker->optional()->date(),
            'box_office' => '$' . $this->faker->numberBetween(1000000, 1000000000),
            'production' => $this->faker->company(),
            'website' => $this->faker->optional()->url(),
            'response' => 'True'
        ];
    }
}
