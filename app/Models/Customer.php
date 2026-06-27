<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table      = 'personal_information';
    protected $primaryKey = 'personal_id';

    protected $fillable = [
        'firstName', 'lastName', 'father', 'mother',
        'birthday', 'gender', 'national_number',
        'phone', 'email', 'address', 'upload_file',
        'customer_type_id', 'customer_status_id',
        'role_id', 'user_id','province_id',
    ];


    protected static function booted()
    {
        static::addGlobalScope('customers', function ($query) {
            $query->whereNotNull('customer_type_id');
        });
    }

    public function customerType()
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id', 'customer_type_id');
    }

    public function customerStatus()
    {
        return $this->belongsTo(CustomerStatus::class, 'customer_status_id', 'customer_status_id');
    }

    public function marketingEmployee()
    {
        return $this->belongsTo(PersonalInformation::class, 'user_id', 'personal_id');
    }

    public function offers()
    {
        return $this->belongsToMany(
            Offer::class,
            'offer_personalinformation',
            'personal_id',
            'offer_id'
        );
    }

    public function province()           { return $this->belongsTo(Province::class, 'province_id', 'province_id'); }
}
