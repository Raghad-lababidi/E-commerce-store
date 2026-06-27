@extends('layouts.HRapp')

@section('title', 'الموظفون')
@section('page-title', 'الموظفون')

@section('topbar-action')
@if(session('role') == 'موظف')
    <button class="btn-add" data-bs-toggle="collapse" data-bs-target="#addForm">
        <i class="bi bi-plus-lg"></i>موظف جديد
    </button>
@endif
@endsection

@section('content')

<div class="d-flex align-items-start justify-content-between mb-4 anim-1 flex-wrap gap-3">
    <div>
        <div class="page-title">الموظفون</div>
        <div class="page-subtitle">إدارة وعرض بيانات جميع موظفي المتجر</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <div class="filter-tabs">
            <button class="ftab active" onclick="setFilter(this,'all')">الكل</button>
            @foreach($statuses as $st)
                <button class="ftab" onclick="setFilter(this,'{{ $st->employee_status_id }}')">
                    {{ $st->status }}
                </button>
            @endforeach
        </div>
    </div>
</div>

{{-- ADD FORM --}}
<div class="collapse @if(session('show_form')) show @endif mb-4 anim-2" id="addForm">
    <div class="card">
        <div class="card-body">
            <div class="form-section-title">
                <i class="bi bi-person-plus" style="color:var(--rose);"></i>
                إضافة موظف جديد
            </div>
            <form action="{{ route('hr.employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">

                    {{-- الاسم الأول --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الاسم الأول <span style="color:var(--rose);">*</span></label>
                        <input type="text" name="firstName" class="form-input"
                               value="{{ old('firstName') }}" placeholder="الاسم الأول" required>
                    </div>

                    {{-- الاسم الأخير --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الاسم الأخير <span style="color:var(--rose);">*</span></label>
                        <input type="text" name="lastName" class="form-input"
                               value="{{ old('lastName') }}" placeholder="الاسم الأخير" required>
                    </div>

                    {{-- اسم الأب --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">اسم الأب <span style="color:var(--rose);">*</span></label>
                        <input type="text" name="father" class="form-input"
                               value="{{ old('father') }}" placeholder="اسم الأب" required>
                    </div>

                    {{-- اسم الأم --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">اسم الأم</label>
                        <input type="text" name="mother" class="form-input"
                               value="{{ old('mother') }}" placeholder="اسم الأم">
                    </div>

                    {{-- تاريخ الميلاد --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">تاريخ الميلاد</label>
                        <input type="date" name="birthday" class="form-input"
                             min="{{ now()->subYears(60)->format('Y-m-d') }}"
                             max="{{ now()->subYears(18)->format('Y-m-d') }}"
                               value="{{ old('birthday') }}">
                    </div>

                    {{-- الجنس --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الجنس</label>
                        <select name="gender" class="form-select">
                            <option value="">اختر الجنس</option>
                            <option value="ذكر"   {{ old('gender')=='ذكر'   ? 'selected' : '' }}>ذكر</option>
                            <option value="أنثى"  {{ old('gender')=='أنثى'  ? 'selected' : '' }}>أنثى</option>
                        </select>
                    </div>

                    {{-- الرقم الوطني --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الرقم الوطني <span style="color:var(--rose);">*</span></label>
                        <input type="number" name="national_number" class="form-input"
                               value="{{ old('national_number') }}" placeholder="الرقم الوطني" required>
                    </div>

                    {{-- الهاتف --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الهاتف</label>
                        <input type="tel" name="phone" class="form-input"
                               value="{{ old('phone') }}" placeholder="+963 9X XXX XXXX">
                    </div>

                    {{-- البريد الإلكتروني --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-input"
                               value="{{ old('email') }}" placeholder="employee@maison.com">
                    </div>

                   {{-- المحافظة --}}
                    <div class="col-md-4">
                        <label class="f-label">المحافظة</label>
                        <select name="province_id" class="form-select">
                        <option value="">اختر المحافظة</option>
                        @foreach($provinces as $p)
                        <option value="{{ $p->province_id }}"
                            {{ old('province_id') == $p->province_id ? 'selected' : '' }}>
                            {{ $p->province_name }}
                        </option>
                        @endforeach
                        </select>
                    </div>

                    {{-- العنوان --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="address" class="form-input"
                               value="{{ old('address') }}" placeholder="المدينة، الحي">
                    </div>

                    {{-- الراتب --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الراتب (ل.س)</label>
                        <input type="number" name="salary" class="form-input"
                               value="{{ old('salary') }}" placeholder="0">
                    </div>

                    {{-- القسم --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">القسم <span style="color:var(--rose);"></span>*</label>
                        <select name="department_id" class="form-select"required >
                            <option value="">اختر القسم</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}"
                                    {{ old('department_id') == $dept->department_id ? 'selected' : '' }}>
                                    {{ $dept->department_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- المنصب --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">المنصب <span style="color:var(--rose);"></span>*</label>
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

                    {{-- حالة الموظف --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الحالة الوظيفية<span style="color:var(--rose);"></span>*</label>
                        <select name="employee_status_id" class="form-select" required>
                            <option value="">اختر الحالة</option>
                            @foreach($statuses as $st)
                                <option value="{{ $st->employee_status_id }}"
                                    {{ old('employee_status_id') == $st->employee_status_id ? 'selected' : '' }}>
                                    {{ $st->status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- الصورة الشخصية --}}
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">الصورة الشخصية</label>
                        <input type="file" name="upload_file" class="form-input" accept="image/*">
                    </div>

                </div>
                <hr style="border-color:var(--cream-2);margin:24px 0;">
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                    <button type="button" class="btn btn-ghost"
                            data-bs-toggle="collapse" data-bs-target="#addForm">
                        <i class="bi bi-x-lg"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-floppy"></i> حفظ الموظف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SEARCH --}}
<div class="card mb-4 anim-2">
    <div class="card-body">
        <form id="searchForm" onsubmit="return false;">
            @csrf
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">اسم الموظف</label>
                    <input type="text" name="name" id="searchName" class="form-input"
                           value="{{ request('name') }}" placeholder="ابحث بالاسم...">
                </div>

                <div class="col-md-3">
                    <label class="form-label">القسم</label>
                    <select name="department_id" id="searchDept" class="form-select">
                        <option value="">جميع الأقسام</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}"
                                {{ request('department_id') == $dept->department_id ? 'selected' : '' }}>
                                {{ $dept->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">الحالة</label>
                    <select name="employee_status_id" id="searchStatus" class="form-select">
                        <option value="">جميع الحالات</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->employee_status_id }}"
                                {{ request('employee_status_id') == $st->employee_status_id? 'selected' : '' }}>
                                {{ $st->status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="button" class="btn btn-dark btn-w-full" onclick="doSearch()">
                      <i class="bi bi-search"></i> بحث
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card anim-3">
    <div class="card-body">

        <div class="section-head mb-3">
            <div>
                <div class="section-title">قائمة الموظفين</div>
                <div class="section-subtitle">{{ $employees->count() }} موظف معروض</div>
            </div>
            <span style="font-size:11px;font-weight:700;color:var(--ink-3);background:var(--cream);padding:5px 12px;border-radius:20px;border:1px solid var(--cream-2);">
                إجمالي: {{ $employees->total() }} موظف
            </span>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        <th>الرقم الوطني</th>
                        <th>القسم</th>
                        <th>المنصب</th>
                        <th>الراتب</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="empTableBody">
                  @include('hr.employees._table_rows', ['employees' => $employees])
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
            <div style="font-size:12px;color:var(--ink-3);">
                عرض {{ $employees->firstItem() }}–{{ $employees->lastItem() }}
                من {{ $employees->total() }} موظف
            </div>
            <div>{{ $employees->withQueryString()->links() }}</div>
        </div>

    </div>
</div>

{{-- STATUS MODAL --}}
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius-lg);border:1px solid var(--cream-2);">
            <div class="modal-header" style="border-bottom:1px solid var(--cream-2);padding:20px 24px;">
                <h5 class="modal-title"
                    style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--ink);">
                    تغيير الحالة الوظيفية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('POST')
                <div class="modal-body" style="padding:24px;">
                    <p style="font-size:13px;color:var(--ink-3);margin-bottom:16px;">
                        تغيير حالة: <strong id="modalEmpName" style="color:var(--ink);"></strong>
                    </p>
                    <label class="form-label">الحالة الجديدة</label>
                    <select name="employee_status_id" class="form-select" required>
                        <option value="">اختر الحالة</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->employee_status_id }}">{{ $st->status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--cream-2);padding:16px 24px;">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function doSearch() {
    const name   = document.getElementById('searchName').value;
    const dept   = document.getElementById('searchDept').value;
    const status = document.getElementById('searchStatus').value;
    const tbody  = document.getElementById('empTableBody');

    tbody.innerHTML = `
        <tr>
            <td colspan="8" style="text-align:center;padding:40px;color:var(--ink-3);">
                <div class="spinner-border spinner-border-sm" style="color:var(--rose);"></div>
                &nbsp; جاري البحث...
            </td>
        </tr>`;

    fetch(`/hr/employees/search/ajax?name=${encodeURIComponent(name)}&department_id=${dept}&employee_status_id=${status}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        tbody.innerHTML = data.html;
    })
    .catch(() => {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" style="text-align:center;padding:32px;color:var(--rose);">
                    حدث خطأ، حاول مجدداً
                </td>
            </tr>`;
    });
}

document.getElementById('searchName').addEventListener('input', function() {
    clearTimeout(this._t);
    this._t = setTimeout(doSearch, 400);
});

document.getElementById('searchDept').addEventListener('change', doSearch);
document.getElementById('searchStatus').addEventListener('change', doSearch);

function setFilter(el, val) {
    el.closest('.filter-tabs').querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('tbody tr[data-status]').forEach(function(row) {
        if (val === 'all') { row.style.display = ''; return; }
        row.style.display = (row.dataset.status == val) ? '' : 'none';
    });
}

function openStatusModal(btn) {
    document.getElementById('modalEmpName').textContent = btn.dataset.name;
    document.getElementById('statusForm').action = '/hr/employees/' + btn.dataset.id + '/status';
}
</script>
@endpush
