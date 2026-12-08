<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Тестовые данные: пользователи, фильмы, жанры фильмов, отзывы и оценки.
 * Запуск: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $genderIds = Gender::pluck('id')->all();
        $countryIds = Country::pluck('id')->all();
        $categoryIds = Category::whereNotNull('parent_id')->pluck('id')->all();

        if (!$genderIds || !$countryIds || !$categoryIds) {
            $this->command->error('Сначала выполните: php artisan db:seed (страны, жанры, пол)');
            return;
        }

        $users = collect();
        for ($i = 1; $i <= 12; $i++) {
            $users->push(User::create([
                'fio' => fake()->name(),
                'birthday' => fake()->dateTimeBetween('-50 years', '-14 years')->format('Y-m-d'),
                'gender_id' => fake()->randomElement($genderIds),
                'email' => 'user' . $i . '@kinotower.local',
                'password' => 'password',
            ]));
        }

        $users->random(2)->each->delete();

        $ages = [0, 6, 12, 16, 18];

        for ($i = 1; $i <= 25; $i++) {
            $film = Film::create([
                'name' => 'Фильм ' . $i . ' ' . fake()->words(2, true),
                'country_id' => fake()->randomElement($countryIds),
                'duration' => fake()->numberBetween(70, 190),
                'year_of_issue' => fake()->numberBetween(1990, 2025),
                'age' => fake()->randomElement($ages),
                'link_img' => 'https://example.com/posters/' . $i . '.jpg',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/' . (1000 + $i) . '/',
                'link_video' => 'https://example.com/video/' . $i . '.mp4',
            ]);

            $film->categories()->sync(
                fake()->randomElements($categoryIds, fake()->numberBetween(1, 3))
            );

            foreach ($users->random(fake()->numberBetween(2, 5)) as $user) {
                Review::create([
                    'film_id' => $film->id,
                    'user_id' => $user->id,
                    'message' => fake()->sentence(10),
                    'is_approved' => fake()->boolean(50) ? 1 : 0,
                ]);

                Rating::create([
                    'film_id' => $film->id,
                    'user_id' => $user->id,
                    'ball' => fake()->numberBetween(1, 10),
                ]);
            }
        }
    }
}
