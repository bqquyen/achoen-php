@extends('workforce.layout')
@use('App\Support\AttendanceDisplay', 'Display')
@section('title', 'Chi tiết chấm công')
@section('breadcrumb', 'Chấm công')
@section('hrm')
<section class="card record-card" data-record-content>
    <h1 id="record-title">Chi tiết chấm công</h1>
    <p class="muted wf-small">Múi giờ Việt Nam (UTC+7).</p>
    <dl class="detail-list wf-attendance-detail">
        @foreach([
            'Nhân viên' => $row['employee']['name'].' · '.$row['employee']['code'],
            'Ca làm' => $row['shift']['name'].' · '.$row['store']['name'],
            'Dự kiến vào' => Display::timestamp($row['scheduled_start_at']),
            'Dự kiến ra' => Display::timestamp($row['scheduled_end_at']),
            'Vào thực tế' => Display::timestamp($row['check_in_at']),
            'Ra thực tế' => Display::timestamp($row['check_out_at']),
            'Thời lượng' => Display::duration($row['actual_work_seconds']),
        ] as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
        <div><dt>Trạng thái</dt><dd>@include('workforce.attendance-state') @include('workforce.attendance-flags')</dd></div>
    </dl>
    @if($can_correct)
        <form method="post" action="{{ route('attendance.correct', $row['schedule_id']) }}" class="wf-correction">
            @csrf @method('PATCH')
            <input type="hidden" name="schedule_version" value="{{ $row['schedule_version'] }}">
            <input type="hidden" name="revision" value="{{ $row['revision'] }}">
            <h2>Điều chỉnh chấm công</h2>
            <div class="record-fields">
                <x-hrm-input name="check_in_at" label="Giờ vào thực tế" type="datetime-local" :value="$row['check_in_at'] ? Display::timestamp($row['check_in_at'], 'Y-m-d\TH:i:s') : null" step="1" required />
                <x-hrm-input name="check_out_at" label="Giờ ra thực tế" type="datetime-local" :value="$row['check_out_at'] ? Display::timestamp($row['check_out_at'], 'Y-m-d\TH:i:s') : null" step="1" />
            </div>
            <label class="hrm-field"><span>Lý do điều chỉnh</span><textarea name="reason" maxlength="500" rows="3" required>{{ is_string(old('reason')) ? old('reason') : '' }}</textarea></label>
            <x-hrm-errors />
            <div class="record-actions"><button type="submit" class="button button-primary">Lưu điều chỉnh</button>
                <a href="{{ route('attendance.index') }}" class="button button-outline" data-record-close>Đóng</a></div>
        </form>
    @else
        <div class="record-actions"><a href="{{ route('attendance.index') }}" class="button button-outline" data-record-close>Đóng</a></div>
    @endif
</section>
@endsection
