<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Donasi untuk biaya sekolah, beasiswa, dan sarana pendidikan',
                'icon' => '📚'
            ],
            [
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Bantuan untuk biaya pengobatan dan kesehatan',
                'icon' => '🏥'
            ],
            [
                'name' => 'Bencana Alam',
                'slug' => 'bencana-alam',
                'description' => 'Bantuan untuk korban bencana alam',
                'icon' => '🌊'
            ],
            [
                'name' => 'Kemanusiaan',
                'slug' => 'kemanusiaan',
                'description' => 'Program bantuan kemanusiaan dan sosial',
                'icon' => '❤️'
            ],
            [
                'name' => 'Lingkungan',
                'slug' => 'lingkungan',
                'description' => 'Pelestarian lingkungan dan alam',
                'icon' => '🌱'
            ],
            [
                'name' => 'Ekonomi & Usaha',
                'slug' => 'ekonomi-usaha',
                'description' => 'Bantuan modal usaha dan pemberdayaan ekonomi',
                'icon' => '💼'
            ],
            [
                'name' => 'Anak Yatim',
                'slug' => 'anak-yatim',
                'description' => 'Bantuan untuk anak yatim piatu',
                'icon' => '👶'
            ],
            [
                'name' => 'Masjid & Dakwah',
                'slug' => 'masjid-dakwah',
                'description' => 'Pembangunan masjid dan kegiatan dakwah',
                'icon' => '🕌'
            ]
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}