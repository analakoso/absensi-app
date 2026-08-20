<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Office;


class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Office::create([
            'name' => 'bps jl. Moh. Yamin',
            'latitude' => '-0.9119631',
            'longitude' => '119.8911092',
            'radius_meters' => 50,
        ]);
    }
}
