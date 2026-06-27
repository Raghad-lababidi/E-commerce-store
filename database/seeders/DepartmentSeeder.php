<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $depts = ['المبيعات','التصميم','التسويق','المالية','الموارد البشرية','المستودع'];
        foreach ($depts as $d) Department::create(['department_name' => $d]);
    }
}
