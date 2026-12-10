@extends('hrm.layout')
@php
    $editing = $position->exists;
    $title = $editing ? 'Sửa chức vụ' : 'Thêm chức vụ';
@endphp
@section('title', $title)
@section('breadcrumb', 'Chức vụ')
@section('hrm')
<section class="card record-card" data-record-content>
    <h1 id="record-title">{{ $title }}</h1>
    <form method="post" action="{{ $editing ? route('positions.update', $position) : route('positions.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="record-fields">
            <x-hrm-input name="name" label="Tên chức vụ" :value="$position->ten" required maxlength="100" />
            <x-hrm-input name="code" label="Mã chức vụ" :value="$position->ma" required maxlength="20" />
            <x-hrm-input name="base_salary" label="Lương cơ bản" :value="$position->luong_co_ban" required inputmode="numeric" maxlength="15" />
            <x-hrm-input name="hourly_rate" label="Lương theo giờ" :value="$position->luong_theo_gio" required inputmode="numeric" maxlength="15" />
            <x-hrm-input name="description" label="Mô tả" :value="$position->mo_ta" maxlength="255" />
            <x-hrm-input name="is_active" label="Hoạt động" type="checkbox" :value="$position->dang_hoat_dong" />
        </div>
        <x-hrm-errors />
        <div class="record-actions"><button class="button button-primary" type="submit">Lưu</button>
            <a href="{{ route('positions.index') }}" class="button button-outline" data-record-close>Đóng</a></div>
    </form>
</section>
@endsection
