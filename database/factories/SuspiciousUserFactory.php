<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuspiciousUserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'remember_token'    => Str::random(10),
            'phone_number'      => null,
            'is_admin'          => false,
        ];
    }

    public function cheapCars(): static
    {
        return $this->afterCreating(function (User $user) {
            Car::factory(fake()->numberBetween(2, 5))->create([
                'user_id' => $user->id,
                'price'   => fake()->numberBetween(100, 999),
            ]);
        });
    }

    public function odometerFraud(): static
    {
        return $this->afterCreating(function (User $user) {
            Car::factory(fake()->numberBetween(2, 4))->create([
                'user_id'         => $user->id,
                'production_year' => fake()->numberBetween(2000, 2010),
                'mileage'         => fake()->numberBetween(1000, 30000),
            ]);
        });
    }

    public function moneyLaundering(): static
    {
        return $this->afterCreating(function (User $user) {
            $date = now()->subDays(fake()->numberBetween(10, 100));
            Car::factory(fake()->numberBetween(3, 5))->create([
                'user_id'    => $user->id,
                'price'      => fake()->numberBetween(10001, 50000),
                'created_at' => $date,
                'sold_at'    => $date,
            ]);
        });
    }

    public function inactive(): static
    {
        return $this->afterCreating(function (User $user) {
            Car::factory(fake()->numberBetween(1, 3))->create([
                'user_id'    => $user->id,
                'created_at' => now()->subMonths(fake()->numberBetween(13, 24)),
                'updated_at' => now()->subMonths(fake()->numberBetween(13, 24)),
            ]);
        });
    }

    public function allFlags(): static
    {
        return $this->afterCreating(function (User $user) {
            Car::factory(4)->create([
                'user_id'         => $user->id,
                'price'           => fake()->numberBetween(100, 900),
                'production_year' => fake()->numberBetween(2000, 2008),
                'mileage'         => fake()->numberBetween(5000, 20000),
                'created_at'      => now()->subMonths(15),
                'updated_at'      => now()->subMonths(15),
            ]);
        });
    }
}
