<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RfidCard;

class RfidCardSeeder extends Seeder
{
    public function run(): void
    {
        $cards = [
            [
                'uid' => '1A6A507B',
                'owner_name' => 'Maintenance 1',
                'role' => 'maint',
                'is_active' => true,
            ],
            [
                'uid' => '5A436F7B',
                'owner_name' => 'Teknisi 1',
                'role' => 'tech',
                'is_active' => true,
            ],
            [
                'uid' => 'BD48C905',
                'owner_name' => 'Teknisi 2',
                'role' => 'tech',
                'is_active' => true,
            ],
        ];

        foreach ($cards as $card) {
            RfidCard::updateOrCreate(
                ['uid' => strtoupper($card['uid'])],
                $card
            );
        }
    }
}
