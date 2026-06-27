@extends('layouts.HRapp')

@section('title', 'MAISON HR — ' . $employee->firstName . ' '. $employee->lastName)
@section('page-title', 'ملف الموظف')

@section('topbar-action')
<a href="{{ route('hr.employees') }}" class="btn-add" style="background:var(--cream);color:var(--ink);border:1px solid var(--cream-2);box-shadow:none;">
    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
        <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
    </svg>
    <span class="d-none d-sm-inline">رجوع</span>
</a>
@endsection

@section('content')

{{-- PROFILE HEADER --}}
<div class="anim-1" style="background:var(--ink);border-radius:var(--radius-lg);padding:32px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-60px;left:-40px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(181,119,122,0.2),transparent 70%);"></div>
    <div style="position:absolute;bottom:-50px;left:120px;width:160px;height:160px;border-radius:50%;background:radial-gradient(circle,rgba(196,151,74,0.12),transparent 70%);"></div>

    <div style="position:relative;z-index:1;display:flex;align-items:center;gap:24px;flex-wrap:wrap;">

        {{-- AVATAR --}}
        <div class="emp-cell">
          @if($employee->upload_file)
           <img src="{{ asset('storage/'.$employee->upload_file) }}"
              style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--rose),var(--gold));display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:32px;font-weight:700;color:white;flex-shrink:0;box-shadow:0 8px 24px rgba(181,119,122,0.4);">
            @else
              <div class="emp-avatar">{{ mb_substr($employee->firstName, 0, 1) }}</div>
             @endif
        </div>

        {{-- INFO --}}
        <div style="flex:1;min-width:200px;">
            <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:6px;">ملف الموظف</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:600;color:white;line-height:1.2;margin-bottom:6px;">
                {{$employee->firstName.' '.$employee->lastName }}
            </div>
            <div style="font-size:14px;color:rgba(255,255,255,0.5);">{{ $employee->role_type ?? '—' }} &nbsp;·&nbsp; {{ $employee->department_name ?? '—'  }}</div>
        </div>

        {{-- STATUS + ACTIONS --}}
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:12px;">
            @if( $employee->employee_status ?? '—'  == 'موظف حالي')
                <span style="background:rgba(122,158,142,0.2);color:#9fd3c0;border:1px solid rgba(122,158,142,0.3);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;letter-spacing:0.5px;">● {{ $employee->employee_status ?? '—' }}</span>
            @elseif( $employee->employee_status ?? '—' == 'مستقيل')
                <span style="background:rgba(181,119,122,0.2);color:#e8a8ab;border:1px solid rgba(181,119,122,0.3);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;letter-spacing:0.5px;">● {{ $employee->employee_status ?? '—' }}</span>
            @else
                <span style="background:rgba(196,151,74,0.2);color:#e0c07a;border:1px solid rgba(196,151,74,0.3);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;letter-spacing:0.5px;">● {{ $employee->employee_status ?? '—' }}</span>
            @endif
            <div style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:var(--rose-light);">
                {{ number_format($employee->salary) }} <span style="font-size:13px;font-weight:400;color:rgba(255,255,255,0.3);">ل.س / شهر</span>
            </div>
        </div>

    </div>
</div>

{{-- DETAILS GRID --}}
<div class="row g-4 anim-3">

    {{-- PERSONAL INFO --}}
    <div class="col-lg-6">
        <div style="background:var(--white);border:1px solid var(--cream-2);border-radius:var(--radius);box-shadow:var(--shadow-sm);">
            <div style="padding:20px 24px;border-bottom:1px solid var(--cream-2);display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;background:var(--rose-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">👤</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:600;color:var(--ink);">المعلومات الشخصية</div>
            </div>
            <div style="padding:20px 24px;">
                @foreach([
                    ['label' => 'الاسم الكامل',    'value' => $employee->firstName.' '.$employee->lastName],
                    ['label' => 'اسم الأب',         'value' => $employee->father],
                    ['label' => 'اسم الأم',         'value' => $employee->mother],
                    ['label' => 'تاريخ الميلاد',    'value' => $employee->birthday],
                    ['label' => 'الجنس',            'value' => $employee->gender == 'female' ? 'أنثى' : 'ذكر'],
                    ['label' => 'الرقم الوطني',     'value' => $employee->national_number],
                    ['label' => 'المحافظة',          'value' => $employee->province_name ?? '—'],
                    ['label' => 'العنوان',          'value' => $employee->address],
                ] as $item)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid var(--parchment);">
                    <span style="font-size:12px;font-weight:600;color:var(--ink-3);letter-spacing:0.3px;">{{ $item['label'] }}</span>
                    <span style="font-size:13.5px;font-weight:600;color:var(--ink);text-align:left;">{{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- WORK INFO --}}
    <div class="col-lg-6">
        <div style="background:var(--white);border:1px solid var(--cream-2);border-radius:var(--radius);box-shadow:var(--shadow-sm);margin-bottom:20px;">
            <div style="padding:20px 24px;border-bottom:1px solid var(--cream-2);display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;background:var(--gold-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">💼</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:600;color:var(--ink);">المعلومات الوظيفية</div>
            </div>
            <div style="padding:20px 24px;">
                @foreach([
                    ['label' => 'القسم',            'value' => $employee->department_name ?? '—'],
                    ['label' => 'المنصب',           'value' => $employee->role_type ?? '—'],
                    ['label' => 'الراتب الأساسي',   'value' => number_format($employee->salary).' ل.س'],
                    ['label' => 'الحالة',           'value' => $employee->employee_status ?? '—'],
                ] as $item)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid var(--parchment);">
                    <span style="font-size:12px;font-weight:600;color:var(--ink-3);letter-spacing:0.3px;">{{ $item['label'] }}</span>
                    <span style="font-size:13.5px;font-weight:600;color:var(--ink);">{{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CONTACT --}}
        <div style="background:var(--white);border:1px solid var(--cream-2);border-radius:var(--radius);box-shadow:var(--shadow-sm);">
            <div style="padding:20px 24px;border-bottom:1px solid var(--cream-2);display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;background:var(--sage-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">📞</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:600;color:var(--ink);">معلومات التواصل</div>
            </div>
            <div style="padding:20px 24px;">
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--parchment);border-radius:10px;margin-bottom:10px;">
                    <div style="width:38px;height:38px;background:var(--rose-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">📧</div>
                    <div>
                        <div style="font-size:11px;color:var(--ink-3);font-weight:600;">البريد الإلكتروني</div>
                        <div style="font-size:13.5px;font-weight:600;color:var(--ink);">{{ $employee->email }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--parchment);border-radius:10px;">
                    <div style="width:38px;height:38px;background:var(--sage-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">📱</div>
                    <div>
                        <div style="font-size:11px;color:var(--ink-3);font-weight:600;">رقم الهاتف</div>
                        <div style="font-size:13.5px;font-weight:600;color:var(--ink);">{{ $employee->phone}}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ACTION BUTTONS --}}
{{-- <div class="d-flex gap-3 mt-4 flex-wrap anim-4">
    <form action="{{ route('hr.employees.status', $employee->id) }}" method="POST">
        @csrf<input type="hidden" name="id" value="{{ $employee->id}}">
        <button type="submit" class="btn btn-ghost">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            تغيير الحالة
        </button>
    </form>
    <form action="{{ route('hr.employees.update', $employee->id) }}" method="POST">
        @csrf<input type="hidden" name="id" value="{{ $employee->id }}">
        <button type="submit" class="btn btn-dark">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            تعديل البيانات
        </button>
    </form>
    <form action="{{ route('hr.employees.delete', $employee->id) }}" method="DELETE" onsubmit="return confirm('هل أنت متأكد من حذف هذا الموظف؟')">
        @csrf<input type="hidden" name="id" value="{{ $employee->id }}">
        <button type="submit" class="btn" style="background:var(--rose-mist);color:#8b2a2a;border:1px solid rgba(181,119,122,0.3);">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
            حذف الموظف
        </button>
    </form>
</div> --}}

@endsection
