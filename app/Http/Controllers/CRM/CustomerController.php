<?php
namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerStatus;
use App\Models\CustomerType;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $total    = Customer::count();
        $vip      = Customer::whereHas('customerType', fn($q) => $q->where('type','VIP'))->count();
        $active   = Customer::whereHas('customerStatus', fn($q) => $q->where('status','فعّال'))->count();
        $inactive = Customer::whereHas('customerStatus', fn($q) => $q->where('status','غير فعّال'))->count();

        return view('crm.dashboard', compact('total','vip','active','inactive'));
    }

    public function index()
    {
        $customers = Customer::with(['customerType','customerStatus','marketingEmployee'])
                        ->latest()->paginate(12);
        $types     = CustomerType::all();
        $statuses  = CustomerStatus::all();
        $provinces = Province::all();

        return view('crm.customers.index', compact('customers','types','statuses','provinces'));
    }

    public function show($id)
    {
        // استخدام الاجراء المخزن
        $customer = collect(DB::select('CALL GetCustomerDetails(?)', [$id]))->first();

    if (!$customer) {
        return redirect()->route('crm.customers')
            ->with('error', 'الزبون غير موجود.');
    }


        return view('crm.customers.show', compact('customer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstName'        => 'required|string|max:50',
            'lastName'         => 'required|string|max:50',
            'father'           => 'required|string|max:50',
            'national_number'  => 'required|numeric',
            'customer_type_id' => 'required|exists:customer_types,customer_type_id',
            'birthday' => [
             'nullable',
            'date',
            function ($attribute, $value, $fail) {
            $age = \Carbon\Carbon::parse($value)->age;
            if ($age < 18) {
                $fail('عمر الزبون يجب أن يكون 18 سنة أو أكثر.');
                }
            },
        ],
        ]);

        $data = $request->except('upload_file');

        if ($request->hasFile('upload_file')) {
            $data['upload_file'] = $request->file('upload_file')
                                           ->store('customers', 'public');
        }

        Customer::create($data);

        return redirect()->route('crm.customers')
            ->with('success', 'تم إضافة الزبون «'.$request->firstName.' '.$request->lastName.'» بنجاح.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $types    = CustomerType::all();
        $statuses = CustomerStatus::all();
        $provinces = Province::all();

        return view('crm.customers.edit', compact('customer','types','statuses','provinces'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $data = $request->except('upload_file');

        if ($request->hasFile('upload_file')) {
            $data['upload_file'] = $request->file('upload_file')
                                           ->store('customers', 'public');
        }

        $customer->update($data);

        return redirect()->route('crm.customers')
            ->with('success', 'تم تحديث بيانات الزبون بنجاح.');
    }

    public function changeStatus(Request $request, $id)
    {
        if (session('role') != 'مدير') {
            return redirect()->back()
                ->with('error', 'هذا الإجراء مخصص لمدير القسم فقط.');
        }

        $customer = Customer::findOrFail($id);
        $customer->update(['customer_status_id' => $request->customer_status_id]);
        $status = CustomerStatus::find($request->customer_status_id);

        return redirect()->route('crm.customers')
            ->with('success', 'تم تغيير حالة الزبون إلى «'.($status->status ?? '—').'».');
    }

    public function delete($id)
    {
        $customer = Customer::withoutGlobalScope('customers')->findOrFail($id);

        // شرط الحذف: لا يرتبط بأي موظف تسويق
        if ($customer->user_id) {
            return redirect()->route('crm.customers')
                ->with('error', 'لا يمكن حذف الزبون — مرتبط بموظف تسويق.');
        }

        $customer->delete();

        return redirect()->route('crm.customers')
            ->with('success', 'تم حذف الزبون بنجاح.');
    }

    public function search(Request $request)
    {
         $q = Customer::with(['customerType','customerStatus']);

        if ($request->name)
            $q->where(function($query) use ($request) {
                $query->where('firstName','like','%'.$request->name.'%')
                      ->orWhere('lastName','like','%'.$request->name.'%');
            });

        if ($request->customer_type_id)
            $q->where('customer_type_id', $request->customer_type_id);

        if ($request->customer_status_id)
            $q->where('customer_status_id', $request->customer_status_id);

        $customers = $q->paginate(12);

        $types     = CustomerType::all();
        $statuses  = CustomerStatus::all();
        $provinces   = Province::all();

        return view('crm.customers.index', compact('customers','types','statuses','provinces'));
    }

    public function searchAjax(Request $request)
{
    $customers = Customer::with(['customerType','customerStatus','marketingEmployee'])
        ->when($request->filled('name'), function($q) use ($request) {
            $q->where(function($q) use ($request) {
                $q->where('firstName', 'like', '%'.$request->name.'%')
                  ->orWhere('lastName',  'like', '%'.$request->name.'%');
            });
        })
        ->when($request->filled('customer_type_id'), function($q) use ($request) {
            $q->where('customer_type_id', $request->customer_type_id);
        })
        ->when($request->filled('customer_status_id'), function($q) use ($request) {
            $q->where('customer_status_id', $request->customer_status_id);
        })
        ->get();

    return response()->json([
        'html'  => view('crm.customers._table_rows', compact('customers'))->render(),
        'count' => $customers->count(),
    ]);
}
}
