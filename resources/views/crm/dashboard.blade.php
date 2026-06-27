@extends('layouts.crm')
@section('title','CRM — لوحة التحكم')
@section('page-title','لوحة التحكم')

@section('topbar-action')
<a href="{{ route('crm.customers') }}" class="btn-topbar">
    <i class="bi bi-plus-lg"></i> إضافة زبون
</a>
@endsection

@section('content')



<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6 anim-2">
        <div class="stat-card stat-rose">
            <div class="stat-bg-icon"><i class="bi bi-people"></i></div>
            <div class="stat-label">إجمالي الزبائن</div>
            <div class="stat-val val-rose">{{ $total }}</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 anim-3">
        <div class="stat-card stat-gold">
            <div class="stat-bg-icon"><i class="bi bi-star"></i></div>
            <div class="stat-label">زبائن VIP</div>
            <div class="stat-val val-gold">{{ $vip }}</div>
            <div class="stat-delta delta-neutral">زبون مميز</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 anim-4">
        <div class="stat-card stat-sage">
            <div class="stat-bg-icon"><i class="bi bi-person-check"></i></div>
            <div class="stat-label">زبائن فعّالون</div>
            <div class="stat-val val-sage">{{ $active }}</div>
            <div class="stat-delta delta-up">نشط</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 anim-5">
        <div class="stat-card stat-ink">
            <div class="stat-bg-icon"><i class="bi bi-person-x"></i></div>
            <div class="stat-label">غير فعّالون</div>
            <div class="stat-val val-ink">{{  $inactive }}</div>
            <div class="stat-delta delta-neutral">زبون</div>
        </div>
    </div>
</div>

<div class="row g-4 anim-3">
    <div class="col-lg-4 anim-3">
        <a href="{{ route('crm.customers') }}" style="text-decoration:none;display:block;background:var(--white);border-radius:var(--radius-lg);border:1px solid var(--cream-2);box-shadow:var(--shadow-sm);padding:28px 24px;transition:all .35s;color:inherit;" onmouseenter="this.style.boxShadow='var(--shadow-lg)';this.style.transform='translateY(-5px)';this.style.borderColor='var(--rose-light)'" onmouseleave="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)';this.style.borderColor='var(--cream-2)'">
            <div style="width:54px;height:54px;border-radius:14px;background:var(--rose-mist);display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:16px;">👥</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--ink);margin-bottom:6px;">إدارة الزبائن</div>
            <div style="font-size:13px;color:var(--ink-3);line-height:1.6;margin-bottom:16px;">إضافة وتعديل وعرض بيانات الزبائن</div>
            <div style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--rose);">الدخول <i class="bi bi-arrow-left"></i></div>
        </a>
    </div>
    <div class="col-lg-4 anim-4">
        <a href="{{ route('crm.marketing') }}" style="text-decoration:none;display:block;background:var(--white);border-radius:var(--radius-lg);border:1px solid var(--cream-2);box-shadow:var(--shadow-sm);padding:28px 24px;transition:all .35s;color:inherit;" onmouseenter="this.style.boxShadow='var(--shadow-lg)';this.style.transform='translateY(-5px)';this.style.borderColor='var(--gold-light)'" onmouseleave="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)';this.style.borderColor='var(--cream-2)'">
            <div style="width:54px;height:54px;border-radius:14px;background:var(--gold-mist);display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:16px;">📣</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--ink);margin-bottom:6px;">إدارة التسويق</div>
            <div style="font-size:13px;color:var(--ink-3);line-height:1.6;margin-bottom:16px;">تخصيص موظفين وإرسال عروض لزبائن VIP</div>
            <div style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--gold);">الدخول <i class="bi bi-arrow-left"></i></div>
        </a>
    </div>
    <div class="col-lg-4 anim-5">
        <div style="background:var(--white);border-radius:var(--radius-lg);border:1px solid var(--cream-2);box-shadow:var(--shadow-sm);padding:28px 24px;">
            <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--ink);margin-bottom:16px;">توزيع الزبائن</div>
            @foreach([['label'=>'VIP','count'=>$vip,'pct'=>50,'color'=>'var(--gold)'],['label'=>'عادي','count'=>$total-$vip,'pct'=>100,'color'=>'var(--rose)'],['label'=>'فعّال','count'=>$active,'pct'=>67,'color'=>'var(--sage)'],] as $d)
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
                    <span style="font-size:13px;font-weight:600;color:var(--ink);">{{ $d['label'] }}</span>
                    <span style="font-size:13px;font-weight:700;color:{{ $d['color'] }};">{{ $d['count'] }}</span>
                </div>
                <div style="height:6px;background:var(--cream-2);border-radius:6px;overflow:hidden;">
                    <div style="height:100%;width:{{ $d['pct'] }}%;background:{{ $d['color'] }};border-radius:6px;transition:width 1s ease;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
