@forelse($employees as $emp)
<tr data-status="{{ $emp->employee_status_id }}">

    <td data-label="#">{{ $loop->iteration }}</td>

    <td data-label="الموظف">
        <div class="emp-cell">
            @if($emp->upload_file)
                <img src="{{ asset('storage/'.$emp->upload_file) }}"
                     style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            @else
                <div class="emp-avatar">{{ mb_substr($emp->firstName, 0, 1) }}</div>
            @endif
            <div>
                <div class="emp-name">
                    <a href="{{ route('hr.employees.show', $emp->personal_id) }}"
                       style="color:var(--ink);text-decoration:none;"
                       onmouseover="this.style.color='var(--rose)'"
                       onmouseout="this.style.color='var(--ink)'">
                        {{ $emp->firstName }} {{ $emp->lastName }}
                    </a>
                </div>
                <div class="emp-id">{{ $emp->email ?? '—' }}</div>
            </div>
        </div>
    </td>

    <td data-label="الرقم الوطني"
        style="font-size:12px;color:var(--ink-3);font-family:monospace;">
        {{ $emp->national_number }}
    </td>

    <td data-label="القسم">
        <span class="badge-dept">{{ $emp->department->department_name ?? '—' }}</span>
    </td>

    <td data-label="المنصب" style="font-size:13px;">
        {{ $emp->role->type ?? '—' }}
    </td>

    <td data-label="الراتب" style="font-weight:700;color:var(--rose);">
        {{ $emp->salary ? number_format($emp->salary).' ل.س' : '—' }}
    </td>

    <td data-label="الحالة">
        @php $st = $emp->employeeStatus->status ?? '—'; @endphp
        @if($st == 'موظف حالي')
            <span class="badge badge-active">{{ $st }}</span>
        @elseif(in_array($st, ['مستقيل','مقال','موقوف']))
            <span class="badge badge-inactive">{{ $st }}</span>
        @else
            <span class="badge badge-pending">{{ $st }}</span>
        @endif
    </td>

    <td data-label="إجراءات">
        <div class="d-flex gap-1">
            <a href="{{ route('hr.employees.show', $emp->personal_id) }}"
               class="act-btn" title="عرض">
                <i class="bi bi-eye"></i>
            </a>
            @if(session('role') == 'موظف' )
            <a href="{{ route('hr.employees.edit', $emp->personal_id) }}"
               class="act-btn" title="تعديل">
                <i class="bi bi-pencil"></i>
            </a>
            @endif
            @if(session('role') == 'مدير')
            <button type="button" class="act-btn" title="تغيير الحالة"
                    data-bs-toggle="modal"
                    data-bs-target="#statusModal"
                    data-id="{{ $emp->personal_id }}"
                    data-name="{{ $emp->firstName }} {{ $emp->lastName }}"
                    onclick="openStatusModal(this)">
                <i class="bi bi-toggle-on"></i>
            </button>
             @endif
            <form action="{{ route('hr.employees.delete', $emp->personal_id) }}"
                  method="POST" style="display:inline;"
                  onsubmit="return confirm('هل أنت متأكد؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="act-btn del" title="حذف">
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
        لا يوجد موظفون مطابقون
    </td>
</tr>
@endforelse
