<?php

namespace Database\Seeders;

use App\Models\Plant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plants = [
            ['name' => 'Monstera',      'species' => 'Monstera deliciosa',      'stock' => 25],
            ['name' => 'Lidah Mertua',  'species' => 'Sansevieria trifasciata', 'stock' => 40],
            ['name' => 'Aglonema',      'species' => 'Aglaonema commutatum',    'stock' => 18],
            ['name' => 'Kaktus Mini',   'species' => 'Mammillaria elongata',    'stock' => 60],
            ['name' => 'Anggrek Bulan', 'species' => 'Phalaenopsis amabilis',   'stock' => 12],
            ['name' => 'Lavender',      'species' => 'Lavandula angustifolia',  'stock' => 30],
        ];

        foreach ($plants as $p) {
            Plant::create($p);
        }
    }
}
