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
            <x-hrm-input name="name" label="Họ tên" :value="$employee->user?->name" required maxlength="100" />
            <x-hrm-input name="email" label="Email" type="email" :value="$employee->user?->email" required maxlength="150" />
            @unless($editing)
                <x-hrm-input name="password" label="Mật khẩu" type="password" required minlength="8" maxlength="72" autocomplete="new-password" />
                <x-hrm-input name="role_id" label="Vai trò" :options="$roles->pluck('name', 'id')" :value="$admin ? null : $roles->first()?->id" required />
            @endunless
            @if($admin)
                <x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name', 'id')" :value="$employee->store_id" required />
                <x-hrm-input name="pay_basis" label="Cách tính lương" :options="['hourly' => 'Theo giờ', 'fixed' => 'Cố định theo tháng']" :value="$employee->pay_basis" />
            @elseif(!$editing)
                <input type="hidden" name="store_id" value="{{ auth()->user()->employee?->store_id }}">
            @endif
            <x-hrm-input name="position_id" label="Chức vụ" :options="$positions->pluck('name', 'id')" :value="$employee->position_id" required />
            <x-hrm-input name="employee_code" label="Mã nhân viên" :value="$employee->employee_code" required maxlength="20" />
            <x-hrm-input name="phone" label="Số điện thoại" :value="$employee->phone" maxlength="20" />
            <x-hrm-input name="address" label="Địa chỉ" :value="$employee->address" maxlength="255" />
            <x-hrm-input name="date_of_birth" label="Ngày sinh" type="date" :value="$employee->date_of_birth?->format('Y-m-d')" />
            <x-hrm-input name="hire_date" label="Ngày vào làm" type="date" :value="$employee->hire_date?->format('Y-m-d')" />
            <x-hrm-input name="is_active" label="Hoạt động" type="checkbox" :value="$employee->is_active" />
        </div>
        <x-hrm-errors />
        <div class="record-actions"><button class="button button-primary" type="submit">Lưu</button>
            <a href="{{ route('employees.index') }}" class="button button-outline" data-record-close>Đóng</a></div>
    </form>
</section>
@endsection
