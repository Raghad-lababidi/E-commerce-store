<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $primaryKey = 'offer_id';

    protected $fillable = [
        'offer_name', 'offer_details',
        'start_date', 'end_date', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function customers()
    {
        return $this->belongsToMany(
            Customer::class,
            'offer_personalinformation',
            'offer_id',
            'personal_id'
        );
    }
}
