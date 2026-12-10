@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@use('App\Support\AttendanceDisplay', 'Time')
@php
    $base = $leave ? 'leave-requests' : 'exchange-requests';
    $actions = [
        ...($can_review ? ['approve'=>'Phê duyệt','reject'=>'Từ chối'] : []),
        ...($can_respond ? ['accept'=>'Đồng ý đổi ca','decline'=>'Từ chối đổi ca'] : []),
        ...($can_cancel ? ['cancel'=>'Hủy yêu cầu'] : []),
    ];
    $people = array_column(array_filter([$row['employee'] ?? null, $row['from_employee'] ?? null, $row['to_employee'] ?? null]), 'name', 'id');
@endphp
@section('title', 'Chi tiết yêu cầu')
@section('breadcrumb', $leave ? 'Nghỉ phép' : 'Đổi ca')
@section('hrm')
<section class="card record-card yeu-cau-luong-stack" data-record-content>
    <h1 id="record-title">Chi tiết yêu cầu</h1>
    <p class="muted">Xem lịch làm việc liên quan và lịch sử xử lý.</p>
    <p><x-work-status :status="$row['status']" :labels="Display::REQUEST" /></p>
    <p><strong>{{ $leave ? ($row['employee']['name'] ?? '—') : ($row['from_employee']['name'] ?? '—').' → '.($row['to_employee']['name'] ?? '—') }}</strong> · {{ $row['store_name'] ?? '—' }}</p>
    <p>{{ $row['reason'] }}</p>
    @if($leave)<p>{{ $row['total_days'] }} ngày · {{ Display::date($row['start_date']) }} – {{ Display::date($row['end_date']) }}</p>@endif
    <p class="muted">Gửi lúc {{ Time::timestamp($row['created_at']) }}</p>
    @if($row['decided_at'])<p>{{ $row['reviewer'] ?? '—' }} · {{ Time::timestamp($row['decided_at']) }} · {{ $row['decision_reason'] ?? '—' }}</p>@endif
    @foreach(['Lịch liên quan' => $preview ?: $schedule_history['before'], 'Lịch sau khi duyệt' => $schedule_history['after']] as $label => $items)
        @if($items)
            <section class="yeu-cau-luong-stack">
                <h2>{{ $label }}</h2>
                <div class="record-fields">
                    @foreach($items as $item)
                        <div class="yeu-cau-luong-inset">
                            <p><strong>{{ $people[$item['employee_id']] ?? 'Nhân viên' }} · {{ $item['shift_name'] }}</strong></p>
                            <p>{{ Display::date($item['work_date']) }} · {{ substr($item['start_time'],0,5) }}–{{ substr($item['end_time'],0,5) }}{{ $item['end_time'] < $item['start_time'] ? ' (+1 ngày)' : '' }}</p>
                            @if($item['status'] === 'cancelled')<p class="muted">Lịch đã hủy</p>@endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
    @if($requires_admin)<p class="muted">Yêu cầu cần quản trị viên xử lý.</p>@endif
    @if($legacy_exchange)<p class="yeu-cau-luong-warning">Yêu cầu cũ thiếu thông tin xác nhận lịch. Người gửi có thể hủy và tạo lại yêu cầu để tiếp tục đổi ca.</p>@endif
    @if($audit->isNotEmpty())
        <section class="yeu-cau-luong-stack yeu-cau-luong-divider"><h2>Lịch sử xử lý</h2>
            @foreach($audit as $event)<p>{{ Time::timestamp($event['at']) }} · {{ $event['actor'] ?? '—' }} · {{ Display::REQUEST[$event['status']] ?? '—' }} @if($event['reason']) · {{ $event['reason'] }} @endif</p>@endforeach
        </section>
    @endif
    <x-hrm-errors />
    @if($actions)
        <form action="{{ route($base.'.decide', $row['id']) }}" method="post" class="yeu-cau-luong-stack yeu-cau-luong-divider" data-decision>
            @csrf @method('PATCH')
            <input type="hidden" name="version" value="{{ $version }}">
            <x-hrm-input name="action" label="Quyết định" :options="$actions" placeholder="Chọn thao tác" required />
            <label class="hrm-field"><span>Lý do</span><textarea name="reason" rows="2" maxlength="500">{{ is_string(old('reason')) ? old('reason') : '' }}</textarea></label>
            <div><button class="button button-primary" type="submit">Xác nhận</button></div>
        </form>
    @endif
    <div><a class="button button-outline" href="{{ route($base.'.index') }}" data-record-close>Đóng</a></div>
</section>
@endsection
