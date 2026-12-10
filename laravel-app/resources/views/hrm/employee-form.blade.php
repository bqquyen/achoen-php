@extends('hrm.layout')
@php
    $editing = $employee->exists;
    $admin = auth()->user()->isAdmin();
    $title = $editing ? 'Sửa nhân viên' : 'Thêm nhân viên';
@endphp
@section('title', $title)
@section('breadcrumb', 'Nhân viên')
@section('hrm')
<section class="card record-card" data-record-content>
    <h1 id="record-title">{{ $title }}</h1>
    <form method="post" action="{{ $editing ? route('employees.update', $employee) : route('employees.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="record-fields">
            <x-hrm-input name="name" label="Họ tên" :value="$employee->user?->ten" required maxlength="100" />
            <x-hrm-input name="email" label="Email" type="email" :value="$employee->user?->email" required maxlength="150" />
            @unless($editing)
                <x-hrm-input name="password" label="Mật khẩu" type="password" required minlength="8" maxlength="72" autocomplete="new-password" />
                <x-hrm-input name="role_id" label="Vai trò" :options="$roles->pluck('name', 'id')" :value="$admin ? null : $roles->first()?->id" required />
            @endunless
            @if($admin)
                <x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name', 'id')" :value="$employee->cua_hang_id" required />
                <x-hrm-input name="pay_basis" label="Cách tính lương" :options="['hourly' => 'Theo giờ', 'fixed' => 'Cố định theo tháng']" :value="$employee->hinh_thuc_tra_luong" />
            @elseif(!$editing)
                <input type="hidden" name="store_id" value="{{ auth()->user()->employee?->cua_hang_id }}">
            @endif
            <x-hrm-input name="position_id" label="Chức vụ" :options="$positions->pluck('name', 'id')" :value="$employee->chuc_vu_id" required />
            <x-hrm-input name="employee_code" label="Mã nhân viên" :value="$employee->ma_nhan_vien" required maxlength="20" />
            <x-hrm-input name="phone" label="Số điện thoại" :value="$employee->so_dien_thoai" maxlength="20" />
            <x-hrm-input name="address" label="Địa chỉ" :value="$employee->dia_chi" maxlength="255" />
            <x-hrm-input name="date_of_birth" label="Ngày sinh" type="date" :value="$employee->ngay_sinh?->format('Y-m-d')" />
            <x-hrm-input name="hire_date" label="Ngày vào làm" type="date" :value="$employee->ngay_vao_lam?->format('Y-m-d')" />
            <x-hrm-input name="is_active" label="Hoạt động" type="checkbox" :value="$employee->dang_hoat_dong" />
        </div>
        <x-hrm-errors />
        <div class="record-actions"><button class="button button-primary" type="submit">Lưu</button>
            <a href="{{ route('employees.index') }}" class="button button-outline" data-record-close>Đóng</a></div>
    </form>
</section>
@endsection
