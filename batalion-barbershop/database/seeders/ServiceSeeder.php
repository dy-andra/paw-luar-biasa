<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'service_name' => 'Basic Cut',
                'description' => 'Layanan potong rambut basic.',
                'price' => 45000,
            ],
            [
                'service_name' => 'Reguler Cut',
                'description' => 'Layanan potong rambut reguler.',
                'price' => 55000,
            ],
            [
                'service_name' => 'Premium Cut',
                'description' => 'Layanan potong rambut premium.',
                'price' => 65000,
            ],
            [
                'service_name' => 'Hair Spa',
                'description' => 'Perawatan rambut dengan hair spa.',
                'price' => 50000,
            ],
            [
                'service_name' => 'Black Mask',
                'description' => 'Perawatan wajah menggunakan black mask.',
                'price' => 35000,
            ],
            [
                'service_name' => 'Perming',
                'description' => 'Layanan pengeritingan rambut.',
                'price' => 200000,
            ],
            [
                'service_name' => 'Down Perming',
                'description' => 'Layanan down perming rambut.',
                'price' => 100000,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['service_name' => $service['service_name']],
                [
                    ...$service,
                    'is_active' => true,
                ]
            );
        }
    }
}
