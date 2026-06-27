<?php
namespace App\Http\Controllers\HR;
use App\Models\PersonalInformation;
use App\Models\Department;
use App\Models\Role;
use App\Models\EmployeeStatus;
use App\Models\Province;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class EmployeeController extends Controller
{

    public function index()
    {  $employees  = PersonalInformation::with(['department','role','employeeStatus'])
                        ->whereNotNull('employee_status_id')
                        ->paginate(15);
        $departments = Department::all();
        $roles = Role::all();
        $statuses = EmployeeStatus::all();
        $provinces = Province::all();
        return view('hr.employees.index', compact('employees','departments','statuses','roles','provinces'));
    }

    public function show($id)

    //استخدام الاجراء المخزن
    {$employee = collect(DB::select('CALL GetEmployeeDetails(?)', [$id]))->first();

    if (!$employee) {
        return redirect()->route('hr.employees')
            ->with('error', 'الموظف غير موجود.');
    } return view('hr.employees.show', compact('employee'));
    }

    public function store(Request $request)
    {
          $request->validate([
            'firstName'       => 'required|string|max:50',
            'lastName'        => 'required|string|max:50',
            'father'          => 'required|string|max:50',
            'national_number' => 'required|numeric',
            'department_id'   => 'required|exists:departments,department_id',
            'role_id'         => 'required|exists:roles,role_id',
            'employee_status_id' => 'required|exists:employee_statuses,employee_status_id',
            'birthday' => [
            'nullable',
            'date',
            function ($attribute, $value, $fail) {
            $age = \Carbon\Carbon::parse($value)->age;
            if ($age < 18) {
                $fail('عمر الموظف يجب أن يكون 18 سنة أو أكثر.');
                }
            if ($age > 60) {
                $fail('عمر الموظف يجب أن لا يتجاوز 60 سنة.');
             }
            },
        ],
        ]);

        $data = $request->except('upload_file');

        if ($request->hasFile('upload_file')) {
            $data['upload_file'] = $request->file('upload_file')->store('employees','public');
        }

        PersonalInformation::create($data);

        return redirect()->route('hr.employees')
            ->with('success', 'تم إضافة الموظف «'.$request->firstName.' '.$request->lastName.'» بنجاح.');
    }

    public function search(Request $request)
    {
        $employees = PersonalInformation::with(['department','role','employeeStatus'])
        ->whereNotNull('employee_status_id')
        ->when($request->filled('name'), function($q) use ($request) {
            $q->where(function($q) use ($request) {
                $q->where('firstName', 'like', '%'.$request->name.'%')
                  ->orWhere('lastName',  'like', '%'.$request->name.'%');
            });
        })
        ->when($request->filled('department_id'), function($q) use ($request) {
            $q->where('department_id', $request->department_id);
        })
        ->when($request->filled('employee_status_id'), function($q) use ($request) {
            $q->where('employee_status_id', $request->employee_status_id);
        })
        ->paginate(15);

        $departments = Department::all();
        $statuses    = EmployeeStatus::all();
        $roles = Role::all();
        $provinces   = Province::all();

        return view('hr.employees.index', compact('employees','departments','statuses','roles','provinces'));

    }

    public function edit($id)
    {
        $employee    = PersonalInformation::findOrFail($id);
        $departments = Department::all();
        $roles       = Role::all();
        $statuses    = EmployeeStatus::all();
        $provinces = Province::all();
        return view('hr.employees.edit', compact('employee','departments','roles','statuses','provinces'));
    }

    public function update(Request $request, $id)
    {
         $employee = PersonalInformation::findOrFail($id);

        $data = $request->except('upload_file');

        if ($request->hasFile('upload_file')) {
            $data['upload_file'] = $request->file('upload_file')->store('employees','public');
        }

        $employee->update($data);

        return redirect()->route('hr.employees')
            ->with('success', 'تم تحديث بيانات الموظف بنجاح.');
    }

    public function delete($id)
    {
       $employee = PersonalInformation::findOrFail($id);

        if ($employee->department_id) {
            return redirect()->route('hr.employees')
                ->with('error', 'لا يمكن حذف الموظف — مرتبط بقسم.');
        }

        $employee->delete();
        return redirect()->route('hr.employees')
            ->with('success', 'تم حذف الموظف بنجاح.');
    }

    public function changeStatus(Request $request, $id)
    {
        $employee = PersonalInformation::findOrFail($id);
        $employee->update(['employee_status_id' => $request->employee_status_id]);
        $status = EmployeeStatus::find($request->employee_status_id);

        return redirect()->route('hr.employees')
            ->with('success', 'تم تغيير حالة الموظف إلى «'.($status->status ?? '—').'».');
    }

    public function searchAjax(Request $request)
{
    $employees = PersonalInformation::with(['department','role','employeeStatus'])
        ->whereNotNull('employee_status_id')
        ->when($request->filled('name'), function($q) use ($request) {
            $q->where(function($q) use ($request) {
                $q->where('firstName', 'like', '%'.$request->name.'%')
                  ->orWhere('lastName',  'like', '%'.$request->name.'%');
            });
        })
        ->when($request->filled('department_id'), function($q) use ($request) {
            $q->where('department_id', $request->department_id);
        })
        ->when($request->filled('employee_status_id'), function($q) use ($request) {
            $q->where('employee_status_id', $request->employee_status_id);
        })
        ->get();

    return response()->json([
        'html'  => view('hr.employees._table_rows', compact('employees'))->render(),
        'count' => $employees->count(),
    ]);
}
}
