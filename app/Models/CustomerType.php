<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
    protected $primaryKey = 'customer_type_id';
    protected $fillable   = ['type'];

    public function customers()
    {
        return $this->hasMany(Customer::class, 'customer_type_id', 'customer_type_id');
    }
}
