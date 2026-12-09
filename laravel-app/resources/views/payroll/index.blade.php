@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@use('App\Support\AttendanceDisplay', 'Time')
@php
    $title = $admin ? 'Quản lý lương' : 'Bảng lương của tôi';
    $selected = request('payroll_period_id');
    $periodLabel = fn ($item) => $item->name.' ('.$item->start_date->format('d/m/Y').' – '.$item->end_date->format('d/m/Y').') · '.Display::PAYROLL[$item->status];
    $periodOptions = $admin ? $periods->getCollection()->keyBy('id')->map($periodLabel) : collect();
    if ($period) $periodOptions->put($period->id, $periodLabel($period));
@endphp
@section('title', $title)
@section('breadcrumb', $admin ? 'Bảng lương' : 'Phiếu lương của tôi')
@section('hrm')
<x-hrm-header :title="$title" />
<x-hrm-errors />
@if($admin)
    <section class="card hrm-card">
        <h2>Kỳ lương</h2>
        <div class="phase-stack">
            <div><a class="button button-primary" href="{{ route('payroll-periods.create') }}" data-record-dialog>Tạo kỳ lương</a></div>
            <form method="get" action="{{ route('payroll.index') }}" class="phase-select" data-auto-submit>
                @if($periods->currentPage() > 1)<input type="hidden" name="period_page" value="{{ $periods->currentPage() }}">@endif
                <x-hrm-input name="payroll_period_id" label="Kỳ lương" :options="$periodOptions" :value="$selected" placeholder="Tất cả kỳ lương" />
                <noscript><button class="button button-outline" type="submit">Lọc</button></noscript>
            </form>
            <x-hrm-pagination :rows="$periods" />
            @if($period)
                <div class="phase-actions">
                    @if($period->status === 'open')
                        <a class="button button-primary" href="{{ route('payroll.create', $period) }}" data-record-dialog>Tính lương nhân viên</a>
                    @endif
                    @if($period->status !== 'locked')
                        <form method="post" action="{{ route('payroll-periods.update', $period) }}" data-phase-confirm="{{ $period->status === 'open' ? 'Đóng kỳ lương' : 'Khóa kỳ lương' }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $period->status === 'open' ? 'closed' : 'locked' }}">
                            <button class="button button-outline" type="submit">{{ $period->status === 'open' ? 'Đóng kỳ lương' : 'Khóa kỳ lương' }}</button>
                        </form>
                    @endif
                </div>
                @if($periodAudit->isNotEmpty())
                    <details class="phase-divider"><summary>Nhật ký kỳ lương</summary>
                        @foreach($periodAudit as $entry)<p>{{ Time::timestamp($entry->created_at->toIso8601String()) }} · {{ $entry->user?->name ?? '—' }} · {{ Display::PAYROLL[$entry->new_values['status'] ?? ''] ?? '—' }}</p>@endforeach
                    </details>
                @endif
            @endif
        </div>
    </section>
@endif
@if($rows->isEmpty())
    <div class="card hrm-empty"><x-icon name="card" /><h3>Chưa có bảng lương</h3></div>
@elseif($admin)
    <section class="card hrm-table-frame" tabindex="0" role="region" aria-label="Bảng lương">
        <table class="hrm-table phase-table">
            <thead><tr><th>Nhân viên</th><th>Kỳ lương</th><th>Giờ thực tế</th><th>Thực nhận</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
                @foreach($rows as $row)
                    @php
                        $block = $row->period_ends_at && now()->lt($row->period_ends_at) ? 'payroll_period_open'
                            : ($row->unfinished_until && now()->lt($row->unfinished_until) ? 'unfinished_scheduled_work' : null);
                    @endphp
                    <tr><td>{{ $row->employee_name ?? $row->employee?->user?->name ?? $row->employee?->employee_code ?? '—' }}</td>
                        <td>{{ $row->payrollPeriod->name }}<p class="muted phase-small">{{ $row->payrollPeriod->start_date->format('d/m/Y') }} – {{ $row->payrollPeriod->end_date->format('d/m/Y') }}</p></td>
                        <td>{{ Time::duration($row->actual_work_seconds) }}</td>
                        <td>{{ $row->reconciliation_count ? 'Chờ đối soát' : ($block ? 'Chưa thể xác nhận' : Display::money($row->total_salary)) }}</td>
                        <td><x-work-status :status="$row->status" :labels="Display::PAYROLL" />
                            @if($block)<p class="muted phase-small">{{ Display::ISSUES[$block] }}</p>@endif
                            @if($row->reconciliation_count)<p class="muted phase-small">Cần đối soát</p>@endif
                            @if($row->zero_rate)<p class="muted phase-small">Mức lương 0 ₫</p>@endif
                        </td>
                        <td><div class="phase-actions">
                            <a class="button button-small button-outline" href="{{ route('payroll.show', $row) }}" data-record-dialog>Chi tiết</a>
                            @if($row->status === 'draft' && $row->payrollPeriod->status === 'open')
                                <a class="button button-small button-outline" href="{{ route('payroll.edit', $row) }}" data-record-dialog>Tính lại</a>
                            @endif
                            @include('payroll.transition', ['blocked' => $block || $row->reconciliation_count || ($row->status === 'draft' && !$row->review_version)])
                        </div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@else
    <section class="card hrm-card">
        <ul class="dashboard-list">
            @foreach($rows as $row)
                <li class="phase-slip-list">
                    <div class="phase-spread"><div><strong>{{ $row->payrollPeriod->name }}</strong><p class="muted">{{ $row->payrollPeriod->start_date->format('d/m/Y') }} – {{ $row->payrollPeriod->end_date->format('d/m/Y') }}</p></div>
                        <x-work-status :status="$row->status" :labels="Display::PAYROLL" /></div>
                    <div class="phase-spread"><p>{{ Time::duration($row->actual_work_seconds) }} · <strong>{{ Display::money($row->total_salary) }}</strong></p>
                        <a class="button button-small button-outline" href="{{ route('payroll.show', $row) }}" data-record-dialog>Chi tiết</a></div>
                </li>
            @endforeach
        </ul>
    </section>
@endif
<x-hrm-pagination :rows="$rows" />
@endsection
