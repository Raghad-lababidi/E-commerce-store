<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['مدير','موظف','مسوّق','محاسب','مستشار تصميم','مدير مبيعات'];
        foreach ($roles as $r) Role::create(['type' => $r]);
    }
}
