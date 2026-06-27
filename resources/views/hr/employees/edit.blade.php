@extends('layouts.HRapp')

@section('title', 'تعديل بيانات الموظف')
@section('page-title', 'تعديل الموظف')

@section('topbar-action')
<a href="{{ route('hr.employees') }}"
   class="btn-add" style="background:var(--cream);color:var(--ink);border:1px solid var(--cream-2);box-shadow:none;">
    <i class="bi bi-arrow-right"></i>
    <span class="d-none d-sm-inline">رجوع</span>
</a>
@endsection

@section('content')

{{-- HEADER --}}
<div class="anim-1" style="background:var(--ink);border-radius:var(--radius-lg);padding:28px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-60px;left:-40px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(181,119,122,.2),transparent 70%);"></div>
    <div style="position:absolute;bottom:-40px;left:120px;width:150px;height:150px;border-radius:50%;background:radial-gradient(circle,rgba(196,151,74,.12),transparent 70%);"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--rose),var(--gold));display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:white;flex-shrink:0;">
            {{ mb_substr($employee->firstName, 0, 1) }}
        </div>
        <div>
            <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:5px;">تعديل بيانات</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:600;color:white;">
                {{ $employee->firstName }} {{ $employee->lastName }}
            </div>
            <div style="font-size:13px;color:rgba(255,255,255,.4);margin-top:3px;">
                {{ $employee->role->type ?? '—' }} &nbsp;·&nbsp; {{ $employee->department->department_name ?? '—' }}
            </div>
        </div>
    </div>
</div>

{{-- FORM --}}
<form action="{{ route('hr.employees.update', $employee->personal_id) }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('POST')

    {{-- المعلومات الشخصية --}}
    <div class="card mb-4 anim-2">
        <div class="card-body">
            <div class="form-section-title">
                <i class="bi bi-person" style="color:var(--rose);"></i>
                المعلومات الشخصية
            </div>
            <div class="row g-3">

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الاسم الأول <span style="color:var(--rose);">*</span></label>
                    <input type="text" name="firstName" class="form-input"
                           value="{{ old('firstName', $employee->firstName) }}" required>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الاسم الأخير <span style="color:var(--rose);">*</span></label>
                    <input type="text" name="lastName" class="form-input"
                           value="{{ old('lastName', $employee->lastName) }}" required>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">اسم الأب <span style="color:var(--rose);">*</span></label>
                    <input type="text" name="father" class="form-input"
                           value="{{ old('father', $employee->father) }}" required>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">اسم الأم</label>
                    <input type="text" name="mother" class="form-input"
                           value="{{ old('mother', $employee->mother) }}">
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">تاريخ الميلاد</label>
                    <input type="date" name="birthday" class="form-input"
                             min="{{ now()->subYears(60)->format('Y-m-d') }}"
                             max="{{ now()->subYears(18)->format('Y-m-d') }}"
                           value="{{ old('birthday', $employee->birthday) }}">
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الجنس</label>
                    <select name="gender" class="form-select">
                        <option value="">اختر</option>
                        <option value="ذكر"  {{ old('gender', $employee->gender) == 'ذكر'  ? 'selected' : '' }}>ذكر</option>
                        <option value="أنثى" {{ old('gender', $employee->gender) == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                    </select>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الرقم الوطني <span style="color:var(--rose);">*</span></label>
                    <input type="number" name="national_number" class="form-input"
                           value="{{ old('national_number', $employee->national_number) }}" required>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الهاتف</label>
                    <input type="tel" name="phone" class="form-input"
                           value="{{ old('phone', $employee->phone) }}" placeholder="+963 9X XXX XXXX">
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-input"
                           value="{{ old('email', $employee->email) }}">
                </div>


                    <div class="col-md-4">
                        <label class="f-label">المحافظة</label>
                        <select name="province_id" class="form-select">
                        <option value="{{ $employee->province->province_name}}>اختر المحافظة</option>
                        @foreach($provinces as $p)
                        <option value="{{ $p->province_id }}"
                            {{ old('province_id',$p->province_id) == $p->province_id ? 'selected' : '' }}>
                            {{ $p->province_name }}
                        </option>
                        @endforeach
                        </select>
                    </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">العنوان</label>
                    <input type="text" name="address" class="form-input"
                           value="{{ old('address', $employee->address) }}" placeholder="المدينة، الحي">
                </div>

            </div>
        </div>
    </div>

    {{-- المعلومات الوظيفية --}}
    <div class="card mb-4 anim-3">
        <div class="card-body">
            <div class="form-section-title">
                <i class="bi bi-briefcase" style="color:var(--gold);"></i>
                المعلومات الوظيفية
            </div>
            <div class="row g-3">

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">القسم <span style="color:var(--rose);">*</span></label>
                    <select name="department_id" class="form-select" required>
                        <option value="">اختر القسم</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}"
                                {{ old('department_id', $employee->department_id) == $dept->department_id ? 'selected' : '' }}>
                                {{ $dept->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">المنصب <span style="color:var(--rose);">*</span></label>
                    <select name="role_id" class="form-select" required>
                        <option value="">اختر المنصب</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->role_id }}"
                                {{ old('role_id', $employee->role_id) == $role->role_id ? 'selected' : '' }}>
                                {{ $role->type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الراتب (ل.س)</label>
                    <input type="number" name="salary" class="form-input"
                           value="{{ old('salary', $employee->salary) }}" placeholder="0">
                </div>
                @if(session('role') == 'مدير')
                <div class="col-md-6 col-lg-4">
                    <label class="form-label">الحالة الوظيفية</label>
                    <select name="employee_status_id" class="form-select">
                        <option value="">اختر الحالة</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->employee_status_id }}"
                                {{ old('employee_status_id', $employee->employee_status_id) == $st->employee_status_id ? 'selected' : '' }}>
                                {{ $st->status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                 @endif

            </div>
        </div>
    </div>

    {{-- الصورة الشخصية --}}
    <div class="card mb-4 anim-4">
        <div class="card-body">
            <div class="form-section-title">
                <i class="bi bi-image" style="color:var(--sage);"></i>
                الصورة الشخصية
            </div>
            <div class="row g-3 align-items-center">

                {{-- الصورة الحالية --}}
                <div class="col-md-3 text-center">
                    @if($employee->upload_file)
                        <img src="{{ asset('storage/'.$employee->upload_file) }}"
                             style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid var(--cream-2);box-shadow:var(--shadow-sm);">
                        <div style="font-size:11px;color:var(--ink-3);margin-top:8px;">الصورة الحالية</div>
                    @else
                        <div style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--rose),var(--gold));display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:white;margin:0 auto;">
                            {{ mb_substr($employee->firstName, 0, 1) }}
                        </div>
                        <div style="font-size:11px;color:var(--ink-3);margin-top:8px;">لا توجد صورة</div>
                    @endif
                </div>

                <div class="col-md-9">
                    <label class="form-label">رفع صورة جديدة</label>
                    <input type="file" name="upload_file" class="form-input" accept="image/*">
                    <div style="font-size:11px;color:var(--ink-3);margin-top:6px;">
                        اترك الحقل فارغاً للإبقاء على الصورة الحالية · JPG, PNG بحد أقصى 2MB
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- BUTTONS --}}
    <div class="d-flex gap-3 justify-content-end flex-wrap anim-5">
        <a href="{{ route('hr.employees') }}" class="btn btn-ghost">
            <i class="bi bi-x-lg"></i> إلغاء
        </a>
        <a href="{{ route('hr.employees.show', $employee->personal_id) }}" class="btn btn-ghost">
            <i class="bi bi-eye"></i> عرض الملف
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-floppy"></i> حفظ التعديلات
        </button>
    </div>

</form>

@endsection
