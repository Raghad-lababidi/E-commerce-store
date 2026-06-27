<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Offer;
use App\Models\Customer;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            ['offer_name'=>'خصم VIP الصيفي',    'offer_details'=>'خصم 30% على جميع المنتجات', 'start_date'=>'2025-06-01', 'end_date'=>'2025-08-31', 'status'=>'نشط'],
            ['offer_name'=>'هدية الأعضاء المميزين', 'offer_details'=>'هدية مجانية عند كل شراء', 'start_date'=>'2025-01-01', 'end_date'=>'2025-12-31', 'status'=>'نشط'],
            ['offer_name'=>'دعوة العرض الحصري',  'offer_details'=>'دعوة لحضور معرض الأزياء',   'start_date'=>'2025-09-15', 'end_date'=>'2025-09-15', 'status'=>'منتهي'],
        ];

        $vipIds = Customer::whereHas('customerType', fn($q) => $q->where('type','VIP'))
                    ->pluck('personal_id');

        foreach ($offers as $o) {
            $offer = Offer::create($o);
            $offer->customers()->attach($vipIds);
        }
    }
}
