@extends('layouts.crm')

@section('title', 'تعديل بيانات الزبون')
@section('page-title', 'تعديل الزبون')

@section('topbar-action')
<a href="{{ route('crm.customers') }}"
   class="btn-topbar" style="background:var(--cream);color:var(--ink);border:1px solid var(--cream-2);">
    <i class="bi bi-arrow-right"></i>
    <span class="d-none d-sm-inline">رجوع</span>
</a>
@endsection

@section('content')

{{-- HEADER --}}
<div class="anim-1" style="background:var(--ink);border-radius:20px;padding:28px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-60px;left:-40px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(181,119,122,.2),transparent 70%);"></div>
    <div style="position:absolute;bottom:-40px;left:120px;width:150px;height:150px;border-radius:50%;background:radial-gradient(circle,rgba(196,151,74,.12),transparent 70%);"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">

        {{-- Avatar --}}
        @if($customer->upload_file)
            <img src="{{ asset('storage/'.$customer->upload_file) }}"
                 style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.2);flex-shrink:0;">
        @else
            <div style="width:64px;height:64px;border-radius:50%;background:{{ $customer->customerType?->type=='VIP' ? 'linear-gradient(135deg,var(--gold),#e8a840)' : 'linear-gradient(135deg,var(--rose),var(--gold))' }};display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:white;flex-shrink:0;">
                {{ mb_substr($customer->firstName, 0, 1) }}
            </div>
        @endif

        <div>
            <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:5px;">تعديل بيانات الزبون</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:600;color:white;margin-bottom:4px;">
                {{ $customer->firstName }} {{ $customer->lastName }}
            </div>
            <div style="font-size:13px;color:rgba(255,255,255,.4);">
                {{ $customer->customerType?->type ?? '—' }}
                &nbsp;·&nbsp;
                {{ $customer->customerStatus?->status ?? '—' }}
            </div>
        </div>

    </div>
</div>

{{-- FORM --}}
<form action="{{ route('crm.customers.update', $customer->personal_id) }}"
      method="POST" enctype="multipart/form-data">
    @csrf

    {{-- المعلومات الشخصية --}}
    <div class="card mb-4 anim-2">
    <div class="card-body">
        <div class="f-section">
            <i class="bi bi-person" style="color:var(--rose);"></i>
            المعلومات الشخصية
        </div>
        <div class="row g-3">

            <div class="col-md-6 col-lg-4">
                <label class="f-label">الاسم الأول <span style="color:var(--rose);">*</span></label>
                <input type="text" name="firstName" class="f-input"
                       value="{{ old('firstName', $customer->firstName) }}" required>
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">الاسم الأخير <span style="color:var(--rose);">*</span></label>
                <input type="text" name="lastName" class="f-input"
                       value="{{ old('lastName', $customer->lastName) }}" required>
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">اسم الأب <span style="color:var(--rose);">*</span></label>
                <input type="text" name="father" class="f-input"
                       value="{{ old('father', $customer->father) }}" required>
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">اسم الأم</label>
                <input type="text" name="mother" class="f-input"
                       value="{{ old('mother', $customer->mother) }}">
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">تاريخ الميلاد</label>
                <input type="date" name="birthday" class="f-input"
                 max="{{ now()->subYears(18)->format('Y-m-d') }}"
                       value="{{ old('birthday', $customer->birthday) }}">
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">الجنس</label>
                <select name="gender" class="f-select">
                    <option value="">اختر</option>
                    <option value="ذكر"  {{ old('gender', $customer->gender) == 'ذكر'  ? 'selected' : '' }}>ذكر</option>
                    <option value="أنثى" {{ old('gender', $customer->gender) == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                </select>
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">الرقم الوطني <span style="color:var(--rose);">*</span></label>
                <input type="number" name="national_number" class="f-input"
                       value="{{ old('national_number', $customer->national_number) }}" required>
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">الهاتف</label>
                <input type="tel" name="phone" class="f-input"
                       value="{{ old('phone', $customer->phone) }}" placeholder="09xxxxxxxx">
            </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="f-input"
                       value="{{ old('email', $customer->email) }}" placeholder="email@example.com">
            </div>


                    <div class="col-md-4">
                        <label class="f-label">المحافظة</label>
                        <select name="province_id" class="f-select">
                        <option value="{{ $customer->province->province_name}}">اختر المحافظة</option>
                        @foreach($provinces as $p)
                        <option value="{{ $p->province_id }}"
                            {{ old('province_id',$p->province_id) == $p->province_id ? 'selected' : '' }}>
                            {{ $p->province_name }}
                        </option>
                        @endforeach
                        </select>
                    </div>

            <div class="col-md-6 col-lg-4">
                <label class="f-label">العنوان</label>
                <input type="text" name="address" class="f-input"
                       value="{{ old('address', $customer->address) }}" placeholder="المدينة، الحي">
            </div>

        </div>
    </div>
    </div>

    {{-- معلومات الزبون --}}
    <div class="card mb-4 anim-3">
    <div class="card-body">
        <div class="f-section">
            <i class="bi bi-person-badge" style="color:var(--gold);"></i>
            معلومات الزبون
        </div>
        <div class="row g-3">

            <div class="col-md-6">
                <label class="f-label">نوع الزبون <span style="color:var(--rose);">*</span></label>
                <select name="customer_type_id" class="f-select" required>
                    <option value="">اختر النوع</option>
                    @foreach($types as $type)
                        <option value="{{ $type->customer_type_id }}"
                            {{ old('customer_type_id', $customer->customer_type_id) == $type->customer_type_id ? 'selected' : '' }}>
                            {{ $type->type }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- تغيير الحالة — مدير القسم فقط --}}
            @if(session('role') == 'مدير')
            <div class="col-md-6">
                <label class="f-label">حالة الزبون</label>
                <select name="customer_status_id" class="f-select">
                    <option value="">اختر الحالة</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->customer_status_id }}"
                            {{ old('customer_status_id', $customer->customer_status_id) == $st->customer_status_id ? 'selected' : '' }}>
                            {{ $st->status }}
                        </option>
                    @endforeach
                </select>
            </div>
            @else
            <div class="col-md-6">
                <label class="f-label">حالة الزبون</label>
                <div style="background:var(--parchment);border:1.5px solid var(--cream-2);border-radius:8px;padding:10px 14px;font-size:13.5px;color:var(--ink-3);">
                    {{ $customer->customerStatus?->status ?? '—' }}
                    <span style="font-size:11px;color:var(--ink-3);margin-right:6px;">(تغيير الحالة خاص بمدير القسم)</span>
                </div>
            </div>
            @endif

        </div>
    </div>
    </div>

    {{-- الصورة الشخصية --}}
    <div class="card mb-4 anim-4">
    <div class="card-body">
        <div class="f-section">
            <i class="bi bi-image" style="color:var(--sage);"></i>
            الصورة الشخصية
        </div>
        <div class="row g-3 align-items-center">

            <div class="col-md-3 text-center">
                @if($customer->upload_file)
                    <img src="{{ asset('storage/'.$customer->upload_file) }}"
                         style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid var(--cream-2);box-shadow:0 2px 12px rgba(26,23,20,.08);">
                    <div style="font-size:11px;color:var(--ink-3);margin-top:8px;">الصورة الحالية</div>
                @else
                    <div style="width:90px;height:90px;border-radius:50%;background:{{ $customer->customerType?->type=='VIP' ? 'linear-gradient(135deg,var(--gold),#e8a840)' : 'linear-gradient(135deg,var(--rose),var(--gold))' }};display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:white;margin:0 auto;">
                        {{ mb_substr($customer->firstName, 0, 1) }}
                    </div>
                    <div style="font-size:11px;color:var(--ink-3);margin-top:8px;">لا توجد صورة</div>
                @endif
            </div>

            <div class="col-md-9">
                <label class="f-label">رفع صورة جديدة</label>
                <input type="file" name="upload_file" class="f-input" accept="image/*">
                <div style="font-size:11px;color:var(--ink-3);margin-top:6px;">
                    اترك الحقل فارغاً للإبقاء على الصورة الحالية · JPG, PNG بحد أقصى 2MB
                </div>
            </div>

        </div>
    </div>
    </div>

    {{-- أزرار الحفظ --}}
    <div class="d-flex gap-3 justify-content-end flex-wrap anim-5">
        <a href="{{ route('crm.customers') }}" class="btn btn-ghost">
            <i class="bi bi-x-lg"></i> إلغاء
        </a>
        <a href="{{ route('crm.customers.show', $customer->personal_id) }}" class="btn btn-ghost">
            <i class="bi bi-eye"></i> عرض الملف
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-floppy"></i> حفظ التعديلات
        </button>
    </div>

</form>

@endsection
