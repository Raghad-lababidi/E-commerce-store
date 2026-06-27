@extends('layouts.crm')
@section('title','CRM — الزبائن')
@section('page-title','الزبائن')

@section('topbar-action')
@if(session('role') == 'موظف' )
<button class="btn-topbar" data-bs-toggle="collapse" data-bs-target="#addForm">
    <i class="bi bi-plus-lg"></i> زبون جديد
</button>
@endif
@endsection

@section('content')

<div class="anim-1" style="margin-bottom:20px;">
    <div style="font-family:'Cormorant Garamond',serif;font-size:30px;font-weight:600;color:var(--ink);">
        إدارة <span style="color:var(--rose);">الزبائن</span>
    </div>
    <div style="font-size:13px;color:var(--ink-3);margin-top:5px;">إضافة وعرض وتعديل بيانات جميع الزبائن</div>
</div>

{{-- ADD FORM --}}
<div class="collapse mb-4 anim-2" id="addForm">
<div class="card"><div class="card-body">
    <div class="f-section">
        <i class="bi bi-person-plus" style="color:var(--rose);"></i> إضافة زبون جديد
    </div>
    <form action="{{ route('crm.customers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">

            <div class="col-md-4">
                <label class="f-label">الاسم الأول <span style="color:var(--rose);">*</span></label>
                <input type="text" name="firstName" class="f-input"
                       value="{{ old('firstName') }}" placeholder="الاسم الأول" required>
            </div>

            <div class="col-md-4">
                <label class="f-label">الاسم الأخير <span style="color:var(--rose);">*</span></label>
                <input type="text" name="lastName" class="f-input"
                       value="{{ old('lastName') }}" placeholder="الاسم الأخير" required>
            </div>

            <div class="col-md-4">
                <label class="f-label">اسم الأب <span style="color:var(--rose);">*</span></label>
                <input type="text" name="father" class="f-input"
                       value="{{ old('father') }}" placeholder="اسم الأب" required>
            </div>

            <div class="col-md-4">
                <label class="f-label">اسم الأم</label>
                <input type="text" name="mother" class="f-input"
                       value="{{ old('mother') }}" placeholder="اسم الأم">
            </div>

            <div class="col-md-4">
                <label class="f-label">الرقم الوطني <span style="color:var(--rose);">*</span></label>
                <input type="number" name="national_number" class="f-input"
                       value="{{ old('national_number') }}" placeholder="الرقم الوطني" required>
            </div>

            <div class="col-md-4">
                <label class="f-label">الهاتف</label>
                <input type="tel" name="phone" class="f-input"
                       value="{{ old('phone') }}" placeholder="09xxxxxxxx">
            </div>

            <div class="col-md-4">
                <label class="f-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="f-input"
                       value="{{ old('email') }}" placeholder="email@example.com">
            </div>

            <div class="col-md-4">
                <label class="f-label">تاريخ الميلاد</label>
                <input type="date" name="birthday" class="f-input"
                     max="{{ now()->subYears(18)->format('Y-m-d') }}"
                       value="{{ old('birthday') }}">
            </div>

            <div class="col-md-4">
                <label class="f-label">الجنس</label>
                <select name="gender" class="f-select">
                    <option value="">اختر</option>
                    <option value="ذكر"  {{ old('gender')=='ذكر'  ? 'selected':'' }}>ذكر</option>
                    <option value="أنثى" {{ old('gender')=='أنثى' ? 'selected':'' }}>أنثى</option>
                </select>
            </div>


                    <div class="col-md-4">
                        <label class="f-label">المحافظة</label>
                        <select name="province_id" class="f-select">
                        <option value="">اختر المحافظة</option>
                        @foreach($provinces as $p)
                        <option value="{{ $p->province_id }}"
                            {{ old('province_id') == $p->province_id ? 'selected' : '' }}>
                            {{ $p->province_name }}
                        </option>
                        @endforeach
                        </select>
                    </div>

            <div class="col-md-4">
                <label class="f-label">العنوان</label>
                <input type="text" name="address" class="f-input"
                       value="{{ old('address') }}" placeholder="المدينة، الحي">
            </div>

            <div class="col-md-4">
                <label class="f-label">نوع الزبون <span style="color:var(--rose);">*</span></label>
                <select name="customer_type_id" class="f-select" required>
                    <option value="">اختر النوع</option>
                    @foreach($types as $type)
                        <option value="{{ $type->customer_type_id }}"
                            {{ old('customer_type_id') == $type->customer_type_id ? 'selected':'' }}>
                            {{ $type->type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="f-label">الحالة</label>
                <select name="customer_status_id" class="f-select">
                    <option value="">اختر الحالة</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->customer_status_id }}"
                            {{ old('customer_status_id') == $st->customer_status_id ? 'selected':'' }}>
                            {{ $st->status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="f-label">الصورة الشخصية</label>
                <input type="file" name="upload_file" class="f-input" accept="image/*">
            </div>

        </div>
        <hr style="border-color:var(--cream-2);margin:22px 0;">
        <div class="d-flex gap-2 justify-content-end flex-wrap">
            <button type="button" class="btn btn-ghost"
                    data-bs-toggle="collapse" data-bs-target="#addForm">
                <i class="bi bi-x-lg"></i> إلغاء
            </button>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-floppy"></i> حفظ الزبون
            </button>
        </div>
    </form>
</div></div>
</div>

{{-- SEARCH --}}
<div class="card mb-4 anim-2">
<div class="card-body">
    <form id="searchForm" onsubmit="return false;">
        @csrf
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="f-label">اسم الزبون</label>
                <input type="text" name="name" id="searchName" class="f-input"
                       value="{{ old('name') }}" placeholder="ابحث بالاسم...">
            </div>

            <div class="col-md-3">
                <label class="f-label">نوع الزبون</label>
                <select name="customer_type_id" id="searchType" class="f-select">
                    <option value="">الكل</option>
                    @foreach($types as $type)
                        <option value="{{ $type->customer_type_id }}">{{ $type->type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="f-label">الحالة</label>
                <select name="customer_status_id" id="searchStatus" class="f-select">
                    <option value="">الكل</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->customer_status_id }}">{{ $st->status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-dark btn-full" onclick="doSearch()">
                   <i class="bi bi-search"></i> بحث
                </button>
            </div>

        </div>
    </form>
</div>
</div>

{{-- FILTER TABS --}}
<div class="d-flex align-items-center justify-content-between mb-3 anim-3 flex-wrap gap-2">
    <div class="ftabs">
        <button class="ftab active" onclick="filterRows(this,'all')">
            الكل ({{ $customers->total() }})
        </button>
        @foreach($types as $type)
        <button class="ftab" onclick="filterRows(this,'type-{{ $type->customer_type_id }}')">
            {{ $type->type == 'VIP' ? '⭐ ' : '' }}{{ $type->type }}
        </button>
        @endforeach
        @foreach($statuses as $st)
        <button class="ftab" onclick="filterRows(this,'status-{{ $st->customer_status_id }}')">
            {{ $st->status }}
        </button>
        @endforeach
    </div>
    <span style="font-size:12px;font-weight:700;color:var(--ink-3);background:var(--cream);padding:5px 14px;border-radius:20px;border:1px solid var(--cream-2);">
        إجمالي: {{ $customers->total() }} زبون
    </span>
</div>

{{-- TABLE --}}
<div class="card anim-4">
<div class="card-body" style="padding:0;">
    <div class="table-responsive">
    <table class="dt" id="custTable">
        <thead>
            <tr>
                <th>#</th>
                <th>الزبون</th>
                <th>الرقم الوطني</th>
                <th>الهاتف</th>
                <th>النوع</th>
                <th>الحالة</th>
                <th>موظف التسويق</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody id="custTableBody">
          @include('crm.customers._table_rows', ['customers' => $customers])
        </tbody>
    </table>
    </div>

    {{-- PAGINATION --}}
    <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 24px;border-top:1px solid var(--cream-2);flex-wrap:wrap;gap:8px;">
        <div style="font-size:12px;color:var(--ink-3);">
            عرض {{ $customers->firstItem() }}–{{ $customers->lastItem() }}
            من {{ $customers->total() }} زبون
        </div>
        <div>{{ $customers->withQueryString()->links() }}</div>
    </div>
</div>
</div>

{{-- STATUS MODAL — مدير القسم فقط --}}
@if(session('role') == 'مدير')
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;border:1px solid var(--cream-2);">
            <div class="modal-header" style="border-bottom:1px solid var(--cream-2);padding:20px 24px;">
                <h5 class="modal-title"
                    style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--ink);">
                    تغيير حالة الزبون
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                <div class="modal-body" style="padding:24px;">
                    <p style="font-size:13px;color:var(--ink-3);margin-bottom:16px;">
                        تغيير حالة:
                        <strong id="modalCustName" style="color:var(--ink);"></strong>
                    </p>
                    <label class="f-label">الحالة الجديدة</label>
                    <select name="customer_status_id" class="f-select" required>
                        <option value="">اختر الحالة</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->customer_status_id }}">{{ $st->status }}</option>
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
@endif

@endsection

@push('scripts')
<script>
function doSearch() {
    const name   = document.getElementById('searchName').value;
    const type   = document.getElementById('searchType').value;
    const status = document.getElementById('searchStatus').value;
    const tbody  = document.getElementById('custTableBody');

    tbody.innerHTML = `
        <tr>
            <td colspan="8" style="text-align:center;padding:40px;color:var(--ink-3);">
                <div class="spinner-border spinner-border-sm" style="color:var(--rose);"></div>
                &nbsp; جاري البحث...
            </td>
        </tr>`;

    fetch(`/crm/customers/search/ajax?name=${encodeURIComponent(name)}&customer_type_id=${type}&customer_status_id=${status}`, {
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

// بحث تلقائي عند الكتابة
document.getElementById('searchName').addEventListener('input', function() {
    clearTimeout(this._t);
    this._t = setTimeout(doSearch, 400);
});

// بحث فوري عند تغيير القائمة
document.getElementById('searchType').addEventListener('change', doSearch);
document.getElementById('searchStatus').addEventListener('change', doSearch);

// فلتر التبويبات
function filterRows(el, val) {
    el.closest('.ftabs').querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.cust-row').forEach(function(row) {
        if (val === 'all') { row.style.display = ''; return; }
        var t = row.dataset.type, s = row.dataset.status;
        row.style.display = (t === val || s === val) ? '' : 'none';
    });
}


// فتح Modal تغيير الحالة
function openStatusModal(btn) {
    document.getElementById('modalCustName').textContent = btn.dataset.name;
    document.getElementById('statusForm').action = '/crm/customers/' + btn.dataset.id + '/status';
}
</script>
@endpush
