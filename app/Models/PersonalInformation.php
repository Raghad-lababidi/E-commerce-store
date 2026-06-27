<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PersonalInformation extends Model
{
    protected $table      = 'personal_information';
    protected $primaryKey = 'personal_id';

    protected $fillable = [
        'firstName','lastName','father','mother','birthday','gender',
        'national_number','phone','email','address','upload_file',
        'salary','role_id','user_id','department_id','warehouse_id',
        'stores_id','employee_status_id','customer_status_id','customer_type_id','province_id',
    ];

    public function role()           { return $this->belongsTo(Role::class, 'role_id', 'role_id'); }
    public function department()     { return $this->belongsTo(Department::class, 'department_id', 'department_id'); }
    public function employeeStatus() { return $this->belongsTo(EmployeeStatus::class, 'employee_status_id', 'employee_status_id'); }
    public function customerStatus() { return $this->belongsTo(CustomerStatus::class, 'customer_status_id', 'customer_status_id'); }
    public function customerType()   { return $this->belongsTo(CustomerType::class, 'customer_type_id', 'customer_type_id'); }
    public function user()           { return $this->belongsTo(User::class, 'user_id', 'user_id'); }

    public function province()           { return $this->belongsTo(Province::class, 'province_id', 'province_id'); }

    
   }
