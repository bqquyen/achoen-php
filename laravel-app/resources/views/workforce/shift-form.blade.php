@extends('workforce.layout')
@php($title = $shift->exists ? 'Sửa ca làm' : 'Thêm ca làm')
@section('title', $title)
@section('breadcrumb', 'Ca làm')
@section('hrm')
<section class="card record-card" data-record-content>
    <h1 id="record-title">{{ $title }}</h1>
    <form method="post" action="{{ $shift->exists ? route('shifts.update', $shift) : route('shifts.store') }}">
        @csrf
        @if($shift->exists) @method('PUT') @endif
        <div class="record-fields">
            <x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name', 'id')" :value="$shift->cua_hang_id ?? request('store_id') ?? (auth()->user()->isManager() ? $stores->first()?->id : null)" required />
            <x-hrm-input name="position_id" label="Chức vụ" :options="$positions->pluck('name', 'id')" :value="$shift->chuc_vu_id" />
            <x-hrm-input name="name" label="Tên ca" :value="$shift->ten" required maxlength="100" />
            <x-hrm-input name="code" label="Mã ca" :value="$shift->ma" required maxlength="20" />
            <x-hrm-input name="start_time" label="Giờ bắt đầu" type="time" :value="$shift->gio_bat_dau" required />
            <x-hrm-input name="end_time" label="Giờ kết thúc" type="time" :value="$shift->gio_ket_thuc" required />
            <x-hrm-input name="break_minutes" label="Nghỉ (phút)" type="number" min="0" max="1439" :value="$shift->so_phut_nghi" />
        </div>
        <x-hrm-errors />
        <div class="record-actions"><button class="button button-primary" type="submit">Lưu</button>
            <a href="{{ route('shifts.index') }}" class="button button-outline" data-record-close>Đóng</a></div>
    </form>
</section>
@endsection
