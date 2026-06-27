<?php
namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Offer;
use App\Models\PersonalInformation;
use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function index()
    {
        $vipCustomers      = Customer::with(['customerType','customerStatus','marketingEmployee'])
                               ->whereHas('customerType', fn($q) => $q->where('type','VIP'))
                               ->get();
        $offers            = Offer::withCount('customers')->get();
        $marketingEmployees = PersonalInformation::whereHas('role', fn($q) => $q->where('type','مسوّق'))
                               ->get();

        return view('crm.marketing.index', compact('vipCustomers','offers','marketingEmployees'));
    }

    public function assign(Request $request)
    {
        $request->validate([
            'personal_id' => 'required|exists:personal_information,personal_id',
            'employee_id' => 'required|exists:personal_information,personal_id',
        ]);

        $customer = Customer::findOrFail($request->personal_id);
        $customer->update(['user_id' => $request->employee_id]);

        $emp = PersonalInformation::find($request->employee_id);

        return redirect()->route('crm.marketing')
            ->with('success', 'تم تخصيص الموظف «'.$emp->firstName.' '.$emp->lastName.'» للزبون بنجاح.');
    }

    public function storeOffer(Request $request)
    {
        $request->validate([
            'offer_name' => 'required|string|max:50',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $offer = Offer::create($request->only(
            'offer_name','offer_details','start_date','end_date','status'
        ));

        // توزيع على جميع زبائن VIP
        $vipIds = Customer::whereHas('customerType', fn($q) => $q->where('type','VIP'))
                    ->pluck('personal_id');

        $offer->customers()->attach($vipIds);

        return redirect()->route('crm.marketing')
            ->with('success', 'تم إنشاء العرض «'.$offer->offer_name.'» وتوزيعه على '.$vipIds->count().' زبون VIP.');
    }

    public function deleteOffer($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->customers()->detach();
        $offer->delete();

        return redirect()->route('crm.marketing')
            ->with('success', 'تم حذف العرض بنجاح.');
    }
}
