@extends('hrm.layout')
@php
    $editing = $store->exists;
    $title = $editing ? 'Sửa cửa hàng' : 'Thêm cửa hàng';
@endphp
@section('title', $title)
@section('breadcrumb', 'Cửa hàng')
@section('hrm')
<section class="card record-card">
    <h1>{{ $title }}</h1>
    <form method="post" action="{{ $editing ? route('stores.update', $store) : route('stores.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="record-fields">
            <x-hrm-input name="name" label="Tên cửa hàng" :value="$store->ten" required maxlength="150" />
            <x-hrm-input name="address" label="Địa chỉ" :value="$store->dia_chi" required maxlength="255" />
            <x-hrm-input name="phone" label="Số điện thoại" :value="$store->so_dien_thoai" required maxlength="20" />
            <x-hrm-input name="email" label="Email" type="email" :value="$store->email" maxlength="150" />
            <x-hrm-input name="manager_name" label="Quản lý" :value="$store->ten_quan_ly" maxlength="100" />
            <x-hrm-input name="is_active" label="Hoạt động" type="checkbox" :value="$store->dang_hoat_dong" />
        </div>
        <x-hrm-errors />
        <div class="record-actions"><button class="button button-primary" type="submit">Lưu</button>
            <a href="{{ route('stores.index') }}" class="button button-outline">Đóng</a></div>
    </form>
</section>
@endsection
