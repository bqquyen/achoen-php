@extends('workforce.layout')
@section('title', 'Chi tiết lịch làm việc')
@section('breadcrumb', 'Lịch làm việc')
@section('hrm')
@php
    [$start, $end] = $schedule->shift->intervalOn($schedule->work_date->toDateString(), config('attendance.timezone'));
    $statuses = ['scheduled'=>'Đã phân công','cancelled'=>'Đã hủy','in_progress'=>'Đang làm','completed'=>'Đã hoàn tất','absent'=>'Vắng mặt'];
@endphp
<x-hrm-details title="Chi tiết lịch làm việc" :fields="[
    'Nhân viên' => $schedule->employee?->user?->name, 'Ca làm' => $schedule->shift->name, 'Cửa hàng' => $schedule->store?->name,
    'Bắt đầu' => $start->format('H:i d/m/Y'), 'Kết thúc' => $end->format('H:i d/m/Y'), 'Trạng thái' => $statuses[$schedule->status] ?? $schedule->status,
]" :back="route('schedules.index', ['date' => $schedule->work_date->toDateString()])"
    :edit="auth()->user()->can('update', $schedule) && in_array($schedule->status, ['scheduled','cancelled'], true) && !$schedule->attendance ? route('schedules.edit', $schedule) : null" />
@endsection
