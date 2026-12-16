<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            ServiceSeeder::class,
            PricingPlanSeeder::class,
            PortfolioSeeder::class,
            AdvantageSeeder::class,
            WorkStepSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            PostSeeder::class,
            MessageSeeder::class,
        ]);
    }
}
