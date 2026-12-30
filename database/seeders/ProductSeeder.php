<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = Brand::pluck('id', 'slug');
        $categories = Category::pluck('id', 'slug');

        $products = [
            [
                'brand_slug' => 'casio',
                'category_slug' => 'digital',
                'sku' => 'CAS-F91W-01',
                'name' => 'Casio Classic F-91W-1DG',
                'slug' => 'casio-classic-f-91w-1dg',
                'description' => 'Jam tangan digital legendaris dengan desain tipis, stopwatch, alarm harian, dan tahan air.',
                'purchase_price' => 195000,
                'selling_price' => 275000,
                'stock' => 24,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'casio',
                'category_slug' => 'digital',
                'sku' => 'CAS-GA2100-02',
                'name' => 'Casio G-Shock GA-2100-1A1DR',
                'slug' => 'casio-g-shock-ga-2100-1a1dr',
                'description' => 'G-Shock Carbon Core Guard bergaya oktagonal serba hitam dengan ketahanan benturan dan air 200m.',
                'purchase_price' => 1350000,
                'selling_price' => 1790000,
                'stock' => 12,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'seiko',
                'category_slug' => 'analog',
                'sku' => 'SEI-SNXS79-03',
                'name' => 'Seiko 5 Automatic SNXS79K1',
                'slug' => 'seiko-5-automatic-snxs79k1',
                'description' => 'Jam tangan otomatis Caliber 7S26 dengan dial abu-abu sunburst dan tampilan hari serta tanggal.',
                'purchase_price' => 1750000,
                'selling_price' => 2250000,
                'stock' => 8,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'seiko',
                'category_slug' => 'chronograph',
                'sku' => 'SEI-SSB397-04',
                'name' => 'Seiko Chronograph SSB397P1',
                'slug' => 'seiko-chronograph-ssb397p1',
                'description' => 'Jam tangan chronograph quartz presisi dengan casing stainless steel dan kaca Hardlex.',
                'purchase_price' => 2400000,
                'selling_price' => 3150000,
                'stock' => 4,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'alexandre-christie',
                'category_slug' => 'chronograph',
                'sku' => 'AC-6598MC-05',
                'name' => 'Alexandre Christie AC 6598 MC',
                'slug' => 'alexandre-christie-ac-6598-mc',
                'description' => 'Jam tangan pria chronograph dengan strap kulit asli dan desain sporty elegan.',
                'purchase_price' => 980000,
                'selling_price' => 1350000,
                'stock' => 15,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'alexandre-christie',
                'category_slug' => 'klasik',
                'sku' => 'AC-8673LD-06',
                'name' => 'Alexandre Christie Primo Steel AC 8673',
                'slug' => 'alexandre-christie-primo-steel-ac-8673',
                'description' => 'Jam tangan klasik ramping dengan rantai stainless steel untuk tampilan formal sehari-hari.',
                'purchase_price' => 750000,
                'selling_price' => 1050000,
                'stock' => 10,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'fossil',
                'category_slug' => 'chronograph',
                'sku' => 'FOS-FS5304-07',
                'name' => 'Fossil Minimalist Chronograph FS5304',
                'slug' => 'fossil-minimalist-chronograph-fs5304',
                'description' => 'Jam tangan Fossil dengan dial biru tua dan strap kulit cokelat yang berkarakter.',
                'purchase_price' => 1650000,
                'selling_price' => 2190000,
                'stock' => 3,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'fossil',
                'category_slug' => 'smartwatch',
                'sku' => 'FOS-FTW4061-08',
                'name' => 'Fossil Gen 6 Smartwatch FTW4061',
                'slug' => 'fossil-gen-6-smartwatch-ftw4061',
                'description' => 'Smartwatch Wear OS dengan layar AMOLED, sensor detak jantung, SpO2, dan pengisian daya cepat.',
                'purchase_price' => 3200000,
                'selling_price' => 4150000,
                'stock' => 6,
                'min_stock' => 3,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'citizen',
                'category_slug' => 'analog',
                'sku' => 'CIT-BM7108-09',
                'name' => 'Citizen Eco-Drive Corso BM7108-81A',
                'slug' => 'citizen-eco-drive-corso-bm7108-81a',
                'description' => 'Jam tangan bertenaga cahaya Eco-Drive dengan kaca safir tahan gores dan dial putih bersih.',
                'purchase_price' => 2600000,
                'selling_price' => 3450000,
                'stock' => 7,
                'min_stock' => 4,
                'is_active' => true,
            ],
            [
                'brand_slug' => 'citizen',
                'category_slug' => 'klasik',
                'sku' => 'CIT-NH8350-10',
                'name' => 'Citizen Mechanical Classic NH8350-83L',
                'slug' => 'citizen-mechanical-classic-nh8350-83l',
                'description' => 'Jam tangan mekanikal otomatis klasik dengan dial biru navy dan indeks Romawi.',
                'purchase_price' => 2100000,
                'selling_price' => 2790000,
                'stock' => 9,
                'min_stock' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($products as $item) {
            $brandId = $brands[$item['brand_slug']] ?? null;
            $categoryId = $categories[$item['category_slug']] ?? null;

            if (! $brandId || ! $categoryId) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'brand_id' => $brandId,
                    'category_id' => $categoryId,
                    'sku' => $item['sku'],
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => $item['description'],
                    'purchase_price' => $item['purchase_price'],
                    'selling_price' => $item['selling_price'],
                    'stock' => $item['stock'],
                    'min_stock' => $item['min_stock'],
                    'is_active' => $item['is_active'],
                ]
            );
        }
    }
}
