<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('facilities')->insert([
            [
                'icon' => 'internet.png',
                'name' => 'Gratis WiFi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'parking.png',
                'name' => 'Gratis Parkeren',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'restaurant.png',
                'name' => 'Restaurant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'fan.png',
                'name' => 'Airconditioning',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'reception-bell.png',
                'name' => '24-uurs receptie',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'drink.png',
                'name' => 'Bar / Lounge',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'dumbbell.png',
                'name' => 'Fitnessruimte',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'luggage.png',
                'name' => 'Bagageopslag',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'box.png',
                'name' => 'Lunchpakket Service',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'vendingmachine.png',
                'name' => 'Vending Machine',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'laundry-machine.png',
                'name' => 'Wasserij',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'money.png',
                'name' => 'Betalen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'charging-station.png',
                'name' => 'Laadpaal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
