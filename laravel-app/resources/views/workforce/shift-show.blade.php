@extends('workforce.layout')
@section('title', 'Chi tiết ca làm')
@section('breadcrumb', 'Ca làm')
@section('hrm')
<x-hrm-details title="Chi tiết ca làm" :fields="[
    'Ca làm' => $shift->ten, 'Mã ca' => $shift->ma, 'Cửa hàng' => $shift->store?->ten, 'Chức vụ' => $shift->position?->ten,
    'Giờ bắt đầu' => $shift->gio_bat_dau, 'Giờ kết thúc' => $shift->gio_ket_thuc.($shift->gio_ket_thuc < $shift->gio_bat_dau ? ' (+1 ngày)' : ''),
    'Nghỉ' => $shift->so_phut_nghi.' phút', 'Thời lượng dự kiến' => $shift->soPhutLamViec().' phút',
]" :back="route('shifts.index')" :edit="route('shifts.edit', $shift)" />
@endsection
