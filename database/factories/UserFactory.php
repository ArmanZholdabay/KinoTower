<?php

namespace Database\Factories;

use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genders = Gender::pluck('id')->toArray();
        
        return [
            'fio' => fake()->lastName() . ' ' . fake()->firstName() . ' ' . fake()->middleName(),
            'birthday' => fake()->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
            'gender_id' => fake()->randomElement($genders),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
