@php
    $variant = match($row['status']) {
        'checked_in', 'completed' => 'approved',
        'absent', 'missing_checkout', 'requires_reconciliation' => 'pending',
        default => '',
    };
    $reason = match($row['reconciliation_reason']) {
        'approved_leave_overlap' => 'Giờ chấm công thực tế trùng với thời gian nghỉ phép đã duyệt.',
        'overlapping_intervals' => 'Giờ chấm công thực tế trùng với một lượt chấm công khác.',
        'invalid_chronology' => 'Thứ tự giờ vào và giờ ra cần được xác minh.',
        default => null,
    };
@endphp
<span class="badge {{ $variant }}">{{ \App\Support\AttendanceDisplay::LABELS[$row['status']] }}</span>
@if($reason)<p class="muted wf-small">{{ $reason }}</p>@endif
