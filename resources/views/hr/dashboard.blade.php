@extends('layouts.HRapp')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('topbar-action')
<a href="{{ route('hr.employees') }}"  class="nav-link @if(request()->routeIs('hr.employees')) active @endif">
@if(session('role') == 'موظف')
    <button class="btn-add">
    <i class="bi bi-plus-lg"></i>
    <span class="d-none d-md-inline">إضافة موظف</span>
</button>
@endif</a>
@endsection

@section(section: 'content')


{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6 anim-2">
        <div class="stat-card rose">
            <div class="stat-bg-icon"><i class="bi bi-people"></i></div>
            <div class="stat-label">إجمالي الموظفين</div>
            <div class="stat-value rose">{{ $employees->count() }}</div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 anim-4">
        <div class="stat-card ink">
            <div class="stat-bg-icon"><i class="bi bi-building"></i></div>
            <div class="stat-label">الأقسام</div>
            <div class="stat-value ink">{{count($departments)}}</div>
        </div>
    </div>

</div>

{{-- QUICK ACCESS CARDS --}}
<div class="section-head anim-5">
    <div>
        <div class="section-title">الوصول السريع</div>
        <div class="section-subtitle">إدارة جميع وحدات النظام</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6 anim-3">
        <a href="{{ route('hr.employees') }}" class="dash-nav-card">
            <div class="dash-card-icon rose">👥</div>
            <div class="dash-card-title">إدارة الموظفين</div>
            <div class="dash-card-desc">إضافة وتعديل وإدارة بيانات جميع موظفي المتجر  بشكل متكامل</div>
            <div class="dash-card-cta rose">الدخول <i class="bi bi-arrow-left"></i></div>
        </a>
    </div>
    <div class="col-lg-4 col-md-6 anim-4">
        <a href="{{ route('hr.structure') }}" class="dash-nav-card">
            <div class="dash-card-icon gold">🏗️</div>
            <div class="dash-card-title">الهيكل الإداري</div>
            <div class="dash-card-desc">إدارة الأقسام والمناصب وتوزيع الموظفين   </div>
            <div class="dash-card-cta gold">الدخول <i class="bi bi-arrow-left"></i></div>
        </a>
    </div>

</div>

{{-- BOTTOM GRID: recent employees + dept breakdown --}}
<div class="row g-3 anim-6">

    {{-- RECENT EMPLOYEES --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="section-head mb-3">
                    <div>
                        <div class="section-title">آخر الموظفين</div>
                        <div class="section-subtitle">أحدث الإضافات للنظام</div>
                    </div>
                    <a href="{{ route('hr.employees') }}" class="see-all">عرض الكل <i class="bi bi-arrow-left"></i></a>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>الموظف</th>
                                <th>القسم</th>
                                <th>الراتب</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $emp)
                            <tr>
                                <td data-label="الموظف">
                                    <div class="emp-cell">
                                        @if($emp->upload_file)
                                     <img src="{{ asset('storage/'.$emp->upload_file) }}"
                                         style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                       @else
                                          <div class="emp-avatar">{{ mb_substr($emp->firstName, 0, 1) }}</div>
                                      @endif
                                        <div class="emp-name">
                                        <a href="{{ route('hr.employees.show', $emp->personal_id) }}"
                                           style="color:var(--ink);text-decoration:none;transition:color .2s;"
                                           onmouseover="this.style.color='var(--rose)'"
                                           onmouseout="this.style.color='var(--ink)'">
                                            {{ $emp->firstName }} {{ $emp->lastName }}
                                        </a>
                                    </div>
                                    </div>
                                </td>
                                <td data-label="القسم"><span class="badge-dept">{{ $emp->department->department_name }}</span></td>
                                <td data-label="الراتب" style="font-weight:700;color:var(--rose);">{{ $emp->salary}} ل.س</td>
                                <td data-label="الحالة">
                                    @if($emp->employeeStatus->status=='موظف حالي')
                                        <span class="badge badge-active">{{ $emp->employeeStatus->status }}</span>
                                    @elseif($emp->employeeStatus->status=='مستقيل')
                                        <span class="badge badge-inactive"> {{ $emp->employeeStatus->status }}</span>
                                    @else
                                        <span class="badge badge-pending"> {{ $emp->employeeStatus->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DEPT BREAKDOWN --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="section-head mb-4">
                    <div>
                        <div class="section-title">توزيع الأقسام</div>
                        <div class="section-subtitle">{{count($employees)}} موظف في {{count($departments)}} أقسام</div>
                    </div>
                </div>

                @foreach($departments as $dept)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:13px;font-weight:600;color:var(--ink);">{{ $dept->department_name}}</span>
                        <span style="font-size:12px;font-weight:700;color:var(--ink-3);">{{ $dept->employees_count}}</span>
                    </div>
                    <div class="progress-wrap">
                        <div class="progress-fill" style="width:{{$dept->employees_count}}%;background:linear-gradient(90deg,99);"></div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>

</div>

@endsection
