@extends('workforce.layout')
@use('App\Support\AttendanceDisplay', 'Display')
@php
    $title = $personal ? 'Chấm công cá nhân' : 'Quản lý chấm công';
    $local = $now->setTimezone(config('attendance.timezone'));
    $records = $rows->getCollection()->map(fn ($schedule) => (new \App\Http\Resources\AttendanceResource($schedule, $now))->resolve(request()));
@endphp
@section('title', $title)
@section('breadcrumb', 'Chấm công')
@section('hrm')
<x-hrm-header :title="$title" :description="$personal ? 'Xem ca được phân công và ghi nhận giờ vào, giờ ra.' : 'Theo dõi giờ vào, giờ ra và rà soát các ca thiếu dữ liệu.'" />
<x-hrm-errors />
@if($personal)
    @include('workforce.attendance-current')
    <h2 class="wf-section-title">Lịch sử chấm công</h2>
@endif
<form action="{{ route('attendance.index') }}" method="get" @class(['card','attendance-filters','personal' => $personal])>
    <x-hrm-input name="start_date" label="Từ ngày" type="date" :value="$filters['start_date'] ?? $local->subDays(29)->toDateString()" required />
    <x-hrm-input name="end_date" label="Đến ngày" type="date" :value="$filters['end_date'] ?? $local->toDateString()" required />
    @unless($personal)
        <x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name', 'id')" :value="$filters['store_id'] ?? null" placeholder="Tất cả cửa hàng" />
        <x-hrm-input name="search" label="Nhân viên" :value="$filters['search'] ?? null" placeholder="Họ tên hoặc mã" maxlength="100" />
        <x-hrm-input name="status" label="Trạng thái" :options="Display::LABELS" :value="$filters['status'] ?? null" placeholder="Tất cả trạng thái" />
    @endunless
    <div class="wf-filter-actions">
        <button class="button {{ $personal ? 'button-outline' : 'button-primary' }}" type="submit">{{ $personal ? 'Lọc lịch sử' : 'Lọc kết quả' }}</button>
        @if($personal && isset($filters['start_date']))<a class="button ghost" href="{{ route('attendance.index') }}">30 ngày gần nhất</a>@endif
    </div>
</form>
@if($records->isEmpty())
    <x-hrm-empty :title="$personal ? 'Chưa có lịch sử chấm công' : 'Không tìm thấy ca làm'" :description="$personal ? 'Lịch sử 30 ngày gần nhất sẽ xuất hiện tại đây.' : 'Thử đổi ngày hoặc bộ lọc chấm công.'" :reset="route('attendance.index')" />
@else
    @unless($personal)<p class="muted wf-small">{{ $rows->total() }} ca làm</p>@endunless
    <div @class(['card','hrm-table-frame','personal-attendance-table' => $personal]) tabindex="0" role="region" aria-label="Bảng chấm công">
        <table class="hrm-table attendance-table">
            <thead><tr>@unless($personal)<th>Nhân viên</th>@endunless
                <th>Ca và cửa hàng</th><th>Giờ dự kiến</th><th>Giờ thực tế</th><th>Thời lượng</th><th>Trạng thái</th>
                @unless($personal)<th>Thao tác</th>@endunless
            </tr></thead>
            <tbody>
                @foreach($records as $row)
                    <tr>
                        @unless($personal)<td><strong>{{ $row['employee']['name'] ?? '—' }}</strong><div class="muted wf-small">{{ $row['employee']['code'] }}</div></td>@endunless
                        <td><strong>{{ $row['shift']['name'] }}</strong><div class="muted wf-small">{{ $row['store']['name'] }}</div></td>
                        <td class="wf-nowrap">{{ Display::timestamp($row['scheduled_start_at']) }}<br>{{ Display::timestamp($row['scheduled_end_at']) }}</td>
                        <td class="wf-nowrap">Vào {{ Display::timestamp($row['check_in_at']) }}<br>Ra {{ Display::timestamp($row['check_out_at']) }}</td>
                        <td class="wf-nowrap">{{ Display::duration($row['actual_work_seconds']) }}</td>
                        <td>@include('workforce.attendance-state') @include('workforce.attendance-flags')</td>
                        @unless($personal)<td><a class="button button-small button-outline" href="{{ route('attendance.show', $row['schedule_id']) }}" data-record-dialog>Xem chi tiết</a></td>@endunless
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($personal)
        <div class="personal-attendance-mobile">
            @foreach($records as $row)
                <article class="card wf-attendance-card">
                    <header><strong>{{ $row['shift']['name'] }}</strong><div>@include('workforce.attendance-state')</div></header>
                    <p class="muted">{{ $row['store']['name'] }}</p>
                    <p>{{ Display::timestamp($row['scheduled_start_at']) }} – {{ Display::timestamp($row['scheduled_end_at']) }}</p>
                    <p>Vào {{ Display::timestamp($row['check_in_at']) }} · Ra {{ Display::timestamp($row['check_out_at']) }}</p>
                    <p>Thời lượng {{ Display::duration($row['actual_work_seconds']) }}</p>
                    @include('workforce.attendance-flags')
                </article>
            @endforeach
        </div>
    @endif
    <x-hrm-pagination :rows="$rows" />
@endif
@endsection
