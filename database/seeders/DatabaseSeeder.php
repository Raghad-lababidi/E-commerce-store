<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $this->call([
            UserSeeder::class,
            RoleSeeder::class,
            DepartmentSeeder::class,
            EmployeeStatusSeeder::class,
            CustomerTypeSeeder::class,
            CustomerStatusSeeder::class,
            ProvinceSeeder::class,
            PersonalInformationSeeder::class,
            CustomerSeeder::class,
            OfferSeeder::class,
        ]);
    }
}
