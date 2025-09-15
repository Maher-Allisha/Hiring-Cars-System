<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::query()->create(['name'=>'مورد اول']);
        Supplier::query()->create(['name'=>'مورد ثاني']);
        Supplier::query()->create(['name'=>'مورد ثالث']);
        Supplier::query()->create(['name'=>'مورد رابع']);
    }
}
