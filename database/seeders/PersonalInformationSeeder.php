<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\PersonalInformation;

class PersonalInformationSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['firstName'=>'سارة',    'lastName'=>'عمر',   'father'=>'محمد',  'national_number'=>1012345678,'phone'=>'0501234567','email'=>'sara@maison.com','user_id'=>1,   'department_id'=>2,'role_id'=>1,'employee_status_id'=>1,'salary'=>14500,'gender'=>'female','address'=>'دمشق','province_id'=>1],
            ['firstName'=>'خالد',    'lastName'=>'عبد العزيز',   'father'=>'سعد',   'national_number'=>1023456789,'phone'=>'0512345678','email'=>'khaled@maison.com','user_id'=>2, 'department_id'=>5,'role_id'=>1,'employee_status_id'=>1,'salary'=>11000,'gender'=>'male',  'address'=>'حلب','province_id'=>3],
            ['firstName'=>'نورة',    'lastName'=>'كامل',    'father'=>'علي',   'national_number'=>1034567890,'phone'=>'0523456789','email'=>'noura@maison.com', 'user_id'=>3, 'department_id'=>5,'role_id'=>2,'employee_status_id'=>3,'salary'=>9500, 'gender'=>'female','address'=>'حماة','province_id'=>5],
            ['firstName'=>'عبدالله', 'lastName'=>'برعلي',  'father'=>'ناصر',  'national_number'=>1045678901,'phone'=>'0534567890','email'=>'abd@maison.com',  'user_id'=>4,  'department_id'=>3,'role_id'=>1,'employee_status_id'=>1,'salary'=>13200,'gender'=>'male',  'address'=>'دمشق','province_id'=>1],
            ['firstName'=>'ريم',     'lastName'=>'النجار',    'father'=>'أحمد',  'national_number'=>1056789012,'phone'=>'0545678901','email'=>'reem@maison.com', 'user_id'=>5,  'department_id'=>3,'role_id'=>2,'employee_status_id'=>1,'salary'=>12000,'gender'=>'female','address'=>'حلب','province_id'=>3],
            ['firstName'=>'سارة',    'lastName'=>'الأحمدي',   'father'=>'محمد',  'national_number'=>1012345678,'phone'=>'0501234567','email'=>'sara@maison.com','user_id'=>6, 'department_id'=>3, 'role_id'=>3, 'employee_status_id'=>1, 'salary'=>12000,'gender'=>'female','address'=>'دمشق','province_id'=>1],
            ['firstName'=>'خالد',    'lastName'=>'المطيري',   'father'=>'سعد',   'national_number'=>1023456789,'phone'=>'0512345678','email'=>'khaled@maison.com','user_id'=>6,'department_id'=>3,'role_id'=>3,'employee_status_id'=>1,'salary'=>12000,'gender'=>'male',  'address'=>'دمشق','province_id'=>1],
        ];

        foreach ($employees as $e) PersonalInformation::create($e);
    }
}
