<?php

namespace Database\Seeders;

use App\Models\ShifKerja;
use Illuminate\Database\Seeder;

class ShifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $list = ['shif pagi', 'shif malam'];
        $jam_start = ['07:30', '12:30'];
        $jam_end = ['16:30', '21:30'];

        foreach ($list as $key => $shift) {
            ShifKerja::firstOrCreate(
                [
                    'shif_name' => $shift,
                ],
                [
                    'start_time' => $jam_start[$key],
                    'end_time' => $jam_end[$key],
                ]
            );
        }
    }
}
