<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Horologi Nusantara',
                'contact_person' => 'Budi Santoso',
                'phone' => '021-5550123',
                'email' => 'sales@horologinusantara.co.id',
                'address' => 'Jl. Jend. Sudirman Kav. 45, Jakarta Selatan',
            ],
            [
                'name' => 'CV Waktu Abadi Indonesia',
                'contact_person' => 'Siti Rahayu',
                'phone' => '022-4208891',
                'email' => 'order@waktuabadi.id',
                'address' => 'Jl. Asia Afrika No. 112, Bandung',
            ],
            [
                'name' => 'PT Citra Arloji Mandiri',
                'contact_person' => 'Hendra Wijaya',
                'phone' => '031-5347720',
                'email' => 'hendra@citraarloji.co.id',
                'address' => 'Jl. Basuki Rahmat No. 88, Surabaya',
            ],
            [
                'name' => 'UD Surya Horologi',
                'contact_person' => 'Andi Pratama',
                'phone' => '0812-3456-7890',
                'email' => 'info@suryahorologi.com',
                'address' => 'Jl. Malioboro No. 54, Yogyakarta',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['name' => $supplier['name']],
                $supplier
            );
        }
    }
}
