<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        $this->call(TechnicalStatusSeeder::class);
        $this->call(MetaSeeder::class);
        $this->call(SupplierSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(InvestorManagementSeeder::class);
        $this->call(RoleAndPermissionSeeder::class);
         \App\Models\CarModel::factory(5)->create();
         \App\Models\CarType::factory(5)->create();
         \App\Models\ManufacturerCompany::factory(5)->create();
         \App\Models\Transmission::factory(5)->create();
         \App\Models\InsuranceType::factory(5)->create();

         \App\Models\Identity::factory(5)->create();
         \App\Models\IdentityClass::factory(5)->create();
         \App\Models\IdentityType::factory(5)->create();
         \App\Models\DiscountList::factory(5)->create();
         \App\Models\Driver::factory(5)->create();
         \App\Models\User::factory(5)->create();
         \App\Models\Accessory::factory(5)->create();
//         \App\Models\Car::factory(5)->create();
         \App\Models\Branch::factory(5)->create();

         \App\Models\WorkshopBranch::factory(5)->create();
         \App\Models\WorkshopType::factory(5)->create();
         \App\Models\MaintenanceItem::factory(5)->create();
         \App\Models\MaintenancePurchase::factory(5)->create();
//        $this->call(UserSeeder::class);

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
