<?php

namespace Database\Factories;

use App\Models\CarImage;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    protected static ?array $seedImages = null;

    protected static function loadSeedImages(): array
    {
        if (static::$seedImages !== null) {
            return static::$seedImages;
        }

        $path = base_path('python-services/image-service/_seed_filenames.txt');
        if (file_exists($path)) {
            $files = array_filter(array_map('trim', file($path)));
            static::$seedImages = $files ?: [];
        } else {
            static::$seedImages = [];
        }

        return static::$seedImages;
    }
    public function definition(): array
    {
        $catalogue = [
            'Volkswagen' => [
                'Golf'    => ['seats' => 5, 'doors' => 5, 'weight' => 1320],
                'Polo'    => ['seats' => 5, 'doors' => 5, 'weight' => 1180],
                'Passat'  => ['seats' => 5, 'doors' => 4, 'weight' => 1510],
                'Tiguan'  => ['seats' => 5, 'doors' => 5, 'weight' => 1640],
            ],
            'BMW' => [
                '3 Serie' => ['seats' => 5, 'doors' => 4, 'weight' => 1540],
                '5 Serie' => ['seats' => 5, 'doors' => 4, 'weight' => 1720],
                'X3'      => ['seats' => 5, 'doors' => 5, 'weight' => 1830],
                'X5'      => ['seats' => 7, 'doors' => 5, 'weight' => 2100],
            ],
            'Audi' => [
                'A3' => ['seats' => 5, 'doors' => 5, 'weight' => 1320],
                'A4' => ['seats' => 5, 'doors' => 4, 'weight' => 1505],
                'A6' => ['seats' => 5, 'doors' => 4, 'weight' => 1710],
                'Q5' => ['seats' => 5, 'doors' => 5, 'weight' => 1830],
            ],
            'Toyota' => [
                'Aygo'    => ['seats' => 5, 'doors' => 5, 'weight' => 840],
                'Yaris'   => ['seats' => 5, 'doors' => 5, 'weight' => 1010],
                'Corolla' => ['seats' => 5, 'doors' => 4, 'weight' => 1375],
                'RAV4'    => ['seats' => 5, 'doors' => 5, 'weight' => 1695],
            ],
            'Ford' => [
                'Fiesta' => ['seats' => 5, 'doors' => 5, 'weight' => 1083],
                'Focus'  => ['seats' => 5, 'doors' => 5, 'weight' => 1289],
                'Kuga'   => ['seats' => 5, 'doors' => 5, 'weight' => 1593],
                'Puma'   => ['seats' => 5, 'doors' => 5, 'weight' => 1340],
            ],
            'Opel' => [
                'Corsa'    => ['seats' => 5, 'doors' => 5, 'weight' => 1060],
                'Astra'    => ['seats' => 5, 'doors' => 5, 'weight' => 1320],
                'Insignia' => ['seats' => 5, 'doors' => 4, 'weight' => 1520],
                'Mokka'    => ['seats' => 5, 'doors' => 5, 'weight' => 1380],
            ],
        ];

        $make    = fake()->randomElement(array_keys($catalogue));
        $model   = fake()->randomElement(array_keys($catalogue[$make]));
        $specs   = $catalogue[$make][$model];

        $year    = fake()->numberBetween(2005, 2024);
        $age     = 2024 - $year;
        $mileage = fake()->numberBetween($age * 5000, $age * 25000);

        $basePrice = fake()->numberBetween(8000, 55000);
        $price     = max(500, $basePrice - ($age * 800) - ($mileage / 100));
        $price     = round($price / 100) * 100;

        $formats = ['??-###-?', '?-???-##', '##-??-##', '???-##-?'];
        $plate   = strtoupper(fake()->bothify(fake()->randomElement($formats)));

        return [
            'user_id'         => User::factory(),
            'license_plate'   => $plate,
            'make'            => $make,
            'model'           => $model,
            'price'           => $price,
            'mileage'         => $mileage,
            'seats'           => $specs['seats'],
            'doors'           => $specs['doors'],
            'production_year' => $year,
            'weight'          => $specs['weight'] + fake()->numberBetween(-50, 50),
            'color'           => fake()->randomElement(['Zwart', 'Wit', 'Grijs', 'Zilver', 'Blauw', 'Rood', 'Groen', 'Beige', 'Bruin']),
            'image'           => null,
            'sold_at'         => fake()->optional(0.2)->dateTimeBetween('-2 years', 'now'),
            'views'           => fake()->biasedNumberBetween(0, 300, 'sqrt'),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function ($car) {
            $tags = Tag::inRandomOrder()->limit(fake()->numberBetween(1, 4))->get();
            $car->tags()->attach($tags);

            if (fake()->boolean(30)) {
                $images = static::loadSeedImages();
                if (!empty($images)) {
                    $car->images()->create([
                        'file_path'      => $images[array_rand($images)],
                        'original_name'  => "{$car->make}_{$car->model}.jpg",
                        'sort_order'     => 0,
                    ]);
                }
            }
        });
    }
}
