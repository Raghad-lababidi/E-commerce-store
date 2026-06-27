<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EmployeeStatus extends Model
{
    protected $primaryKey = 'employee_status_id';
    protected $fillable   = ['status'];
}
