@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@php
    $coordinates = ['scheduled' => [], 'completed' => [], 'on_time' => []];
    $max = max(1, ...array_column($series,'scheduled'));
    $last = max(1, count($series)-1);
    foreach ($series as $index => $day) {
        foreach (array_keys($coordinates) as $measure) {
            $coordinates[$measure][] = (52 + 820 * $index / $last).','. (205 - 185 * $day[$measure] / $max);
        }
    }
    $moneyMax = $payroll ? max(1, (float)$payroll['paid'], (float)$payroll['confirmed']) : 1;
@endphp
@section('title', 'Báo cáo và thống kê')
@section('breadcrumb', 'Báo cáo')
@section('hrm')
<x-hrm-header title="Báo cáo và thống kê" />
<x-hrm-errors />
<form method="get" action="{{ route('reports.index') }}" class="report-filters">
    <x-hrm-input name="start_date" label="Từ ngày" type="date" :value="$range['start_date']" required />
    <x-hrm-input name="end_date" label="Đến ngày" type="date" :value="$range['end_date']" required />
    @if($stores->isNotEmpty())<x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name','id')" :value="$range['store_id'] ?? null" placeholder="Tất cả cửa hàng" />@endif
    <button class="button button-primary" type="submit">Lọc báo cáo</button>
</form>
<div class="report-cards">
    <section class="card hrm-card"><h2>Nhân sự hiện tại</h2><p>{{ $employees }} nhân viên</p><p>{{ $active_employees }} đang hoạt động</p></section>
    <section class="card hrm-card"><h2>Yêu cầu nghỉ phép trong khoảng lọc</h2><p>{{ $leaves['approved'] ?? 0 }} đã duyệt</p>
        <p>{{ $leaves['pending'] ?? 0 }} đang chờ</p><p>{{ $leaves['rejected'] ?? 0 }} từ chối · {{ $leaves['cancelled'] ?? 0 }} đã hủy</p></section>
    @if($payroll)<section class="card hrm-card"><h2>Lương của các kỳ giao với khoảng lọc</h2>
        <p>Đã xác nhận: {{ Display::money($payroll['confirmed']) }}</p><p>Đã thanh toán: {{ Display::money($payroll['paid']) }}</p></section>@endif
</div>
<section class="card hrm-card">
    <h2>Ca làm và chấm công theo ngày</h2>
    <p class="muted">{{ array_sum(array_column($series,'scheduled')) }} ca đã xếp · {{ array_sum(array_column($series,'completed')) }} ca hoàn tất · {{ array_sum(array_column($series,'on_time')) }} ca hoàn tất và vào đúng giờ</p>
    <svg class="report-chart" role="img" aria-label="Biểu đồ ca làm và chấm công" viewBox="0 0 900 238">
        @foreach(range(0, min(4, $max)) as $tick)
            @php($value = (int) round($max * $tick / min(4, $max)))
            @php($y = 205 - 185 * $value / $max)
            <line x1="52" x2="872" y1="{{ $y }}" y2="{{ $y }}" class="report-gridline" />
            <text x="45" y="{{ $y+4 }}" text-anchor="end">{{ $value }}</text>
        @endforeach
        @foreach($coordinates as $key => $points)
            <polyline points="{{ implode(' ', $points) }}" class="report-line {{ $key }}" />
            @if(count($points) === 1)
                @php([$x,$y] = explode(',', $points[0]))
                <circle cx="{{ $x }}" cy="{{ $y }}" r="3" class="report-dot {{ $key }}" />
            @endif
        @endforeach
        @foreach($series as $index => $day)
            @if($index % max(1, (int)ceil(count($series)/8)) === 0)
                <text x="{{ 52 + 820 * $index / $last }}" y="228" text-anchor="middle">{{ substr(Display::date($day['date']), 0, 5) }}</text>
            @endif
        @endforeach
    </svg>
    <div class="report-legend"><span class="scheduled">Ca đã xếp</span><span class="completed">Ca hoàn tất</span><span class="on_time">Vào đúng giờ</span></div>
    <details class="yeu-cau-luong-divider"><summary>Dữ liệu theo ngày</summary>
        <div class="hrm-table-frame"><table class="hrm-table"><thead><tr><th>Ngày</th><th>Ca đã xếp</th><th>Ca hoàn tất</th><th>Vào đúng giờ</th></tr></thead>
            <tbody>@foreach($series as $day)<tr><td>{{ Display::date($day['date']) }}</td><td>{{ $day['scheduled'] }}</td><td>{{ $day['completed'] }}</td><td>{{ $day['on_time'] }}</td></tr>@endforeach</tbody></table></div>
    </details>
</section>
@if($payroll)
    <section class="card hrm-card"><h2>Lương theo trạng thái</h2>
        <div class="report-bars">@foreach($payroll as $status => $total)
            <div class="report-bar-item">
                <div class="report-bar"><span style="height: {{ (float)$total/$moneyMax*100 }}%" title="{{ Display::money($total) }}"></span></div>
                <span>{{ Display::PAYROLL[$status] }}</span><strong>{{ Display::money($total) }}</strong>
            </div>
        @endforeach</div>
    </section>
@endif
@endsection
