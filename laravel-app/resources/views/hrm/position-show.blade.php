@extends('hrm.layout')
@section('title', 'Chi tiết chức vụ')
@section('breadcrumb', 'Chức vụ')
@section('hrm')
@php
    $fields = ['Chức vụ' => $position->name, 'Mã' => $position->code, 'Mô tả' => $position->description,
        'Trạng thái' => $position->is_active ? 'Hoạt động' : 'Ngừng hoạt động'];
    if (auth()->user()->isAdmin()) {
        $fields['Lương cơ bản'] = number_format((int) $position->base_salary, 0, ',', '.').' ₫';
        $fields['Lương theo giờ'] = number_format((int) $position->hourly_rate, 0, ',', '.').' ₫';
    }
@endphp
<x-hrm-details title="Chi tiết chức vụ" :fields="$fields"
    :back="route('positions.index')" :edit="auth()->user()->can('update', $position) ? route('positions.edit', $position) : null" />
@endsection
