@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@use('App\Support\AttendanceDisplay', 'Time')
@php
    $saved = $data['calculation_inputs'] ?? [];
    $blocked = $row->trang_thai === 'draft' && ($row->reconciliation_count || $data['confirmation_blocker'] || $data['source_changed'] || !$row->review_version);
    $moneyLabel = $row->reconciliation_count ? 'Chờ đối soát' : ($data['confirmation_blocker'] ? 'Chưa thể xác nhận' : null);
    $fields = [
        'Nhân viên' => $row->employee_name ?? $row->employee?->user?->ten ?? $row->employee?->ma_nhan_vien ?? '—',
        'Cửa hàng' => $row->store_name ?? $row->store?->ten ?? '—',
        'Giờ thực tế đủ điều kiện' => Time::duration($row->so_giay_lam_thuc_te),
        'Cách tính' => match ($row->hinh_thuc_tra_luong) { 'hourly' => 'Theo giờ', 'fixed' => 'Cố định', default => '—' },
        ...($row->luong_theo_gio !== null ? ['Đơn giá giờ' => Display::money($row->luong_theo_gio)] : []),
        'Lương' => $moneyLabel ?? Display::money($row->luong_co_ban),
        ...((int)$row->tien_tang_ca ? ['Tiền tăng ca' => Display::money($row->tien_tang_ca)] : []),
        'Phụ cấp' => Display::money($row->phu_cap), 'Khấu trừ' => Display::money($row->khau_tru),
        'Thực nhận' => $moneyLabel ?? Display::money($row->tong_luong),
    ];
@endphp
@section('title', 'Chi tiết bảng lương')
@section('breadcrumb', 'Bảng lương')
@section('hrm')
<section @class(['card','record-card','yeu-cau-luong-stack','pay-print' => !$admin]) data-record-content>
    <h1 id="record-title">Chi tiết bảng lương</h1>
    <p>{{ $row->payrollPeriod->ten }} · {{ $row->payrollPeriod->ngay_bat_dau->format('d/m/Y') }} – {{ $row->payrollPeriod->ngay_ket_thuc->format('d/m/Y') }}</p>
    <p><x-work-status :status="$row->trang_thai" :labels="Display::PAYROLL" /></p>
    @if($admin)
        @if($data['confirmation_blocker'])<p class="yeu-cau-luong-warning">{{ Display::ISSUES[$data['confirmation_blocker']] }}</p>@endif
        @if($data['source_changed'])<p class="yeu-cau-luong-warning" role="alert">Dữ liệu nguồn đã thay đổi từ lần tính lương.</p>
        @elseif($row->ma_bam_nguon === null)<p class="muted">Bảng lương cũ chưa có bản chụp nguồn đầy đủ để đối chiếu.</p>@endif
        @if($row->zero_rate)<p class="muted">Mức lương đã xác minh là 0 ₫.</p>@endif
        @if(!empty($saved['issues']))
            <ul class="yeu-cau-luong-warning" aria-label="Nội dung cần đối soát">
                @foreach($saved['issues'] as $issue)<li>{{ Display::ISSUES[$issue['reason']] ?? $issue['reason'] }} @isset($issue['attendance_id']) (lượt #{{ $issue['attendance_id'] }}) @endisset @isset($issue['schedule_id']) (ca #{{ $issue['schedule_id'] }}) @endisset</li>@endforeach
            </ul>
        @endif
    @endif
    <dl class="detail-list">
        @foreach($fields as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
    </dl>
    @if($row->details->isNotEmpty())
        <ul class="dashboard-list yeu-cau-luong-divider">@foreach($row->details as $item)<li class="yeu-cau-luong-spread">
            <span>{{ $item->mo_ta }}</span><span>{{ $item->loai === 'deduction' ? '−' : '+' }}{{ Display::money($item->so_tien) }}</span>
        </li>@endforeach</ul>
    @endif
    @if($admin && !empty($saved['attendance']))
        <details class="yeu-cau-luong-divider"><summary>Lượt chấm công trong bản chụp</summary>
            <div class="hrm-table-frame"><table class="hrm-table"><thead><tr><th>Ngày xếp ca</th><th>Vào / Ra</th><th>Thời lượng tính</th></tr></thead>
                <tbody>@foreach($saved['attendance'] as $punch)<tr><td>{{ $punch['work_date'] ?? '—' }}</td>
                    <td>{{ Time::timestamp($punch['check_in_at']) }}<br>{{ Time::timestamp($punch['check_out_at']) }}</td>
                    <td>{{ Time::duration($punch['seconds']) }}</td></tr>@endforeach</tbody></table></div>
        </details>
    @endif
    @if($admin && ($saved['compensation_reason'] ?? null))<p>Căn cứ mức lương: {{ $saved['compensation_reason'] }}</p>@endif
    @if($admin && ($saved['adjustment_reason'] ?? null))<p>Lý do điều chỉnh: {{ $saved['adjustment_reason'] }}</p>@endif
    @if($admin && $audit->isNotEmpty())
        <details class="yeu-cau-luong-divider"><summary>Lịch sử tính và chốt lương</summary>
            @foreach($audit as $entry)<p>{{ Time::timestamp($entry->created_at->toIso8601String()) }} · {{ $entry->user?->ten ?? '—' }} · {{ match($entry->hanh_dong) {
                'payrolls.calculated' => 'Tính bản nháp', 'payrolls.confirmed' => 'Xác nhận', 'payrolls.paid' => 'Ghi nhận thanh toán', default => $entry->hanh_dong,
            } }}</p>@endforeach
        </details>
    @endif
    <x-hrm-errors />
    <div class="yeu-cau-luong-actions yeu-cau-luong-no-print">
        @if($admin)
            @if($row->trang_thai === 'draft' && $row->payrollPeriod->trang_thai === 'open')<a class="button button-small button-outline" href="{{ route('payroll.edit', $row) }}">Tính lại</a>@endif
            @include('payroll.transition')
        @else
            <button class="button button-primary" type="button" data-print-payslip>In phiếu lương</button>
        @endif
        <a class="button button-outline" href="{{ route('payroll.index', $admin ? ['payroll_period_id'=>$row->ky_luong_id] : []) }}" data-record-close>Đóng</a>
    </div>
</section>
@endsection
