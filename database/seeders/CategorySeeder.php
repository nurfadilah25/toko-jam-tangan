<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Analog',
                'slug' => 'analog',
                'description' => 'Jam tangan dengan jarum penunjuk jam, menit, dan detik klasik.',
            ],
            [
                'name' => 'Digital',
                'slug' => 'digital',
                'description' => 'Jam tangan dengan tampilan layar angka elektronik yang praktis dan modern.',
            ],
            [
                'name' => 'Chronograph',
                'slug' => 'chronograph',
                'description' => 'Jam tangan multifungsi yang dilengkapi fitur stopwatch dan sub-dial presisi.',
            ],
            [
                'name' => 'Smartwatch',
                'slug' => 'smartwatch',
                'description' => 'Jam tangan pintar dengan konektivitas ponsel, pelacak kebugaran, dan notifikasi.',
            ],
            [
                'name' => 'Klasik',
                'slug' => 'klasik',
                'description' => 'Jam tangan bergaya minimalis dan elegan yang cocok untuk acara formal maupun harian.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
