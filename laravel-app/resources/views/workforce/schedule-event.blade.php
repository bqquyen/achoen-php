@php
    $schedule = $event['row'];
    $cancelled = $schedule->trang_thai === 'cancelled';
    $editable = !$personal && in_array($schedule->trang_thai, ['scheduled', 'cancelled'], true);
    $name = implode(' · ', array_filter([$cancelled ? 'Đã hủy' : null, $personal ? null : $schedule->employee?->user?->ten, $schedule->shift->ten]));
@endphp
<a @class(['wf-event', 'cancelled' => $cancelled, 'timed' => $timed])
   href="{{ route($editable ? 'schedules.edit' : 'schedules.show', $schedule) }}"
   @if($editable) data-record-inline @endif
   @if($timed) data-from="{{ $event['from'] }}" data-to="{{ $event['to'] }}"
   style="--start: {{ $event['from'] }}; --duration: {{ max(1, $event['to'] - $event['from']) }}" @endif
   title="{{ $event['time'] }} · {{ $name }}">
    <span>{{ $event['time'] }}</span> <strong>{{ $name }}</strong>
</a>
