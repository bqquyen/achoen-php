@extends('workforce.layout')
@php
    $title = $personal ? 'Lịch làm việc của tôi' : 'Lịch làm việc';
    $calendarUrl = fn ($day, $view) => route('schedules.index', [...request()->only('store_id', 'employee_id', 'search'), 'date' => $day->toDateString(), 'view' => $view]);
@endphp
@section('title', $title)
@section('breadcrumb', $title)
@section('hrm')
<x-hrm-header :title="$title" />
<x-hrm-errors />
@if(!$personal)
    <form method="get" action="{{ route('schedules.index') }}" class="schedule-filters" data-schedule-filters>
        <input type="hidden" name="date" value="{{ $date->toDateString() }}">
        <input type="hidden" name="view" value="{{ $mode }}">
        <x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name', 'id')" :value="request('store_id')" placeholder="Tất cả cửa hàng" />
        <x-hrm-input name="search" label="Nhân viên" :value="request('search')" placeholder="Tìm nhân viên" maxlength="100" />
        <x-hrm-input name="employee_id" label="Lọc theo nhân viên" :options="$employees->mapWithKeys(fn ($employee) => [$employee->id => $employee->user?->name ?? $employee->employee_code])" :value="request('employee_id')" placeholder="Tất cả nhân viên" />
        <button class="button button-outline" type="submit">Lọc</button>
    </form>
    <div class="workforce-add"><a class="button button-primary" href="{{ route('schedules.create', ['date' => $date->toDateString(), 'store_id' => request('store_id')]) }}" data-record-inline>Phân công ca</a></div>
    <div data-workforce-editor hidden></div>
@endif
@if(!collect($days)->contains(fn ($day) => $day['events'] !== []))
    <p class="muted">Không có lịch trong khoảng thời gian này.</p>
@endif
<section class="card wf-calendar" aria-label="Lịch làm việc">
    <header class="wf-calendar-toolbar">
        <nav class="wf-calendar-buttons" aria-label="Di chuyển lịch">
            <a class="button button-outline button-small" href="{{ $calendarUrl($previous, $mode) }}" aria-label="Trước">‹</a>
            <a class="button button-outline button-small" href="{{ $calendarUrl($next, $mode) }}" aria-label="Sau">›</a>
            <a class="button button-outline button-small" href="{{ $calendarUrl($today, $mode) }}">Hôm nay</a>
        </nav>
        <h2>{{ match($mode) {
            'day' => $date->locale('vi')->isoFormat('dddd, D [tháng] M, YYYY'),
            'week' => $first->format('d/m').' – '.$last->format('d/m/Y'),
            default => $date->locale('vi')->isoFormat('[Tháng] M YYYY'),
        } }}</h2>
        <nav class="wf-calendar-buttons wf-calendar-views" aria-label="Chế độ xem lịch">
            @foreach(['month' => 'Tháng', 'week' => 'Tuần', 'day' => 'Ngày'] as $view => $label)
                <a @class(['button','button-outline','button-small','selected' => $mode === $view]) @if($mode === $view) aria-current="true" @endif href="{{ $calendarUrl($date, $view) }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>
    @if($mode === 'month')
        <div class="wf-calendar-scroll" tabindex="0" role="region" aria-label="Lịch tháng">
            <div class="wf-month">
                @foreach(['Th 2','Th 3','Th 4','Th 5','Th 6','Th 7','CN'] as $weekday)<div class="wf-day-head">{{ $weekday }}</div>@endforeach
                @foreach($days as $day)
                    <div @class(['wf-month-day', 'is-today' => $day['date']->isSameDay($today), 'other-month' => !$day['date']->isSameMonth($date)])>
                        <a class="wf-date" href="{{ $calendarUrl($day['date'], 'day') }}">{{ $day['date']->day }}</a>
                        @foreach($day['events'] as $event)
                            @include('workforce.schedule-event', ['event' => $event, 'timed' => false])
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="wf-calendar-scroll wf-time-scroll" tabindex="0" role="region" aria-label="{{ $mode === 'day' ? 'Lịch ngày' : 'Lịch tuần' }}">
            <div @class(['wf-time-grid', 'wf-week' => $mode === 'week'])>
                <div class="wf-day-head">Giờ</div>
                @foreach($days as $day)<div @class(['wf-day-head', 'is-today' => $day['date']->isSameDay($today)])>{{ $day['date']->locale('vi')->isoFormat('ddd D/M') }}</div>@endforeach
                <div class="wf-hour-column">@foreach(range(0, 23) as $hour)<span>{{ sprintf('%02d:00', $hour) }}</span>@endforeach</div>
                @foreach($days as $day)
                    <div @class(['wf-time-day', 'is-today' => $day['date']->isSameDay($today)]) data-time-column>
                        @foreach($day['events'] as $event)
                            @include('workforce.schedule-event', ['event' => $event, 'timed' => true])
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
