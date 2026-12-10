@extends('layouts.dashboard')
@section('title', 'Tổng quan')
@section('dashboard')
@php
    $management = $data['role'] !== 'employee';
    $total = array_sum(array_column($data['attendance_trend'], 'completed'));
    $onTime = array_sum(array_column($data['attendance_trend'], 'on_time'));
    $max = max(1, ...array_column($data['attendance_trend'], 'completed'));
    $shortDate = fn ($date) => substr($date, 8, 2).'/'.substr($date, 5, 2);
    $statuses = ['pending'=>'Chờ xử lý','accepted'=>'Đồng nghiệp đã đồng ý','approved'=>'Đã duyệt','rejected'=>'Từ chối',
        'declined'=>'Đồng nghiệp từ chối','cancelled'=>'Đã hủy','open'=>'Đang mở','closed'=>'Đã đóng','locked'=>'Đã khóa',
        'confirmed'=>'Đã xác nhận','paid'=>'Đã thanh toán'];
    $period = $data['payroll_period'] ?? null;
    $slip = $data['latest_payslip'] ?? null;
@endphp
<header class="dashboard-hero">
    <div>
        <p class="hero-date"><x-icon name="calendar" />{{ $today }}</p>
        <h1>{{ $management ? 'Tổng quan vận hành' : 'Xin chào, '.$data['name'] }}</h1>
        @if($management)<p>{{ $data['store_name'] ?? 'Tất cả cửa hàng A Choén' }}</p>@endif
    </div>
    <a class="button button-primary" href="{{ route($management ? 'schedules.index' : 'attendance.index') }}">{{ $management ? 'Xem lịch làm việc' : 'Mở chấm công' }} <x-icon name="arrow" /></a>
</header>

@if($management)
    <section class="stat-grid" aria-label="Số liệu tổng quan">
        @foreach([
            ['Nhân viên', $data['employees'], $data['active'].' đang hoạt động', 'users'],
            ['Cửa hàng', $data['stores'], null, 'store'],
            ['Ca hôm nay', $data['schedules'], $data['attendance_completed'].' ca hoàn tất', 'calendar'],
            ['Yêu cầu đang xử lý', $data['leave_pending'] + $data['exchange_pending'], null, 'check'],
        ] as [$label, $value, $caption, $icon])
            <article class="card stat-card">
                <header><h2>{{ $label }}</h2><span><x-icon :name="$icon" /></span></header>
                <strong>{{ $value }}</strong>
                @if($caption)<p>{{ $caption }}</p>@endif
            </article>
        @endforeach
    </section>
@else
    <section class="card current-shift"><span><x-icon name="clock" /></span><div>
        <h2>{{ $current?->shift?->ten ?? 'Ca chấm công' }}</h2>
        <p>{{ $current ? $current->ngay_lam_viec->format('d/m').' · '.$current->store->ten : 'Chưa có ca được phân công.' }}</p>
    </div><a class="button button-outline" href="{{ route('attendance.index') }}">Xem chấm công</a></section>
@endif

@if($data['attendance_reconciliation'] || $data['attendance_missing_checkout'])
    <div class="dashboard-warning"><strong>Chấm công trong 7 ngày</strong> · {{ $data['attendance_reconciliation'] }} ca cần đối soát, {{ $data['attendance_missing_checkout'] }} ca thiếu giờ ra</div>
@endif

<div class="dashboard-grid wide">
    <section class="card dashboard-panel">
        <header><h2>{{ $management ? 'Lịch làm việc 7 ngày tới' : 'Ca làm của tôi' }}</h2><a class="panel-link" href="{{ route('schedules.index') }}">Mở lịch <x-icon name="arrow" /></a></header>
        <div class="panel-body">
            @if($data['upcoming'])
                <ul class="dashboard-list">
                    @foreach($data['upcoming'] as $shift)
                        <li class="shift-row"><span class="shift-date">{{ $shortDate($shift['date']) }}</span><div>
                            <strong>{{ $shift['shift'] }}</strong>@if($shift['employee']) <span class="muted">· {{ $shift['employee'] }}</span>@endif
                            <p>{{ $shift['starts_at'] }}–{{ $shift['ends_at'] }}{{ $shift['overnight'] ? ' (+1 ngày)' : '' }} · {{ $shift['store'] }}</p>
                        </div></li>
                    @endforeach
                </ul>
            @else
                <p class="empty-panel">Chưa có ca được phân công trong 7 ngày tới.</p>
            @endif
        </div>
    </section>
    <section class="card dashboard-panel">
        <header><h2>Chấm công 7 ngày qua</h2><a class="panel-link" href="{{ route('attendance.index') }}">Xem chi tiết <x-icon name="arrow" /></a></header>
        <div class="panel-body">
            <p class="muted"><strong>{{ $total }}</strong> ca hoàn tất · <strong>{{ $onTime }}</strong> vào đúng giờ</p>
            @if($total)
                <ul class="attendance-chart" aria-label="Số ca hoàn tất theo ngày">
                    @foreach($data['attendance_trend'] as $day)
                        <li aria-label="{{ $shortDate($day['date']) }}: {{ $day['completed'] }} ca, {{ $day['on_time'] }} vào đúng giờ">
                            <div aria-hidden="true"><span style="height: {{ $day['completed'] / $max * 100 }}%"></span></div>{{ $shortDate($day['date']) }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="empty-panel trend-empty">Chưa có ca chấm công hoàn tất trong khoảng thời gian này.</p>
            @endif
        </div>
    </section>
</div>
<div class="dashboard-grid">
    <section class="card dashboard-panel">
        <header><h2>Yêu cầu gần đây</h2></header>
        <div class="panel-body">
            <div class="request-counts">
                <a class="button button-outline" href="{{ route('leave-requests.index') }}">Nghỉ phép <span class="badge">{{ $data['leave_pending'] }}</span></a>
                <a class="button button-outline" href="{{ route('exchange-requests.index') }}">Đổi ca <span class="badge">{{ $data['exchange_pending'] }}</span></a>
            </div>
            @if($data['recent_requests']->isNotEmpty())
                <ul class="dashboard-list">
                    @foreach($data['recent_requests'] as $item)
                        <li class="request-row"><span>{{ $item['kind'] === 'leave' ? 'Nghỉ phép' : 'Đổi ca' }} <span class="muted">· {{ \Carbon\CarbonImmutable::parse($item['updated_at'])->setTimezone(config('attendance.timezone'))->format('d/m') }}</span></span>
                            <span class="badge {{ in_array($item['status'], ['approved','pending'], true) ? $item['status'] : '' }}">{{ $statuses[$item['status']] ?? $item['status'] }}</span></li>
                    @endforeach
                </ul>
            @else
                <p class="muted">Chưa có yêu cầu nghỉ phép hoặc đổi ca.</p>
            @endif
        </div>
    </section>
    <section class="card dashboard-panel">
        @if($data['role'] === 'manager')
            <header><h2>Báo cáo vận hành</h2></header>
            <div class="panel-body"><p class="muted">Xem ca làm, chấm công và nghỉ phép tại cửa hàng của bạn.</p><a class="panel-link" href="{{ route('reports.index') }}">Mở báo cáo <x-icon name="arrow" /></a></div>
        @else
            <header><h2>{{ $management ? 'Kỳ lương gần nhất' : 'Bảng lương của tôi' }}</h2><a class="panel-link" href="{{ route('payroll.index') }}">Mở bảng lương <x-icon name="arrow" /></a></header>
            <div class="panel-body">
                @if($period || $slip)
                    <div class="payroll-summary">@if($slip)<x-icon name="card" />@endif {{ ($period ?? $slip)['name'] }} <span class="badge">{{ $statuses[($period ?? $slip)['status']] }}</span></div>
                    @if($period)<div class="payroll-summary"><span class="badge pending">{{ $period['draft'] }} nháp</span><span class="badge info">{{ $period['confirmed'] }} đã xác nhận</span><span class="badge approved">{{ $period['paid'] }} đã thanh toán</span></div>@endif
                @else
                    <p class="muted">{{ $management ? 'Chưa tạo kỳ lương.' : 'Chưa có bảng lương đã xác nhận.' }}</p>
                @endif
            </div>
        @endif
    </section>
</div>
@endsection
