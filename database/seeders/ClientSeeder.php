<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'CamboTech', 'logo_url' => 'client/cambotech.png', 'sort_order' => 1],
            ['name' => 'Camintel', 'logo_url' => 'client/camintel.png', 'sort_order' => 2],
            ['name' => 'Emerald HUB', 'logo_url' => 'client/emeraldhub.jpg', 'sort_order' => 3],
            ['name' => 'Ezecom', 'logo_url' => 'client/ezecom.webp', 'sort_order' => 4],
            ['name' => 'Khmer24', 'logo_url' => 'client/khmer24.png', 'sort_order' => 5],
            ['name' => 'Loma', 'logo_url' => 'client/loma.jpg', 'sort_order' => 6],
            ['name' => 'Naki', 'logo_url' => 'client/naki.jpg', 'sort_order' => 7],
            ['name' => 'Sabay', 'logo_url' => 'client/saby.png', 'sort_order' => 8],
            ['name' => 'TechnoKhmer', 'logo_url' => 'client/technokhmer.jpg', 'sort_order' => 9],
        ];

        foreach ($clients as $item) {
            Client::updateOrCreate(
                ['name' => $item['name']],
                [
                    'logo_url' => $item['logo_url'],
                    'sort_order' => $item['sort_order'],
                    'is_published' => true,
                ]
            );
        }
    }
}
