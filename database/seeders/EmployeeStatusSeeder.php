<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\EmployeeStatus;

class EmployeeStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['موظف حالي','مستقيل','إجازة بلا راتب','موقوف','متقاعد'];
        foreach ($statuses as $s) EmployeeStatus::create(['status' => $s]);
    }
}
