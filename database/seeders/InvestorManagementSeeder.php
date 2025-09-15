<?php

namespace Database\Seeders;

use App\Models\InvestorManagement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvestorManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InvestorManagement::query()->create(['name'=>'Maher']);
        InvestorManagement::query()->create(['name'=>'Reem']);
        InvestorManagement::query()->create(['name'=>'Waddah']);
        InvestorManagement::query()->create(['name'=>'Baba']);
        InvestorManagement::query()->create(['name'=>'Mama']);
        InvestorManagement::query()->create(['name'=>'Sarah']);
    }
}
