<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CustomerType;

class CustomerTypeSeeder extends Seeder
{
    public function run(): void
    {
        CustomerType::create(['type' => 'VIP']);
        CustomerType::create(['type' => 'عادي']);
    }
}
