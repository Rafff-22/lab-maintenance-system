<?php

namespace Database\Seeders;

use App\Models\Computer;
use App\Models\Lab;
use Illuminate\Database\Seeder;

class ComputerSeeder extends Seeder
{
    /**
     * Seed unit PC untuk setiap lab.
     */
    public function run(): void
    {
        $specifications = [
            'Intel Core i5-10400, RAM 8 GB, SSD 256 GB, Monitor 21.5 inci',
            'Intel Core i5-11400, RAM 16 GB, SSD 512 GB, Monitor 24 inci',
            'AMD Ryzen 5 5600G, RAM 16 GB, SSD 512 GB, Monitor 24 inci',
            'Intel Core i3-10100, RAM 8 GB, SSD 256 GB, Monitor 21.5 inci',
        ];

        $brokenCodes = ['PC-03', 'PC-05', 'PC-07', 'PC-08', 'PC-12', 'PC-17', 'PC-18', 'PC-21', 'PC-23', 'PC-26', 'PC-29', 'PC-30'];
        $permanentCodes = ['PC-08', 'PC-23'];

        $ranges = [
            'Lab Komputer 1' => [1, 10],
            'Lab Jaringan' => [11, 18],
            'Lab Multimedia' => [19, 24],
            'Lab Pemrograman' => [25, 30],
        ];

        $labIds = Lab::query()->pluck('id', 'name');

        foreach ($ranges as $labName => [$start, $end]) {
            for ($number = $start; $number <= $end; $number++) {
                $code = 'PC-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT);
                $isPermanent = in_array($code, $permanentCodes, true);

                Computer::updateOrCreate(
                    ['code' => $code],
                    [
                        'lab_id' => $labIds[$labName],
                        'specification' => $specifications[$number % count($specifications)],
                        'condition' => $isPermanent
                            ? Computer::CONDITION_RUSAK_PERMANEN
                            : Computer::CONDITION_NORMAL,
                        'status' => in_array($code, $brokenCodes, true)
                            ? Computer::STATUS_RUSAK
                            : Computer::STATUS_NORMAL,
                    ],
                );
            }
        }
    }
}
