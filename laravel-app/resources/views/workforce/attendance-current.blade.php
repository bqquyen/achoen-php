@use('App\Support\AttendanceDisplay', 'Display')
@php($row = $current['attendance'])
@if($row)
    <section class="card current-attendance">
        <header><h2>{{ $row['shift']['name'] }}</h2><div>@include('workforce.attendance-state')</div></header>
        <p class="wf-icon-line muted"><x-icon name="store" /> {{ $row['store']['name'] }}</p>
        <dl class="wf-attendance-summary">
            @foreach([
                'Ca dự kiến' => Display::timestamp($row['scheduled_start_at']).' – '.Display::timestamp($row['scheduled_end_at']),
                'Giờ vào thực tế' => Display::timestamp($row['check_in_at']),
                'Giờ ra thực tế' => Display::timestamp($row['check_out_at']),
                'Thời lượng thực tế' => Display::duration($row['actual_work_seconds']),
            ] as $label => $value)
                <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
            @endforeach
        </dl>
        @include('workforce.attendance-flags')
        <p class="wf-icon-line muted"><x-icon name="clock" /> Giờ máy chủ tại Việt Nam {{ Display::timestamp($current['server_time']) }}</p>
        @if($row['status'] === 'not_checked_in')
            <p class="muted">Cửa sổ vào ca từ {{ Display::timestamp($current['check_in_opens_at']) }} đến {{ Display::timestamp($row['scheduled_end_at']) }}.</p>
        @elseif($row['status'] === 'checked_in')
            <p class="muted">Hạn chấm công ra {{ Display::timestamp($current['check_out_closes_at']) }}.</p>
        @endif
        <div class="wf-punch-actions">
            @foreach(['check-in' => ['Chấm công vào', 'can_check_in'], 'check-out' => ['Chấm công ra', 'can_check_out']] as $action => [$label, $enabled])
                <form method="post" action="{{ route('attendance.'.$action, $row['schedule_id']) }}"
                    data-workforce-confirm="{{ $label }}?" data-confirm-label="Xác nhận" data-confirm-description="Hệ thống sẽ ghi nhận giờ hiện tại của máy chủ.">
                    @csrf
                    <button class="button {{ $action === 'check-in' ? 'button-primary' : 'button-outline' }}" type="submit" @disabled(!$current[$enabled])>
                        <x-icon name="{{ $action === 'check-in' ? 'arrow' : 'clock' }}" /> {{ $label }}
                    </button>
                </form>
            @endforeach
        </div>
    </section>
@else
    <div class="card hrm-empty"><x-icon name="clock" /><h3>Chưa có ca được phân công</h3><p>Ca làm sắp tới sẽ xuất hiện tại đây.</p></div>
@endif
