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
                'description' => 'In ons hotel kunt u gebruik maken van gratis WiFi, zowel in de openbare ruimtes als in alle hotelkamers.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'parking.png',
                'name' => 'Gratis Parkeren',
                'description' => 'Bij ons hotel kunt u gebruik maken van de gratis parkeergelegenheid (op basis van beschikbaarheid).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'restaurant.png',
                'name' => 'Restaurant',
                'description' => 'In het restaurant van ons hotel geniet u iedere dag van een uitgebreid ontbijtbuffet (€15,85 p.p.). Daarnaast bent u in het restaurant van harte welkom voor lunch, diner of de wisselende dagspecial.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'fan.png',
                'name' => 'Airconditioning',
                'description' => 'Alle kamers van ons hotel worden voorzien van een aangenaam klimaat d.m.v. airconditioning.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'reception-bell.png',
                'name' => '24-uurs receptie',
                'description' => 'U kunt op elk moment van de dag bij ons hotel binnen lopen. Wij zijn 24 uur per dag voor u beschikbaar.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'drink.png',
                'name' => 'Bar / Lounge',
                'description' => 'Dit hotel beschikt over een gezellige bar. De hotelbar is dagelijks geopend tot 23:25 uur.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'dumbbell.png',
                'name' => 'Fitnessruimte',
                'description' => 'Bent u in een sportieve bui of moet u stoom afblazen? Dit hotel beschikt over een fitnessruimte voor uw dagelijkse work-out.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'luggage.png',
                'name' => 'Bagageopslag',
                'description' => 'In ons hotel is er een ruimte aanwezig om uw bagage op te slaan. Voor meer informatie kunt u bij de receptie terecht.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'box.png',
                'name' => 'Lunchpakket Service',
                'description' => 'Geen tijd om ergens te lunchen of wilt u wat lekkers voor onderweg? Hotel De Zonnevallei biedt tegen betaling een heerlijk lunchpakket aan. Vraag er naar bij de receptie.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'vendingmachine.png',
                'name' => 'Vending Machine',
                'description' => 'In het hotel is er een drank- en snackautomaat aanwezig. Handig voor als u wat lekkers mee wilt nemen voor onderweg of de bar gesloten is. De drank en snacks zijn beschikbaar tegen betaling.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'laundry-machine.png',
                'name' => 'Wasserij',
                'description' => 'Van maandag t/m vrijdag kunt u tegen betaling gebruikmaken van onze wasservice. Levert u de was voor 08:00 uur in, dan krijgt u deze de volgende dag terug. Vraag er naar bij de receptie.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'money.png',
                'name' => 'Betalen',
                'description' => 'In Hotel De Zonnevallei kunt u zowel contant betalen, via pin of door middel van een creditcard (Mastercard, VISA, en American Express). Online kunt u een reservering betalen via iDeal (Wero), Mastercard, VISA, American Express, Maestro, PayPal, Mr. Cash en Giro Pay. U kunt er ook voor kiezen om pas te betalen bij aankomst in het hotel.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'charging-station.png',
                'name' => 'Laadpaal',
                'description' => 'Dit hotel beschikt over een aantal laadpalen voor elektrische auto\'s.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
