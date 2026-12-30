<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Casio',
                'slug' => 'casio',
                'description' => 'Merek jam tangan asal Jepang yang terkenal dengan seri G-Shock, Edifice, dan jam digital ikonik yang tangguh.',
                'is_active' => true,
            ],
            [
                'name' => 'Seiko',
                'slug' => 'seiko',
                'description' => 'Produsen jam tangan presisi asal Jepang dengan lini mekanik, quartz, hingga Prospex dan Presage.',
                'is_active' => true,
            ],
            [
                'name' => 'Alexandre Christie',
                'slug' => 'alexandre-christie',
                'description' => 'Merek jam tangan populer di Indonesia dengan desain elegan, kasual, dan chronograph modern.',
                'is_active' => true,
            ],
            [
                'name' => 'Fossil',
                'slug' => 'fossil',
                'description' => 'Merek jam tangan dan aksesori asal Amerika Serikat bergaya klasik-modern dengan material kulit dan baja tahan karat.',
                'is_active' => true,
            ],
            [
                'name' => 'Citizen',
                'slug' => 'citizen',
                'description' => 'Pelopor teknologi Eco-Drive bertenaga cahaya asal Jepang dengan desain profesional dan tahan lama.',
                'is_active' => true,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => $brand['slug']],
                $brand
            );
        }
    }
}
