<?php
namespace App\Http\Controllers\HR;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Role;
use App\Models\PersonalInformation;
use Illuminate\Http\Request;

class StructureController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')->get();
        $roles       = Role::all();
        $employees  = PersonalInformation::with(['department','role','employeeStatus'])
                        ->whereNotNull('employee_status_id')
                        ->get();

        return view('hr.structure', compact('departments','roles','employees'));
    }

    public function storeDepartment(Request $request)
    {
        $request->validate(['department_name' => 'required|string|max:50']);
        Department::create($request->only('department_name'));
        return redirect()->route('hr.structure')
            ->with('success', 'تم إضافة القسم «'.$request->department_name.'» بنجاح.');
    }

    public function storeRole(Request $request)
    {
        $request->validate(['type' => 'required|string|max:50']);
        Role::create($request->only('type'));
        return redirect()->route('hr.structure')
            ->with('success', 'تم إضافة المنصب «'.$request->type.'» بنجاح.');
    }

    public function assignEmployee(Request $request)
    {
        $emp = PersonalInformation::findOrFail($request->personal_id);
        $emp->update(['department_id' => $request->department_id]);
        $emp->update(['role_id' => $request->role_id]);
        $dept = Department::find($request->department_id);
        return redirect()->route('hr.structure')
            ->with('success', 'تم تعيين الموظف في قسم «'.($dept->department_name ?? '—').'» بنجاح.');
    }
}
