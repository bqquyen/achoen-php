@extends('requests.layout')
@php
    $title = $row ? 'Tính lại bảng lương' : 'Tính lương nhân viên';
    $saved = $row?->dau_vao_tinh_luong ?? [];
@endphp
@section('title', $title)
@section('breadcrumb', 'Bảng lương')
@section('hrm')
<section class="card record-card yeu-cau-luong-stack" data-record-content>
    <h1 id="record-title">{{ $title }}</h1>
    <p class="muted">{{ $period->ten }} · {{ $period->ngay_bat_dau->format('d/m/Y') }} – {{ $period->ngay_ket_thuc->format('d/m/Y') }}</p>
    <form method="post" action="{{ route('payroll.store') }}" class="yeu-cau-luong-stack" data-payroll-draft>
        @csrf
        <input type="hidden" name="payroll_period_id" value="{{ $period->id }}">
        @if($row)
            <input type="hidden" name="employee_id" value="{{ $row->nhan_vien_id }}">
            <p>{{ $row->employee_name ?? $row->employee?->user?->ten ?? $row->employee?->ma_nhan_vien }}</p>
        @else
            <label class="hrm-field"><span>Tìm theo tên hoặc mã nhân viên</span><input type="search" data-filter-options="employee_id"></label>
            <x-hrm-input name="employee_id" label="Nhân viên" :options="$employees->mapWithKeys(fn ($person) => [$person->id => $person->ma_nhan_vien.' · '.$person->user?->ten])" required />
        @endif
        <label class="hrm-field"><span>Tìm cửa hàng</span><input type="search" data-filter-options="payroll_store_id"></label>
        <x-hrm-input name="payroll_store_id" label="Cửa hàng được xác minh cho kỳ" :options="$stores->pluck('name','id')" :value="$row?->cua_hang_id" required />
        <x-hrm-input name="pay_basis" label="Cách tính lương" :options="['hourly'=>'Theo giờ · Giờ hợp lệ × đơn giá','fixed'=>'Cố định · Lương tháng đã xác minh']" :value="$row?->hinh_thuc_tra_luong ?? 'hourly'" required />
        <div class="record-fields">
            <x-hrm-input name="period_rate" label="Mức lương đã xác minh (₫/giờ hoặc ₫/tháng)" inputmode="numeric" maxlength="15" :value="array_key_exists('submitted_period_rate', $saved) ? $saved['submitted_period_rate'] : ($saved['period_rate'] ?? null)" />
            <div data-fixed-amount><x-hrm-input name="manual_fixed_amount" label="Lương cố định được duyệt riêng (₫)" inputmode="numeric" maxlength="15" :value="$saved['manual_fixed_amount'] ?? null" /></div>
        </div>
        <x-hrm-input name="compensation_reason" label="Căn cứ xác minh mức lương và cửa hàng cho kỳ" maxlength="1000" :value="$saved['compensation_reason'] ?? null" />
        <div class="record-fields">
            <x-hrm-input name="allowances" label="Phụ cấp (₫)" inputmode="numeric" maxlength="15" :value="$row?->phu_cap ?? 0" required />
            <x-hrm-input name="deductions" label="Khấu trừ (₫)" inputmode="numeric" maxlength="15" :value="$row?->khau_tru ?? 0" required />
        </div>
        <x-hrm-input name="adjustment_reason" label="Lý do phụ cấp hoặc khấu trừ" maxlength="1000" :value="$saved['adjustment_reason'] ?? null" />
        <x-hrm-errors />
        <div class="record-actions"><button class="button button-primary" type="submit">Lưu bảng lương nháp</button>
            <a href="{{ route('payroll.index', ['payroll_period_id' => $period->id]) }}" class="button button-outline" data-record-close>Đóng</a></div>
    </form>
</section>
@endsection
