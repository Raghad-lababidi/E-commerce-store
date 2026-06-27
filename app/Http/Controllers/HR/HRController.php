<?php
namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\PersonalInformation;
use App\Models\Department;
use App\Models\Role;
use App\Models\EmployeeStatus;

class HRController extends Controller
{
    public function dashboard()
    {
       $employees  = PersonalInformation::with(['department','role','employeeStatus'])
                        ->whereNotNull('employee_status_id')
                        ->paginate(15);
        $departments = Department::withCount('employees')->get();
        $roles = Role::all();
        $statuses = EmployeeStatus::all();
        return view('hr.dashboard', compact('employees','departments','statuses','roles'));
    }


}
