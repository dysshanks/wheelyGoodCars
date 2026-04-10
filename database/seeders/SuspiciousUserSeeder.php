<?php

namespace Database\Seeders;

use Database\Factories\SuspiciousUserFactory;
use Illuminate\Database\Seeder;

class SuspiciousUserSeeder extends Seeder
{
    public function run(): void
    {
        SuspiciousUserFactory::new()->cheapCars()->create();
        SuspiciousUserFactory::new()->odometerFraud()->create();
        SuspiciousUserFactory::new()->moneyLaundering()->create();
        SuspiciousUserFactory::new()->inactive()->create();
        SuspiciousUserFactory::new()->allFlags()->create();
    }
}
