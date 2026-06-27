@extends('layouts.crm')
@section('title','CRM — ' . $customer->firstName)
@section('page-title','ملف الزبون')

@section('topbar-action')
<a href="{{ route('crm.customers') }}" class="btn-topbar" style="background:var(--cream);color:var(--ink);border:1px solid var(--cream-2);">
    <i class="bi bi-arrow-right"></i> رجوع
</a>
@endsection

@section('content')

<div class="anim-1" style="background:var(--ink);border-radius:var(--radius-lg);padding:32px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-60px;left:-40px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(181,119,122,.2),transparent 70%);"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
       @if($customer->upload_file)
    <img src="{{ asset('storage/'.$customer->upload_file) }}"
         style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:4px solid rgba(255,255,255,.2);box-shadow:0 8px 24px rgba(181,119,122,.4);">
        @else
         <div style="width:110px;height:110px;border-radius:50%;background:{{ $customer->customer_type=='VIP' ? 'linear-gradient(135deg,var(--gold),#e8a840)' : 'linear-gradient(135deg,var(--rose),var(--gold))' }};display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:44px;font-weight:700;color:white;box-shadow:0 8px 24px rgba(181,119,122,.4);">
        {{ mb_substr($customer->firstName, 0, 1) }}
         </div>
        @endif
         <div style="flex:1;">
            <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:6px;">ملف الزبون</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:600;color:white;line-height:1.2;margin-bottom:6px;">{{ $customer->firstName }} {{ $customer->lastName }}</div>
            <div style="font-size:14px;color:rgba(255,255,255,.5);">{{ $customer->email }} &nbsp;·&nbsp; {{ $customer->phone }}</div>
        </div>
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;">
            @if($customer->customer_type ?? '—' =='VIP')
                <span style="background:rgba(196,151,74,.2);color:#e0c07a;border:1px solid rgba(196,151,74,.3);font-size:11px;font-weight:800;padding:5px 14px;border-radius:20px;letter-spacing:1px;">⭐ VIP</span>
            @else
                <span style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.5);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;">عادي</span>
            @endif
            @if($customer->customer_status ?? '—'=='active')
                <span style="background:rgba(122,158,142,.2);color:#9fd3c0;border:1px solid rgba(122,158,142,.3);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;">● فعّال</span>
            @elseif($customer->customer_status ?? '—'=='inactive')
                <span style="background:rgba(181,119,122,.2);color:#e8a8ab;border:1px solid rgba(181,119,122,.3);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;">● غير فعّال</span>
            @else
                <span style="background:rgba(196,151,74,.2);color:#e0c07a;border:1px solid rgba(196,151,74,.3);font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;">● قيد المراجعة</span>
            @endif
        </div>
    </div>
</div>

<div class="row g-4 anim-2">
    <div class="col-lg-6">
        <div class="card">
        <div class="card-body">
            <div class="f-section">👤 المعلومات الشخصية</div>
            @foreach([
                ['الاسم الكامل', $customer->firstName.' '.$customer->lastName],
                ['رقم الهوية',   $customer->national_number],
                ['تاريخ الميلاد',$customer->birthday],
                ['الجنس',        $customer->gender=='female' ? 'أنثى' : 'ذكر'],
                ['المحافظة',   $customer->province_name ?? '—' ],
                ['العنوان',      $customer->address],
            ] as [$label,$val])
            <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid var(--parchment);">
                <span style="font-size:12px;font-weight:600;color:var(--ink-3);">{{ $label }}</span>
                <span style="font-size:13.5px;font-weight:600;color:var(--ink);">{{ $val }}</span>
            </div>
            @endforeach
        </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
        <div class="card-body">
            <div class="f-section">📞 معلومات التواصل</div>
            <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--parchment);border-radius:10px;margin-bottom:10px;">
                <div style="width:38px;height:38px;background:var(--rose-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">📧</div>
                <div><div style="font-size:11px;color:var(--ink-3);font-weight:600;">البريد الإلكتروني</div><div style="font-size:13.5px;font-weight:600;color:var(--ink);">{{ $customer->email }}</div></div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--parchment);border-radius:10px;">
                <div style="width:38px;height:38px;background:var(--sage-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">📱</div>
                <div><div style="font-size:11px;color:var(--ink-3);font-weight:600;">رقم الهاتف</div><div style="font-size:13.5px;font-weight:600;color:var(--ink);">{{ $customer->phone }}</div></div>
            </div>
        </div>
        </div>

        <div class="card">
        <div class="card-body">
            <div class="f-section">📣 معلومات التسويق</div>
            @if($customer->emp_first ? $customer->emp_first.' '.$customer->emp_last : '—' )
            <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--gold-mist);border-radius:10px;border:1px solid rgba(196,151,74,.2);">
                <div style="width:38px;height:38px;background:var(--gold-mist);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">👤</div>
                <div><div style="font-size:11px;color:var(--ink-3);font-weight:600;">موظف التسويق المخصص</div><div style="font-size:13.5px;font-weight:700;color:var(--gold);">{{ $customer->emp_first ? $customer->emp_first.' '.$customer->emp_last : '—'}}</div></div>
            </div>
            @else
            <div style="text-align:center;padding:20px;color:var(--ink-3);font-size:13px;">
                <div style="font-size:28px;margin-bottom:8px;">—</div>
                لم يتم تخصيص موظف تسويق بعد
            </div>
            @endif
        </div>
        </div>
    </div>
</div>



@endsection
