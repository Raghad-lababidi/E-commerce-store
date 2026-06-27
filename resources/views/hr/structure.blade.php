@extends('layouts.HRapp')

@section('title', ' الهيكل الإداري')
@section('page-title', 'الهيكل الإداري')

@section('content')

<div class="mb-4 anim-1">
    <div class="page-title">الهيكل الإداري</div>
    <div class="page-subtitle">إدارة الأقسام والمناصب وتوزيع الموظفين  </div>
</div>

<div class="row g-4">

    {{-- ADD DEPARTMENT --}}
    <div class="col-lg-6 anim-2">
        <div class="card h-100">
            <div class="card-body">
                <div class="form-section-title">
                    <i class="bi bi-building" style="color:var(--gold);"></i>
                    إضافة قسم جديد
                </div>
                <form action="{{ route('hr.department.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">اسم القسم <span style="color:var(--rose);">*</span></label>
                        <input type="text" name="department_name" class="form-input" placeholder="مثال: قسم التصميم" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-w-full">
                        <i class="bi bi-floppy"></i> حفظ القسم
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ADD ROLE --}}
    <div class="col-lg-6 anim-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="form-section-title">
                    <i class="bi bi-briefcase" style="color:var(--rose);"></i>
                    إضافة منصب وظيفي
                </div>
                <form action="{{ route('hr.role.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">اسم المنصب <span style="color:var(--rose);">*</span></label>
                        <input type="text" name="type" class="form-input" placeholder="مثال:  مدير" required>
                    </div>


                    <button type="submit" class="btn btn-primary btn-w-full">
                        <i class="bi bi-floppy"></i> حفظ المنصب
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ASSIGN EMPLOYEE --}}
    <div class="col-12 anim-3">
        <div class="card">
            <div class="card-body">
                <div class="form-section-title">
                    <i class="bi bi-person-check" style="color:var(--sage);"></i>
                    توزيع الموظفين
                </div>
                <form action="{{ route('hr.assign') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">الموظف <span style="color:var(--rose);">*</span></label>
                            <select name="personal_id" class="form-select" required>
                            <option value="">اختر الموظف</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->personal_id }}"
                                    {{ old('personal_id') == $emp->personal_id ? 'selected' : '' }}>
                                    {{ $emp->firstName.' '.$emp->lastName }}
                                </option>
                            @endforeach

                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">القسم <span style="color:var(--rose);">*</span></label>
                            <select name="department_id" class="form-select" required>
                                <option value="">اختر القسم</option>
                               @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}"
                                    {{ old('department_id') == $dept->department_id ? 'selected' : '' }}>
                                    {{ $dept->department_name }}
                                </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                        <label class="form-label">اسم المنصب <span style="color:var(--rose);">*</span></label>
                        <select name="role_id" class="form-select" required>
                            <option value="">اختر المنصب</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->role_id }}"
                                    {{ old('role_id') == $role->role_id ? 'selected' : '' }}>
                                    {{ $role->type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-dark btn-w-full">
                                <i class="bi bi-arrow-left-right"></i> تعيين الموظف
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- DEPARTMENTS GRID --}}
    <div class="col-12 anim-4">
        <div class="section-head">
            <div>
                <div class="section-title">الأقسام الحالية</div>
            </div>
        </div>
        <div class="row g-3">
           @foreach($departments as $dept)
            <div class="col-md-6 col-lg-4">
                <div class="dept-card">
                    <div class="dept-card-icon">🏬</div>
                    <div style="font-weight:800;font-size:14px;color:var(--ink);margin-bottom:4px;"> {{ $dept->department_name }}</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size:11px;font-weight:700;color:var(--rose);">

                        </span>
                        <span class="badge-dept">{{ $dept->employees_count }}  موظف</span>
                    </div>
                </div>
            </div>
          @endforeach
        </div>
    </div>

    {{-- ROLES TABLE --}}
  {{--   <div class="col-12 anim-5">
        <div class="card">
            <div class="card-body">
                <div class="section-head mb-3">
                    <div>
                        <div class="section-title">المناصب الوظيفية</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>المنصب</th>
                                <th>القسم</th>
                                <th>عدد الشاغلين</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                           {{--   @foreach($roles as $role)
                            <tr>
                                <td data-label="المنصب" style="font-weight:700;">{{ $role['name'] }}</td>
                                <td data-label="القسم"><span class="badge-dept">{{ $role['department'] }}</span></td>
                                <td data-label="نطاق الراتب" style="font-weight:700;color:var(--rose);">
                                    {{ number_format($role['salary_min']) }} — {{ number_format($role['salary_max']) }} ر.س
                                </td>
                                <td data-label="عدد الشاغلين">
                                    <span class="badge badge-active">{{ $role['count'] }} موظف</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>--}}

</div>

@endsection
