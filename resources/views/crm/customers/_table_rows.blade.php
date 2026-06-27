@forelse($customers as $c)
<tr class="cust-row"
    data-type="type-{{ $c->customer_type_id }}"
    data-status="status-{{ $c->customer_status_id }}">
    <td data-label="#">{{ $loop->iteration }}</td>
    <td data-label="الزبون">
        <div style="display:flex;align-items:center;gap:10px;">
            @if($c->upload_file)
                <img src="{{ asset('storage/'.$c->upload_file) }}"
                     style="width:38px;height:38px;border-radius:50%;object-fit:cover;">
            @else
                <div style="width:38px;height:38px;border-radius:50%;background:{{ $c->customerType?->type=='VIP' ? 'linear-gradient(135deg,var(--gold),#e8a840)' : 'linear-gradient(135deg,var(--rose),var(--gold))' }};display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">
                    {{ mb_substr($c->firstName, 0, 1) }}
                </div>
            @endif
            <div>
                <a href="{{ route('crm.customers.show', $c->personal_id) }}"
                   style="font-weight:700;font-size:13.5px;color:var(--ink);text-decoration:none;"
                   onmouseover="this.style.color='var(--rose)'"
                   onmouseout="this.style.color='var(--ink)'">
                    {{ $c->firstName }} {{ $c->lastName }}
                </a>
                <div style="font-size:11px;color:var(--ink-3);">{{ $c->email ?? '—' }}</div>
            </div>
        </div>
    </td>
    <td data-label="الرقم الوطني" style="font-size:12px;color:var(--ink-3);font-family:monospace;">
        {{ $c->national_number }}
    </td>
    <td data-label="الهاتف">{{ $c->phone ?? '—' }}</td>
    <td data-label="النوع">
        @if($c->customerType?->type == 'VIP')
            <span class="vip-tag">⭐ VIP</span>
        @else
            <span class="normal-tag">{{ $c->customerType?->type ?? '—' }}</span>
        @endif
    </td>
    <td data-label="الحالة">
        @php $st = $c->customerStatus?->status ?? '—'; @endphp
        @if($st == 'فعّال')
            <span class="badge badge-active">{{ $st }}</span>
        @elseif($st == 'غير فعّال')
            <span class="badge badge-inactive">{{ $st }}</span>
        @else
            <span class="badge badge-pending">{{ $st }}</span>
        @endif
    </td>
    <td data-label="موظف التسويق">
        @if($c->marketingEmployee)
            <span style="font-size:12px;font-weight:600;color:var(--rose);">
                <i class="bi bi-person-badge"></i>
                {{ $c->marketingEmployee->firstName }} {{ $c->marketingEmployee->lastName }}
            </span>
        @else
            <span style="font-size:11px;color:var(--ink-3);">—</span>
        @endif
    </td>
    <td data-label="إجراءات">
        <div style="display:flex;gap:4px;">
            <a href="{{ route('crm.customers.show', $c->personal_id) }}" class="act" title="عرض">
                <i class="bi bi-eye"></i>
            </a>
            @if(session('role') == 'موظف' || session('role') == 'مدير')
            <a href="{{ route('crm.customers.edit', $c->personal_id) }}" class="act" title="تعديل">
                <i class="bi bi-pencil"></i>
            </a>
            @endif
             {{-- حذف — بشرط عدم الارتباط بموظف تسويق --}}

                        <form action="{{ route('crm.customers.delete', $c->personal_id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('تأكيد حذف الزبون؟')">
                            @csrf
                            @method('POST')
                            <button type="submit" class="act del" title="حذف"
                                {{ $c->user_id ? 'disabled style=opacity:.4;cursor:not-allowed;' : '' }}>
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>


        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" style="text-align:center;padding:40px;color:var(--ink-3);">
        <div style="font-size:32px;margin-bottom:8px;">👤</div>
        لا يوجد نتائج مطابقة
    </td>
</tr>
@endforelse
