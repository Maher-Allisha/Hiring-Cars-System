<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::query()->create([
            'username'=>'admin',
            'password'=>bcrypt('admin@admin.com'),
            'full_name'=>'admin',
            'id_number'=>'admin',
            'language'=>'admin',
            'group'=>'admin',
            'direct_manager'=>'admin',
            'mobile_number'=>'admin',
            'email'=>'admin@admin.com',
            'job_title'=>'admin',
            'maximum_discount_contracts'=>1,
            'branch_id'=>'1',
        ]);
    }
}
