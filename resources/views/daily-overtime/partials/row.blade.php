@php
    $locked = $record->status === 'applied';
    $canEdit = !$locked && ($record->status === 'pending' || ($canEditApproved ?? false));
    $canCancel = !$locked && $record->status !== 'cancelled' && ($record->status === 'pending' || ($canEditApproved ?? false));
@endphp
<tr class="{{ $record->status === 'cancelled' ? 'table-danger' : '' }}">
    <td>
        <strong>{{ $record->employee->name }}</strong>
        <div class="dot-muted">{{ $record->employee->job_number }}</div>
    </td>
    <td>{{ number_format($record->regularHoursValue() + $record->specialHoursValue(), 2) }}</td>
    <td>{{ $record->specialHoursValue() > 0 ? '×' . rtrim(rtrim(number_format((float) $record->rate_multiplier, 2), '0'), '.') : ($record->regularHoursValue() > 0 ? '×1' : '—') }}</td>
    <td>{{ number_format($record->regularHoursValue() + $record->specialHoursValue(), 2) }}</td>
    <td><span class="dot-badge {{ $record->status }}">{{ $record->statusLabel() }}</span></td>
    <td>
        <a href="{{ asset('storage/'.$record->approval_document) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-file-image"></i>
        </a>
    </td>
    <td class="small">{{ $record->creator->name ?? '—' }}</td>
    <td class="text-nowrap no-export">
        @if($canEdit)
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="openDotEdit({{ $record->id }}, {{ $record->regularHoursValue() }}, {{ $record->specialHoursValue() }}, {{ (float) $record->rate_multiplier }}, {{ json_encode($record->notes) }})">
                تعديل
            </button>
        @endif
        @if($canCancel)
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="cancelDot({{ $record->id }})">إلغاء</button>
        @endif
    </td>
</tr>
