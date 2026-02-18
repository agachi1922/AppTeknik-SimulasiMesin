<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FactoryNfcCard;

class FactoryNfcCardSeeder extends Seeder
{
    public function run(): void
    {
        $cards = [
            ['uid' => '1A6A507B', 'role' => 'maint', 'label' => 'Maintenance Card 1'],
            ['uid' => '5A436F7B', 'role' => 'tech',  'label' => 'Teknisi Card 1'],
            ['uid' => 'BD48C905', 'role' => 'tech',  'label' => 'Teknisi Card 2'],
        ];

        foreach ($cards as $c) {
            FactoryNfcCard::updateOrCreate(
                ['uid' => strtoupper($c['uid'])],
                ['role' => $c['role'], 'label' => $c['label'], 'is_active' => true]
            );
        }
    }
}
