<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            'دمشق', 'ريف دمشق', 'حلب', 'حمص', 'حماة',
            'اللاذقية', 'طرطوس', 'درعا', 'السويداء',
            'القنيطرة', 'دير الزور', 'الرقة', 'الحسكة', 'إدلب',
        ];

        foreach ($provinces as $p) {
            Province::create(['province_name' => $p]);
        }
    }
}