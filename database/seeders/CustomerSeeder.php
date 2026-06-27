<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['firstName'=>'أحمد',  'lastName'=>'الزهراني', 'father'=>'محمد', 'national_number'=>1011111111, 'phone'=>'0501112233', 'email'=>'ahmed@mail.com',  'address'=>'دمشق', 'gender'=>'ذكر',  'birthday'=>'1985-03-12', 'customer_type_id'=>1, 'customer_status_id'=>1,'province_id'=>1,'user_id'=>3],
            ['firstName'=>'منى',   'lastName'=>'الغامدي',  'father'=>'سالم', 'national_number'=>1022222222, 'phone'=>'0502223344', 'email'=>'mona@mail.com',   'address'=>'حلب',    'gender'=>'أنثى', 'birthday'=>'1992-07-20', 'customer_type_id'=>2, 'customer_status_id'=>1,'province_id'=>3,'user_id'=>4],
            ['firstName'=>'تركي',  'lastName'=>'الشهري',   'father'=>'خالد', 'national_number'=>1033333333, 'phone'=>'0503334455', 'email'=>'turki@mail.com',  'address'=>'جماة', 'gender'=>'ذكر',  'birthday'=>'1980-11-05', 'customer_type_id'=>1, 'customer_status_id'=>2,'province_id'=>5],
            ['firstName'=>'هيفاء', 'lastName'=>'القرني',   'father'=>'ناصر', 'national_number'=>1044444444, 'phone'=>'0504445566', 'email'=>'haifa@mail.com',  'address'=>'حلب',    'gender'=>'أنثى', 'birthday'=>'1995-02-28', 'customer_type_id'=>2, 'customer_status_id'=>1,'province_id'=>3],
            ['firstName'=>'عمر',   'lastName'=>'البلوي',   'father'=>'سعد',  'national_number'=>1055555555, 'phone'=>'0505556677', 'email'=>'omar@mail.com',   'address'=>'دمشق','gender'=>'ذكر',  'birthday'=>'1988-06-14', 'customer_type_id'=>1, 'customer_status_id'=>1,'province_id'=>1],
            ['firstName'=>'ريم',   'lastName'=>'الدوسري',  'father'=>'فهد',  'national_number'=>1066666666, 'phone'=>'0506667788', 'email'=>'reem@mail.com',   'address'=>'دمشق', 'gender'=>'أنثى', 'birthday'=>'1998-09-30', 'customer_type_id'=>2, 'customer_status_id'=>3,'province_id'=>1],
        ];

        foreach ($customers as $c) {
            Customer::create($c);
        }
    }
}
