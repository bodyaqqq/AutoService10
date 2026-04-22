<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\MasterSeeder;
use Database\Seeders\AppointmentSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            MasterSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}