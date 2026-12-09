@extends('workforce.layout')
@section('title', 'Chi tiết ca làm')
@section('breadcrumb', 'Ca làm')
@section('hrm')
<x-hrm-details title="Chi tiết ca làm" :fields="[
    'Ca làm' => $shift->name, 'Mã ca' => $shift->code, 'Cửa hàng' => $shift->store?->name, 'Chức vụ' => $shift->position?->name,
    'Giờ bắt đầu' => $shift->start_time, 'Giờ kết thúc' => $shift->end_time.($shift->end_time < $shift->start_time ? ' (+1 ngày)' : ''),
    'Nghỉ' => $shift->break_minutes.' phút', 'Thời lượng dự kiến' => $shift->durationMinutes().' phút',
]" :back="route('shifts.index')" :edit="route('shifts.edit', $shift)" />
@endsection
