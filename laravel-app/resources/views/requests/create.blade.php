@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@php
    $title = $leave ? 'Tạo yêu cầu nghỉ phép' : 'Tạo yêu cầu đổi ca';
    $base = $leave ? 'leave-requests' : 'exchange-requests';
    $label = fn ($item) => Display::date($item['work_date']).' · '.$item['shift_name'].' · '
        .substr($item['start_time'], 0, 5).'–'.substr($item['end_time'], 0, 5)
        .($item['end_time'] < $item['start_time'] ? ' (+1 ngày)' : '').' · '.$item['employee_name'];
@endphp
@section('title', $title)
@section('breadcrumb', $leave ? 'Nghỉ phép' : 'Đổi ca')
@section('hrm')
<section class="card record-card yeu-cau-luong-stack" data-record-content>
    <h1 id="record-title">{{ $title }}</h1>
    <p class="muted">{{ $leave ? 'Chọn ngày nghỉ và nhập lý do để gửi duyệt.' : 'Chọn ca của bạn và ca của đồng nghiệp cùng cửa hàng.' }}</p>
    @unless($leave)
        <form action="{{ route($base.'.create') }}" method="get" class="yeu-cau-luong-stack" data-source-picker>
            <x-hrm-input name="source_schedule_id" label="Ca của bạn" :options="$personal->mapWithKeys(fn ($item) => [$item['id'] => $label($item)])" :value="$source?->id" placeholder="Chọn ca của bạn" required />
            <noscript><button class="button button-outline" type="submit">Tìm ca phù hợp</button></noscript>
        </form>
        @if($personal->isEmpty())<p class="muted">Bạn chưa có ca đủ điều kiện đổi.</p>@endif
    @endunless
    @if($leave || $source)
        <form action="{{ route($base.'.store') }}" method="post" class="yeu-cau-luong-stack">
            @csrf
            @if($leave)
                <x-hrm-input name="leave_type" label="Loại nghỉ" :options="Display::LEAVE" required />
                <div class="record-fields">
                    <x-hrm-input name="start_date" label="Từ ngày" type="date" required />
                    <x-hrm-input name="end_date" label="Đến ngày" type="date" required />
                </div>
            @else
                <input type="hidden" name="work_schedule_id" value="{{ $source->id }}">
                <x-hrm-input name="target_schedule_id" label="Ca muốn đổi" :options="$candidates->mapWithKeys(fn ($item) => [$item['id'] => $label($item)])" required />
                @if($candidates->isEmpty())<p class="muted">Không có ca phù hợp trên trang hiện tại.</p>@endif
                <x-hrm-pagination :rows="$candidatePage" />
            @endif
            <label class="hrm-field"><span>Lý do</span><textarea name="reason" rows="3" maxlength="500" required>{{ is_string(old('reason')) ? old('reason') : '' }}</textarea></label>
            <x-hrm-errors />
            <div class="record-actions"><button class="button button-primary" type="submit" @disabled(!$leave && $candidates->isEmpty())>Gửi yêu cầu</button>
                <a class="button button-outline" href="{{ route($base.'.index') }}" data-record-close>Đóng</a></div>
        </form>
    @else
        <a class="button button-outline" href="{{ route($base.'.index') }}">Đóng</a>
    @endif
</section>
@endsection
