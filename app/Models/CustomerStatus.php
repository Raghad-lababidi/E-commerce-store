<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CustomerStatus extends Model
{
    protected $primaryKey = 'customer_status_id';
    protected $fillable   = ['status'];
}
