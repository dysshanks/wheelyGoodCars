<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    public function definition(): array
    {
        $tags = [
            ['name' => 'Airco',             'color' => '#3b82f6'],
            ['name' => 'Automaat',          'color' => '#8b5cf6'],
            ['name' => 'Navigatie',         'color' => '#06b6d4'],
            ['name' => 'Trekhaak',          'color' => '#f59e0b'],
            ['name' => 'Leder',             'color' => '#ef4444'],
            ['name' => 'Panoramadak',       'color' => '#10b981'],
            ['name' => 'Cruise control',    'color' => '#f97316'],
            ['name' => 'Parkeersensor',     'color' => '#ec4899'],
            ['name' => 'Achteruitrijcamera','color' => '#6366f1'],
            ['name' => 'Stoelverwarming',   'color' => '#14b8a6'],
            ['name' => 'Bluetooth',         'color' => '#a855f7'],
            ['name' => 'Keyless entry',     'color' => '#f43f5e'],
            ['name' => 'LED koplampen',     'color' => '#eab308'],
            ['name' => 'Sportvelgen',       'color' => '#64748b'],
            ['name' => 'Dodehoekdetectie',  'color' => '#0ea5e9'],
            ['name' => 'Apple CarPlay',     'color' => '#84cc16'],
            ['name' => 'Android Auto',      'color' => '#22c55e'],
            ['name' => 'Elektrische ramen', 'color' => '#fb923c'],
            ['name' => 'Rijstrookassistent','color' => '#c084fc'],
            ['name' => 'Elektrische stoel', 'color' => '#2dd4bf'],
        ];

        $tag = fake()->unique()->randomElement($tags);

        return [
            'name'  => $tag['name'],
            'color' => $tag['color'],
        ];
    }
}
