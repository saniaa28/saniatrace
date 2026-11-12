<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Seed global logistics hubs with accurate coordinates.
     */
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Port of Tanjung Priok, Jakarta',
                'code' => 'IDJKT',
                'type' => 'PORT',
                'country' => 'Indonesia',
                'latitude' => -6.1025000,
                'longitude' => 106.8806000,
            ],
            [
                'name' => 'Port of Singapore',
                'code' => 'SGSIN',
                'type' => 'PORT',
                'country' => 'Singapore',
                'latitude' => 1.2644000,
                'longitude' => 103.8220000,
            ],
            [
                'name' => 'Port of Rotterdam',
                'code' => 'NLRTM',
                'type' => 'PORT',
                'country' => 'Netherlands',
                'latitude' => 51.9244000,
                'longitude' => 4.4777000,
            ],
            [
                'name' => 'Port of Hamburg',
                'code' => 'DEHAM',
                'type' => 'PORT',
                'country' => 'Germany',
                'latitude' => 53.5461000,
                'longitude' => 9.9661000,
            ],
            [
                'name' => 'Port of Antwerp',
                'code' => 'BEANR',
                'type' => 'PORT',
                'country' => 'Belgium',
                'latitude' => 51.2602000,
                'longitude' => 4.4027000,
            ],
            [
                'name' => 'Soekarno-Hatta Cargo Terminal',
                'code' => 'CGK-CARGO',
                'type' => 'AIRPORT',
                'country' => 'Indonesia',
                'latitude' => -6.1256000,
                'longitude' => 106.6558000,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['code' => $location['code']],
                $location
            );
        }
    }
}
