@extends('hrm.layout')
@section('title', 'Chi tiết chức vụ')
@section('breadcrumb', 'Chức vụ')
@section('hrm')
@php
    $fields = ['Chức vụ' => $position->ten, 'Mã' => $position->ma, 'Mô tả' => $position->mo_ta,
        'Trạng thái' => $position->dang_hoat_dong ? 'Hoạt động' : 'Ngừng hoạt động'];
    if (auth()->user()->isAdmin()) {
        $fields['Lương cơ bản'] = number_format((int) $position->luong_co_ban, 0, ',', '.').' ₫';
        $fields['Lương theo giờ'] = number_format((int) $position->luong_theo_gio, 0, ',', '.').' ₫';
    }
@endphp
<x-hrm-details title="Chi tiết chức vụ" :fields="$fields"
    :back="route('positions.index')" :edit="auth()->user()->can('update', $position) ? route('positions.edit', $position) : null" />
@endsection
