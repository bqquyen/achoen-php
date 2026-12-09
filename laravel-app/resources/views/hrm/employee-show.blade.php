@extends('hrm.layout')
@section('title', 'Chi tiết nhân viên')
@section('breadcrumb', 'Nhân viên')
@section('hrm')
@php
    $fields = [
        'Họ tên' => $employee->user?->name, 'Email' => $employee->user?->email, 'Vai trò' => $employee->user?->role?->name,
        'Mã nhân viên' => $employee->employee_code, 'Cửa hàng' => $employee->store?->name, 'Chức vụ' => $employee->position?->name,
        'Số điện thoại' => $employee->phone, 'Địa chỉ' => $employee->address, 'Ngày sinh' => $employee->date_of_birth?->format('d/m/Y'),
        'Ngày vào làm' => $employee->hire_date?->format('d/m/Y'), 'Trạng thái' => $employee->is_active ? 'Hoạt động' : 'Ngừng hoạt động',
    ];
    if (auth()->user()->isAdmin()) {
        $fields['Cách tính lương'] = match($employee->pay_basis) { 'hourly' => 'Theo giờ', 'fixed' => 'Cố định theo tháng', default => null };
    }
@endphp
<x-hrm-details title="Chi tiết nhân viên" :fields="$fields"
    :back="auth()->user()->isEmployee() ? route('profile.show') : route('employees.index')"
    :edit="auth()->user()->can('update', $employee) ? route('employees.edit', $employee) : null" />
@endsection
