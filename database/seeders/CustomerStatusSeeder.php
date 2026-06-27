<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CustomerStatus;

class CustomerStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['فعّال','غير فعّال','قيد المراجعة','محظور'];
        foreach ($statuses as $s) CustomerStatus::create(['status' => $s]);
    }
}
