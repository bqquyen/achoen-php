@extends('workforce.layout')
@php
    $title = $schedule->exists ? 'Cập nhật phân công' : 'Phân công ca';
    $employeeId = old('employee_id', $schedule->employee_id);
    $shiftId = old('shift_id', $schedule->shift_id);
@endphp
@section('title', $title)
@section('breadcrumb', 'Lịch làm việc')
@section('hrm')
<section class="card record-card schedule-editor" data-record-content>
    <h1 id="record-title">{{ $title }}</h1>
    <form method="post" action="{{ $schedule->exists ? route('schedules.update', $schedule) : route('schedules.store') }}" data-assignment>
        @csrf
        @if($schedule->exists) @method('PUT') @endif
        <div class="profile-form">
            <x-hrm-input name="employee_search" label="Tìm nhân viên" placeholder="Tìm nhân viên" data-employee-search />
            <label class="hrm-field"><span>Nhân viên được phân công</span>
                <select name="employee_id" required><option value="">Chọn nhân viên</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" data-store="{{ $employee->store_id }}" @selected($employeeId == $employee->id)>{{ $employee->user?->name }} · {{ $employee->employee_code }}</option>
                    @endforeach
                </select>
            </label>
            <label class="hrm-field"><span>Ca làm</span>
                <select name="shift_id" required><option value="">Chọn ca làm</option>
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}" data-store="{{ $shift->store_id }}" @selected($shiftId == $shift->id)>{{ $shift->name }} · {{ $shift->store?->name }}</option>
                    @endforeach
                </select>
            </label>
            <x-hrm-input name="work_date" label="Ngày làm việc" type="date" :value="$schedule->work_date?->toDateString() ?? request('date')" required />
            @if($schedule->exists)
                <x-hrm-input name="status" label="Trạng thái" :options="['scheduled'=>'Đã phân công','cancelled'=>'Đã hủy']" :value="$schedule->status" required />
            @endif
        </div>
        <x-hrm-errors />
        <div class="record-actions">
            <button class="button button-primary" type="submit">Lưu</button>
            <a href="{{ route('schedules.index', ['date' => $schedule->work_date?->toDateString() ?? request('date')]) }}" class="button button-outline" data-record-close>Đóng</a>
            @if($schedule->exists && $schedule->status === 'scheduled')
                <button type="submit" form="cancel-schedule" class="button button-danger">Hủy lịch</button>
            @endif
        </div>
    </form>
    @if($schedule->exists && $schedule->status === 'scheduled')
        <form id="cancel-schedule" method="post" action="{{ route('schedules.destroy', $schedule) }}" data-workforce-confirm="Hủy lịch làm việc này?" data-confirm-label="Hủy lịch">
            @csrf @method('DELETE')
        </form>
    @endif
</section>
@endsection
