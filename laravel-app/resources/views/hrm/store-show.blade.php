@extends('hrm.layout')
@section('title', 'Chi tiết cửa hàng')
@section('breadcrumb', 'Cửa hàng')
@section('hrm')
<x-hrm-details title="Chi tiết cửa hàng" :fields="[
    'Tên cửa hàng' => $store->name, 'Địa chỉ' => $store->address, 'Số điện thoại' => $store->phone,
    'Email' => $store->email, 'Quản lý' => $store->manager_name, 'Nhân viên' => $store->employees_count,
    'Trạng thái' => $store->is_active ? 'Hoạt động' : 'Ngừng hoạt động',
]" :back="route('stores.index')" :edit="auth()->user()->can('update', $store) ? route('stores.edit', $store) : null" />
@endsection
