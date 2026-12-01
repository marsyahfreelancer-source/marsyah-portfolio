<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['Instagram', '#'],   // ganti '#' dengan link asli
            ['GitHub', '#'],
            ['LinkedIn', '#'],
            ['WhatsApp', '#'],
        ];

        foreach ($links as $i => [$name, $url]) {
            SocialLink::create([
                'name' => $name,
                'url' => $url,
                'icon' => strtolower($name),
                'sort_order' => $i,
            ]);
        }
    }
}
