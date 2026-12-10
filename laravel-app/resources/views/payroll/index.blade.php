@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@use('App\Support\AttendanceDisplay', 'Time')
@php
    $title = $admin ? 'Quản lý lương' : 'Bảng lương của tôi';
    $selected = request('payroll_period_id');
    $periodLabel = fn ($item) => $item->ten.' ('.$item->ngay_bat_dau->format('d/m/Y').' – '.$item->ngay_ket_thuc->format('d/m/Y').') · '.Display::PAYROLL[$item->trang_thai];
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
        <div class="yeu-cau-luong-stack">
            <div><a class="button button-primary" href="{{ route('payroll-periods.create') }}" data-record-dialog>Tạo kỳ lương</a></div>
            <form method="get" action="{{ route('payroll.index') }}" class="yeu-cau-luong-select" data-auto-submit>
                @if($periods->currentPage() > 1)<input type="hidden" name="period_page" value="{{ $periods->currentPage() }}">@endif
                <x-hrm-input name="payroll_period_id" label="Kỳ lương" :options="$periodOptions" :value="$selected" placeholder="Tất cả kỳ lương" />
                <noscript><button class="button button-outline" type="submit">Lọc</button></noscript>
            </form>
            <x-hrm-pagination :rows="$periods" />
            @if($period)
                <div class="yeu-cau-luong-actions">
                    @if($period->trang_thai === 'open')
                        <a class="button button-primary" href="{{ route('payroll.create', $period) }}" data-record-dialog>Tính lương nhân viên</a>
                    @endif
                    @if($period->trang_thai !== 'locked')
                        <form method="post" action="{{ route('payroll-periods.update', $period) }}" data-yeu-cau-luong-confirm="{{ $period->trang_thai === 'open' ? 'Đóng kỳ lương' : 'Khóa kỳ lương' }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $period->trang_thai === 'open' ? 'closed' : 'locked' }}">
                            <button class="button button-outline" type="submit">{{ $period->trang_thai === 'open' ? 'Đóng kỳ lương' : 'Khóa kỳ lương' }}</button>
                        </form>
                    @endif
                </div>
                @if($periodAudit->isNotEmpty())
                    <details class="yeu-cau-luong-divider"><summary>Nhật ký kỳ lương</summary>
                        @foreach($periodAudit as $entry)<p>{{ Time::timestamp($entry->created_at->toIso8601String()) }} · {{ $entry->user?->ten ?? '—' }} · {{ Display::PAYROLL[$entry->gia_tri_moi['status'] ?? ''] ?? '—' }}</p>@endforeach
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
        <table class="hrm-table yeu-cau-luong-table">
            <thead><tr><th>Nhân viên</th><th>Kỳ lương</th><th>Giờ thực tế</th><th>Thực nhận</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
                @foreach($rows as $row)
                    @php
                        $block = $row->period_ends_at && now()->lt($row->period_ends_at) ? 'payroll_period_open'
                            : ($row->unfinished_until && now()->lt($row->unfinished_until) ? 'unfinished_scheduled_work' : null);
                    @endphp
                    <tr><td>{{ $row->employee_name ?? $row->employee?->user?->ten ?? $row->employee?->ma_nhan_vien ?? '—' }}</td>
                        <td>{{ $row->payrollPeriod->ten }}<p class="muted yeu-cau-luong-small">{{ $row->payrollPeriod->ngay_bat_dau->format('d/m/Y') }} – {{ $row->payrollPeriod->ngay_ket_thuc->format('d/m/Y') }}</p></td>
                        <td>{{ Time::duration($row->so_giay_lam_thuc_te) }}</td>
                        <td>{{ $row->reconciliation_count ? 'Chờ đối soát' : ($block ? 'Chưa thể xác nhận' : Display::money($row->tong_luong)) }}</td>
                        <td><x-work-status :status="$row->trang_thai" :labels="Display::PAYROLL" />
                            @if($block)<p class="muted yeu-cau-luong-small">{{ Display::ISSUES[$block] }}</p>@endif
                            @if($row->reconciliation_count)<p class="muted yeu-cau-luong-small">Cần đối soát</p>@endif
                            @if($row->zero_rate)<p class="muted yeu-cau-luong-small">Mức lương 0 ₫</p>@endif
                        </td>
                        <td><div class="yeu-cau-luong-actions">
                            <a class="button button-small button-outline" href="{{ route('payroll.show', $row) }}" data-record-dialog>Chi tiết</a>
                            @if($row->trang_thai === 'draft' && $row->payrollPeriod->trang_thai === 'open')
                                <a class="button button-small button-outline" href="{{ route('payroll.edit', $row) }}" data-record-dialog>Tính lại</a>
                            @endif
                            @include('payroll.transition', ['blocked' => $block || $row->reconciliation_count || ($row->trang_thai === 'draft' && !$row->review_version)])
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
                <li class="yeu-cau-luong-slip-list">
                    <div class="yeu-cau-luong-spread"><div><strong>{{ $row->payrollPeriod->ten }}</strong><p class="muted">{{ $row->payrollPeriod->ngay_bat_dau->format('d/m/Y') }} – {{ $row->payrollPeriod->ngay_ket_thuc->format('d/m/Y') }}</p></div>
                        <x-work-status :status="$row->trang_thai" :labels="Display::PAYROLL" /></div>
                    <div class="yeu-cau-luong-spread"><p>{{ Time::duration($row->so_giay_lam_thuc_te) }} · <strong>{{ Display::money($row->tong_luong) }}</strong></p>
                        <a class="button button-small button-outline" href="{{ route('payroll.show', $row) }}" data-record-dialog>Chi tiết</a></div>
                </li>
            @endforeach
        </ul>
    </section>
@endif
<x-hrm-pagination :rows="$rows" />
@endsection
