@extends('workforce.layout')
@section('title', 'Chi tiết lịch làm việc')
@section('breadcrumb', 'Lịch làm việc')
@section('hrm')
@php
    [$start, $end] = $schedule->shift->khoangThoiGian($schedule->ngay_lam_viec->toDateString(), config('attendance.timezone'));
    $statuses = ['scheduled'=>'Đã phân công','cancelled'=>'Đã hủy','in_progress'=>'Đang làm','completed'=>'Đã hoàn tất','absent'=>'Vắng mặt'];
@endphp
<x-hrm-details title="Chi tiết lịch làm việc" :fields="[
    'Nhân viên' => $schedule->employee?->user?->ten, 'Ca làm' => $schedule->shift->ten, 'Cửa hàng' => $schedule->store?->ten,
    'Bắt đầu' => $start->format('H:i d/m/Y'), 'Kết thúc' => $end->format('H:i d/m/Y'), 'Trạng thái' => $statuses[$schedule->trang_thai] ?? $schedule->trang_thai,
]" :back="route('schedules.index', ['date' => $schedule->ngay_lam_viec->toDateString()])"
    :edit="auth()->user()->can('update', $schedule) && in_array($schedule->trang_thai, ['scheduled','cancelled'], true) && !$schedule->attendance ? route('schedules.edit', $schedule) : null" />
@endsection
