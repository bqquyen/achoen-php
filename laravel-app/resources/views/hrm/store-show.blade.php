@extends('hrm.layout')
@section('title', 'Chi tiết cửa hàng')
@section('breadcrumb', 'Cửa hàng')
@section('hrm')
<x-hrm-details title="Chi tiết cửa hàng" :fields="[
    'Tên cửa hàng' => $store->ten, 'Địa chỉ' => $store->dia_chi, 'Số điện thoại' => $store->so_dien_thoai,
    'Email' => $store->email, 'Quản lý' => $store->ten_quan_ly, 'Nhân viên' => $store->employees_count,
    'Trạng thái' => $store->dang_hoat_dong ? 'Hoạt động' : 'Ngừng hoạt động',
]" :back="route('stores.index')" :edit="auth()->user()->can('update', $store) ? route('stores.edit', $store) : null" />
@endsection
