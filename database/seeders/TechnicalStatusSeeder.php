<?php

namespace Database\Seeders;

use App\Models\TechnicalStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TechnicalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['خدش','خدش عميق','انحناء في الهكيل','كسر في الواجهة الخلفية','لا يوجد دولاب احتياط','انحناء  بسيط',];
        foreach ($names as $name)
            TechnicalStatus::query()->create(['name' => $name]);

    }
}
