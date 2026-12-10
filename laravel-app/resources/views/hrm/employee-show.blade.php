@extends('hrm.layout')
@section('title', 'Chi tiết nhân viên')
@section('breadcrumb', 'Nhân viên')
@section('hrm')
@php
    $fields = [
        'Họ tên' => $employee->user?->ten, 'Email' => $employee->user?->email, 'Vai trò' => $employee->user?->role?->ten,
        'Mã nhân viên' => $employee->ma_nhan_vien, 'Cửa hàng' => $employee->store?->ten, 'Chức vụ' => $employee->position?->ten,
        'Số điện thoại' => $employee->so_dien_thoai, 'Địa chỉ' => $employee->dia_chi, 'Ngày sinh' => $employee->ngay_sinh?->format('d/m/Y'),
        'Ngày vào làm' => $employee->ngay_vao_lam?->format('d/m/Y'), 'Trạng thái' => $employee->dang_hoat_dong ? 'Hoạt động' : 'Ngừng hoạt động',
    ];
    if (auth()->user()->isAdmin()) {
        $fields['Cách tính lương'] = match($employee->hinh_thuc_tra_luong) { 'hourly' => 'Theo giờ', 'fixed' => 'Cố định theo tháng', default => null };
    }
@endphp
<x-hrm-details title="Chi tiết nhân viên" :fields="$fields"
    :back="auth()->user()->isEmployee() ? route('profile.show') : route('employees.index')"
    :edit="auth()->user()->can('update', $employee) ? route('employees.edit', $employee) : null" />
@endsection
