<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\DiscountList;
use App\Models\Identity;
use App\Models\IdentityClass;
use App\Models\IdentityType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->create([
                'identity_id'=>1,
                'identity_class_id'=>1,
                'identity_type_id'=>1,
                'discount_list_id'=>1,
                'phone_number'=>'phone_number',
                'home_phone'=>'home_phone',
                'work_phone'=>'work_phone',
                'email'=>'email',
                'identity_number'=>'identity_number',
                'identity_copy'=>'identity_copy',
                'identity_expired_date'=>fake()->date,
                'place_issue_id'=>'place_issue_id',
                'license_number'=>'license_number',
                'license_expired_date'=>fake()->date,
                'name'=>'name',
                'employer'=>'employer',
                'nationality'=>'nationality',
                'city_of_residence'=>'city_of_residence',
                'birth_date'=>fake()->date,
                'identity_photo'=>'identity_photo',
                'building_number'=>'building_number',
                'street_name'=>'street_name',
                'neighborhood'=>'neighborhood',
                'city'=>'city',
                'country'=>'country',
                'postal_code'=>'postal_code',
                'additional_address'=>'additional_address',
        ]);
    }
}
