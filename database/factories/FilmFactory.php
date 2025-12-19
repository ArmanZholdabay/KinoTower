<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Film::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $filmNames = [
            'Матрица',
            'Интерстеллар',
            'Начало',
            'Побег из Шоушенка',
            'Криминальное чтиво',
            'Форрест Гамп',
            'Зеленая миля',
            'Список Шиндлера',
            'Властелин колец: Братство кольца',
            'Властелин колец: Две крепости',
            'Властелин колец: Возвращение короля',
            'Темный рыцарь',
            'Бойцовский клуб',
            'Крестный отец',
            'Крестный отец 2',
            'Хороший, плохой, злой',
            '12 разгневанных мужчин',
            'Терминатор',
            'Чужие',
            'Терминатор 2: Судный день',
            'Титаник',
            'Аватар',
            'Пираты Карибского моря',
            'Гарри Поттер и философский камень',
            'Звездные войны',
            'Парк Юрского периода',
            'Челюсти',
            'Э.Т.',
            'Индиана Джонс',
        ];

        // Используем существующие страны или создаем новую
        $country = Country::inRandomOrder()->first() ?? Country::factory()->create();

        return [
            'name' => fake()->randomElement($filmNames) . ' ' . fake()->numberBetween(1, 3),
            'country_id' => $country->id,
            'duration' => fake()->numberBetween(60, 180),
            'year_of_issue' => fake()->numberBetween(1990, 2024),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => 'https://via.placeholder.com/300x450?text=' . urlencode(fake()->words(2, true)),
            'link_kinopoisk' => 'https://www.kinopoisk.ru/film/' . fake()->numberBetween(1000, 9999),
            'link_video' => 'https://example.com/video/' . fake()->uuid(),
        ];
    }
}

