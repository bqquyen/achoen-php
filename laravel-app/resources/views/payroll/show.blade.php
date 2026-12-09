@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@use('App\Support\AttendanceDisplay', 'Time')
@php
    $saved = $data['calculation_inputs'] ?? [];
    $blocked = $row->status === 'draft' && ($row->reconciliation_count || $data['confirmation_blocker'] || $data['source_changed'] || !$row->review_version);
    $moneyLabel = $row->reconciliation_count ? 'Chờ đối soát' : ($data['confirmation_blocker'] ? 'Chưa thể xác nhận' : null);
    $fields = [
        'Nhân viên' => $row->employee_name ?? $row->employee?->user?->name ?? $row->employee?->employee_code ?? '—',
        'Cửa hàng' => $row->store_name ?? $row->store?->name ?? '—',
        'Giờ thực tế đủ điều kiện' => Time::duration($row->actual_work_seconds),
        'Cách tính' => match ($row->pay_basis) { 'hourly' => 'Theo giờ', 'fixed' => 'Cố định', default => '—' },
        ...($row->hourly_rate !== null ? ['Đơn giá giờ' => Display::money($row->hourly_rate)] : []),
        'Lương' => $moneyLabel ?? Display::money($row->base_salary),
        ...((int)$row->overtime_pay ? ['Tiền tăng ca' => Display::money($row->overtime_pay)] : []),
        'Phụ cấp' => Display::money($row->allowances), 'Khấu trừ' => Display::money($row->deductions),
        'Thực nhận' => $moneyLabel ?? Display::money($row->total_salary),
    ];
@endphp
@section('title', 'Chi tiết bảng lương')
@section('breadcrumb', 'Bảng lương')
@section('hrm')
<section @class(['card','record-card','phase-stack','pay-print' => !$admin]) data-record-content>
    <h1 id="record-title">Chi tiết bảng lương</h1>
    <p>{{ $row->payrollPeriod->name }} · {{ $row->payrollPeriod->start_date->format('d/m/Y') }} – {{ $row->payrollPeriod->end_date->format('d/m/Y') }}</p>
    <p><x-work-status :status="$row->status" :labels="Display::PAYROLL" /></p>
    @if($admin)
        @if($data['confirmation_blocker'])<p class="phase-warning">{{ Display::ISSUES[$data['confirmation_blocker']] }}</p>@endif
        @if($data['source_changed'])<p class="phase-warning" role="alert">Dữ liệu nguồn đã thay đổi từ lần tính lương.</p>
        @elseif($row->source_hash === null)<p class="muted">Bảng lương cũ chưa có bản chụp nguồn đầy đủ để đối chiếu.</p>@endif
        @if($row->zero_rate)<p class="muted">Mức lương đã xác minh là 0 ₫.</p>@endif
        @if(!empty($saved['issues']))
            <ul class="phase-warning" aria-label="Nội dung cần đối soát">
                @foreach($saved['issues'] as $issue)<li>{{ Display::ISSUES[$issue['reason']] ?? $issue['reason'] }} @isset($issue['attendance_id']) (lượt #{{ $issue['attendance_id'] }}) @endisset @isset($issue['schedule_id']) (ca #{{ $issue['schedule_id'] }}) @endisset</li>@endforeach
            </ul>
        @endif
    @endif
    <dl class="detail-list">
        @foreach($fields as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
    </dl>
    @if($row->details->isNotEmpty())
        <ul class="dashboard-list phase-divider">@foreach($row->details as $item)<li class="phase-spread">
            <span>{{ $item->description }}</span><span>{{ $item->type === 'deduction' ? '−' : '+' }}{{ Display::money($item->amount) }}</span>
        </li>@endforeach</ul>
    @endif
    @if($admin && !empty($saved['attendance']))
        <details class="phase-divider"><summary>Lượt chấm công trong bản chụp</summary>
            <div class="hrm-table-frame"><table class="hrm-table"><thead><tr><th>Ngày xếp ca</th><th>Vào / Ra</th><th>Thời lượng tính</th></tr></thead>
                <tbody>@foreach($saved['attendance'] as $punch)<tr><td>{{ $punch['work_date'] ?? '—' }}</td>
                    <td>{{ Time::timestamp($punch['check_in_at']) }}<br>{{ Time::timestamp($punch['check_out_at']) }}</td>
                    <td>{{ Time::duration($punch['seconds']) }}</td></tr>@endforeach</tbody></table></div>
        </details>
    @endif
    @if($admin && ($saved['compensation_reason'] ?? null))<p>Căn cứ mức lương: {{ $saved['compensation_reason'] }}</p>@endif
    @if($admin && ($saved['adjustment_reason'] ?? null))<p>Lý do điều chỉnh: {{ $saved['adjustment_reason'] }}</p>@endif
    @if($admin && $audit->isNotEmpty())
        <details class="phase-divider"><summary>Lịch sử tính và chốt lương</summary>
            @foreach($audit as $entry)<p>{{ Time::timestamp($entry->created_at->toIso8601String()) }} · {{ $entry->user?->name ?? '—' }} · {{ match($entry->action) {
                'payrolls.calculated' => 'Tính bản nháp', 'payrolls.confirmed' => 'Xác nhận', 'payrolls.paid' => 'Ghi nhận thanh toán', default => $entry->action,
            } }}</p>@endforeach
        </details>
    @endif
    <x-hrm-errors />
    <div class="phase-actions phase-no-print">
        @if($admin)
            @if($row->status === 'draft' && $row->payrollPeriod->status === 'open')<a class="button button-small button-outline" href="{{ route('payroll.edit', $row) }}">Tính lại</a>@endif
            @include('payroll.transition')
        @else
            <button class="button button-primary" type="button" data-print-payslip>In phiếu lương</button>
        @endif
        <a class="button button-outline" href="{{ route('payroll.index', $admin ? ['payroll_period_id'=>$row->payroll_period_id] : []) }}" data-record-close>Đóng</a>
    </div>
</section>
@endsection
