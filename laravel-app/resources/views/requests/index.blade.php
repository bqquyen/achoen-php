@extends('requests.layout')
@use('App\Support\HrmDisplay', 'Display')
@php
    $employee = auth()->user()->isEmployee();
    $base = $leave ? 'leave-requests' : 'exchange-requests';
    $title = $leave ? ($employee ? 'Nghỉ phép cá nhân' : 'Quản lý nghỉ phép') : ($employee ? 'Yêu cầu đổi ca' : 'Quản lý đổi ca');
@endphp
@section('title', $title)
@section('breadcrumb', $leave ? 'Nghỉ phép' : 'Đổi ca')
@section('hrm')
<x-hrm-header :title="$title" />
@if($employee)
    <div><a class="button button-primary" href="{{ route($base.'.create') }}" data-record-dialog>{{ $leave ? 'Tạo yêu cầu nghỉ phép' : 'Tạo yêu cầu đổi ca' }}</a></div>
@endif
<x-hrm-errors />
<form class="card yeu-cau-luong-filters" method="get" action="{{ route($base.'.index') }}">
    <x-hrm-input name="start_date" label="Từ ngày" type="date" :value="$filters['start_date'] ?? null" />
    <x-hrm-input name="end_date" label="Đến ngày" type="date" :value="$filters['end_date'] ?? null" />
    <x-hrm-input name="status" label="Trạng thái" :options="$leave ? \Illuminate\Support\Arr::except(Display::REQUEST, ['accepted','declined']) : Display::REQUEST" :value="$filters['status'] ?? null" placeholder="Tất cả trạng thái" />
    @if($leave)<x-hrm-input name="leave_type" label="Loại nghỉ" :options="Display::LEAVE" :value="$filters['leave_type'] ?? null" placeholder="Tất cả loại nghỉ" />@endif
    @unless($employee)<x-hrm-input name="store_id" label="Cửa hàng" :options="$stores->pluck('name','id')" :value="$filters['store_id'] ?? null" placeholder="Tất cả cửa hàng" />@endunless
    <x-hrm-input name="search" :label="$employee ? 'Nội dung' : 'Tìm kiếm'" :value="$filters['search'] ?? null" :placeholder="$employee ? 'Lý do yêu cầu' : 'Họ tên, mã hoặc lý do'" maxlength="100" />
    @if($employee && !$leave)<x-hrm-input name="direction" label="Hướng yêu cầu" :options="['incoming'=>'Đến','outgoing'=>'Đi']" :value="$filters['direction'] ?? null" placeholder="Tất cả yêu cầu" />@endif
    <div><button class="button button-primary" type="submit">Lọc kết quả</button></div>
</form>
@if($rows->isEmpty())
    <x-hrm-empty title="Không có yêu cầu" description="Thử thay đổi bộ lọc." :reset="route($base.'.index')" />
@else
    <div class="card hrm-table-frame" tabindex="0" role="region" aria-label="Danh sách yêu cầu">
        <table class="hrm-table yeu-cau-luong-table">
            <thead><tr><th>Yêu cầu</th><th>Cửa hàng</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
                @foreach($rows as $item)
                    @php($row = (new \App\Http\Resources\TaiNguyenYeuCauNhanSu($item))->resolve(request()))
                    <tr><td>
                        <strong>{{ $leave ? Display::LEAVE[$row['leave_type']] ?? '—' : ($row['from_employee']['name'] ?? '—').' → '.($row['to_employee']['name'] ?? '—') }}</strong>
                        <p class="muted yeu-cau-luong-small">{{ $leave ? ($row['employee']['name'] ?? '—').' · '.Display::date($row['start_date']).' – '.Display::date($row['end_date']) : ($employee ? ($row['direction'] === 'incoming' ? 'Yêu cầu đến' : 'Yêu cầu đi') : $row['reason']) }}</p>
                    </td><td>{{ $row['store_name'] ?? '—' }}</td><td><x-work-status :status="$row['status']" :labels="Display::REQUEST" /></td>
                    <td><a class="button button-small button-outline" href="{{ route($base.'.show', $row['id']) }}" data-record-dialog>Xem chi tiết</a></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-hrm-pagination :rows="$rows" />
@endif
@endsection
