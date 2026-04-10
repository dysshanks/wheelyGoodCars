<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Tag::factory(20)->create();

        $mainUser = User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
            'is_admin' => true,
        ]);

        Car::factory(10)->create(['user_id' => $mainUser->id]);

        User::factory(150)
            ->has(Car::factory()->count(fake()->numberBetween(2, 6)))
            ->create();

        $this->call(SuspiciousUserSeeder::class);
    }
}
