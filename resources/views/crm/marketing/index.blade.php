@extends('layouts.crm')
@section('title','CRM — التسويق')
@section('page-title','إدارة التسويق')

@section('content')

<div class="anim-1" style="margin-bottom:24px;">
    <div style="font-family:'Cormorant Garamond',serif;font-size:30px;font-weight:600;color:var(--ink);">
        إدارة <span style="color:var(--gold);">التسويق</span>
    </div>
    <div style="font-size:13px;color:var(--ink-3);margin-top:5px;">
        تخصيص موظفين وإرسال عروض وهدايا لزبائن VIP
    </div>
</div>

<div class="row g-4">

    {{-- تخصيص موظف تسويق --}}
    <div class="col-lg-6 anim-2">
        <div class="card">
        <div class="card-body">
            <div class="f-section">
                <i class="bi bi-person-badge" style="color:var(--rose);"></i>
                تخصيص موظف تسويق لزبون
            </div>
            <form action="{{ route('crm.marketing.assign') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="f-label">اختر الزبون <span style="color:var(--rose);">*</span></label>
                    <select name="personal_id" class="f-select" required>
                        <option value="">— اختر الزبون —</option>
                        @foreach($vipCustomers as $c)
                            <option value="{{ $c->personal_id }}">
                                {{ $c->firstName }} {{ $c->lastName }}
                                ({{ $c->customerType?->type ?? '—' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="f-label">موظف التسويق <span style="color:var(--rose);">*</span></label>
                    <select name="employee_id" class="f-select" required>
                        <option value="">— اختر الموظف —</option>
                        @foreach($marketingEmployees as $emp)
                            <option value="{{ $emp->personal_id }}">
                                {{ $emp->firstName }} {{ $emp->lastName }}
                                — {{ $emp->role?->type ?? '—' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    <i class="bi bi-person-check"></i> تخصيص الموظف
                </button>
            </form>
        </div>
        </div>
    </div>

    {{-- إرسال عروض وهدايا --}}
    <div class="col-lg-6 anim-3">
        <div class="card">
        <div class="card-body">
            <div class="f-section">
                <i class="bi bi-gift" style="color:var(--gold);"></i>
                إضافة عرض وتوزيعه على زبائن VIP
            </div>
            <form action="{{ route('crm.marketing.offer.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="f-label">اسم العرض <span style="color:var(--rose);">*</span></label>
                    <input type="text" name="offer_name" class="f-input"
                           placeholder="مثال: خصم 30% على المجموعة الجديدة" required>
                </div>

                <div class="mb-3">
                    <label class="f-label">تفاصيل العرض</label>
                    <textarea name="offer_details" class="f-textarea" rows="2"
                              placeholder="تفاصيل إضافية عن العرض..."></textarea>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="f-label">تاريخ البداية</label>
                        <input type="date" name="start_date" class="f-input">
                    </div>
                    <div class="col-6">
                        <label class="f-label">تاريخ الانتهاء</label>
                        <input type="date" name="end_date" class="f-input">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="f-label">حالة العرض</label>
                    <select name="status" class="f-select">
                        <option value="نشط">نشط</option>
                        <option value="موقوف">موقوف</option>
                        <option value="منتهي">منتهي</option>
                    </select>
                </div>

                <div style="background:var(--gold-mist);border:1px solid rgba(196,151,74,.2);border-radius:10px;padding:12px 14px;margin-bottom:18px;font-size:12px;color:var(--gold);display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-info-circle-fill"></i>
                    سيتم التوزيع على جميع زبائن <strong>VIP</strong> تلقائياً
                </div>

                <button type="submit" class="btn btn-vip btn-full">
                    <i class="bi bi-send"></i> إضافة وتوزيع على VIP
                </button>
            </form>
        </div>
        </div>
    </div>

    {{-- جدول العروض --}}
    <div class="col-12 anim-4">
        <div class="card">
        <div class="card-body">
            <div class="s-head">
                <div>
                    <div class="s-title">العروض والهدايا</div>
                    <div class="s-sub">{{ $offers->count() }} عرض مسجّل</div>
                </div>
            </div>
            <div class="table-responsive">
            <table class="dt">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم العرض</th>
                        <th>التفاصيل</th>
                        <th>تاريخ البداية</th>
                        <th>تاريخ الانتهاء</th>
                        <th>عدد المستفيدين</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offers as $offer)
                    <tr>
                        <td data-label="#">{{ $loop->iteration }}</td>

                        <td data-label="اسم العرض" style="font-weight:700;color:var(--ink);">
                            {{ $offer->offer_name }}
                        </td>

                        <td data-label="التفاصيل" style="font-size:12px;color:var(--ink-3);max-width:200px;">
                            {{ $offer->offer_details ?? '—' }}
                        </td>

                        <td data-label="تاريخ البداية" style="font-size:12px;color:var(--ink-3);">
                            {{ $offer->start_date ? $offer->start_date->format('Y-m-d') : '—' }}
                        </td>

                        <td data-label="تاريخ الانتهاء" style="font-size:12px;color:var(--ink-3);">
                            {{ $offer->end_date ? $offer->end_date->format('Y-m-d') : '—' }}
                        </td>

                        <td data-label="عدد المستفيدين" style="text-align:center;">
                            <span style="font-weight:700;color:var(--gold);font-size:15px;">
                                {{ $offer->customers_count }}
                            </span>
                            <span style="font-size:11px;color:var(--ink-3);"> زبون</span>
                        </td>

                        <td data-label="الحالة">
                            @if($offer->status == 'نشط')
                                <span class="badge badge-active">{{ $offer->status }}</span>
                            @elseif($offer->status == 'منتهي')
                                <span class="badge badge-inactive">{{ $offer->status }}</span>
                            @else
                                <span class="badge badge-pending">{{ $offer->status ?? '—' }}</span>
                            @endif
                        </td>

                        <td data-label="إجراءات">
                            <form action="{{ route('crm.marketing.offer.delete', $offer->offer_id) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('تأكيد حذف العرض؟')">
                                @csrf
                                <button type="submit" class="act del" title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:32px;color:var(--ink-3);">
                            <div style="font-size:28px;margin-bottom:8px;">🎁</div>
                            لا توجد عروض مسجّلة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
        </div>
    </div>

    {{-- جدول زبائن VIP --}}
    <div class="col-12 anim-5">
        <div class="card">
        <div class="card-body">
            <div class="s-head">
                <div>
                    <div class="s-title">زبائن VIP — توزيع موظفي التسويق</div>
                    <div class="s-sub">{{ $vipCustomers->count() }} زبون VIP</div>
                </div>
            </div>
            <div class="table-responsive">
            <table class="dt">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الزبون</th>
                        <th>الحالة</th>
                        <th>موظف التسويق</th>
                        <th>العروض المستلمة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vipCustomers as $c)
                    <tr>
                        <td data-label="#">{{ $loop->iteration }}</td>

                        <td data-label="الزبون">
                            <div style="display:flex;align-items:center;gap:10px;">
                                @if($c->upload_file)
                                    <img src="{{ asset('storage/'.$c->upload_file) }}"
                                         style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
                                @else
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#e8a840);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:white;">
                                        {{ mb_substr($c->firstName, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('crm.customers.show', $c->personal_id) }}"
                                       style="font-weight:700;font-size:13px;color:var(--ink);text-decoration:none;"
                                       onmouseover="this.style.color='var(--rose)'"
                                       onmouseout="this.style.color='var(--ink)'">
                                        {{ $c->firstName }} {{ $c->lastName }}
                                    </a>
                                    <div style="font-size:11px;color:var(--ink-3);">{{ $c->phone ?? '—' }}</div>
                                </div>
                            </div>
                        </td>

                        <td data-label="الحالة">
                            @php $stLabel = $c->customerStatus?->status ?? '—'; @endphp
                            @if($stLabel == 'فعّال')
                                <span class="badge badge-active">{{ $stLabel }}</span>
                            @elseif($stLabel == 'غير فعّال')
                                <span class="badge badge-inactive">{{ $stLabel }}</span>
                            @else
                                <span class="badge badge-pending">{{ $stLabel }}</span>
                            @endif
                        </td>

                        <td data-label="موظف التسويق">
                            @if($c->marketingEmployee)
                                <span style="font-size:12px;font-weight:600;color:var(--rose);display:flex;align-items:center;gap:4px;">
                                    <i class="bi bi-person-badge"></i>
                                    {{ $c->marketingEmployee->firstName }}
                                    {{ $c->marketingEmployee->lastName }}
                                </span>
                            @else
                                <span style="font-size:11px;color:var(--ink-3);">لم يُخصص بعد</span>
                            @endif
                        </td>

                        <td data-label="العروض المستلمة" style="text-align:center;">
                            <span style="font-weight:700;color:var(--gold);font-size:15px;">
                                {{ $c->offers->count() }}
                            </span>
                            <span style="font-size:11px;color:var(--ink-3);"> عرض</span>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:32px;color:var(--ink-3);">
                            لا يوجد زبائن VIP
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
        </div>
    </div>

</div>
@endsection
