<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = Country::all();
        $categories = Category::whereNull('parent_id')->get();
        
        if ($countries->isEmpty()) {
            $this->command->warn('Нет стран в базе данных. Сначала запустите CountrySeeder.');
            return;
        }
        
        if ($categories->isEmpty()) {
            $this->command->warn('Нет категорий в базе данных. Сначала запустите CategorySeeder.');
            return;
        }

        $this->command->info('Создание фильмов...');

        // Создаем 30-50 фильмов
        $filmsCount = rand(30, 50);
        $this->command->info("Создание {$filmsCount} фильмов...");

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
            'Звездные войны: Новая надежда',
            'Парк Юрского периода',
            'Челюсти',
            'Э.Т. Инопланетянин',
            'Индиана Джонс: В поисках утраченного ковчега',
            'Красота по-американски',
            'Гладиатор',
            'Американская история X',
            'Мементо',
            'Отступники',
            'Город Бога',
            'Семь',
            'Обыкновенные люди',
            'Молчание ягнят',
            'Апокалипсис сегодня',
            'Касабланка',
            'Великий диктатор',
            'Гражданин Кейн',
            'Свет рампы',
            'Поющие под дождем',
            'Заводной апельсин',
            'Сияние',
        ];

        $films = [];
        
        for ($i = 0; $i < $filmsCount; $i++) {
            $film = Film::create([
                'name' => fake()->randomElement($filmNames) . ($i > 0 ? ' ' . ($i + 1) : ''),
                'country_id' => $countries->random()->id,
                'duration' => fake()->numberBetween(60, 180),
                'year_of_issue' => fake()->numberBetween(1990, 2024),
                'age' => fake()->randomElement([0, 6, 12, 16, 18]),
                'link_img' => 'https://via.placeholder.com/300x450?text=' . urlencode('Film ' . ($i + 1)),
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/' . fake()->numberBetween(1000, 9999),
                'link_video' => 'https://example.com/video/' . fake()->uuid(),
            ]);

            // Привязываем 1-3 случайные категории к фильму
            $filmCategories = $categories->random(rand(1, 3));
            $film->categories()->attach($filmCategories->pluck('id')->toArray());
            
            $films[] = $film;
        }

        $this->command->info("Создано " . count($films) . " фильмов.");
        $this->command->info('Готово!');
    }
}

