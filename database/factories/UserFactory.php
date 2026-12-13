<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'user_name' => fake()->unique()->userName(),
            'user_password' => Hash::make('password'),
            'user_namalengkap' => fake()->name(),
            'user_aktif' => 1,
        ];
    }
}
