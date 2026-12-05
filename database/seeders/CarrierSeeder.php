<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    /**
     * Seed global freight carriers.
     */
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'Maersk Line',
                'code' => 'MAEU',
                'contact_email' => 'operations@maersk.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'MSC Mediterranean Shipping',
                'code' => 'MSCU',
                'contact_email' => 'dispatch@msc.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'CMA CGM',
                'code' => 'CMDU',
                'contact_email' => 'tracking@cmacgm.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Evergreen Marine',
                'code' => 'EGLV',
                'contact_email' => 'operations@evergreen.cargotrace.test',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(
                ['code' => $carrier['code']],
                $carrier
            );
        }
    }
}
