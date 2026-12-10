@extends('workforce.layout')
@section('title', 'Quản lý ca làm')
@section('breadcrumb', 'Ca làm')
@section('hrm')
<x-hrm-header title="Quản lý ca làm" description="Danh sách ca làm theo cửa hàng" />
<div class="workforce-add"><a class="button button-primary" href="{{ route('shifts.create', ['store_id' => request('store_id')]) }}" data-record-inline>Thêm ca làm</a></div>
<div data-workforce-editor hidden></div>
<x-hrm-errors />
<x-hrm-filters :action="route('shifts.index')" placeholder="Tìm ca làm">
    <select name="store_id" aria-label="Cửa hàng"><option value="">Tất cả cửa hàng</option>
        @foreach($stores as $store)<option value="{{ $store->id }}" @selected(request('store_id') == $store->id)>{{ $store->ten }}</option>@endforeach
    </select>
    <select name="status" aria-label="Trạng thái"><option value="">Tất cả trạng thái</option>
        <option value="active" @selected(request('status') === 'active')>Hoạt động</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Ngừng hoạt động</option>
    </select>
</x-hrm-filters>
<div class="card hrm-table-frame"><table class="hrm-table">
    <thead><tr><th>Ca làm</th><th>Cửa hàng</th><th>Giờ làm</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
    <tbody>
        @forelse($rows as $shift)
            <tr><td><a class="row-link" href="{{ route('shifts.show', $shift) }}">{{ $shift->ten }} · {{ $shift->ma }}</a></td>
                <td>{{ $shift->store?->ten }}</td>
                <td class="wf-nowrap">{{ substr($shift->gio_bat_dau, 0, 5) }} – {{ substr($shift->gio_ket_thuc, 0, 5) }}{{ $shift->gio_ket_thuc < $shift->gio_bat_dau ? ' (+1 ngày)' : '' }}</td>
                <td><x-hrm-status :active="$shift->dang_hoat_dong" active-label="Hoạt động" inactive-label="Ngừng hoạt động" /></td>
                <td><div class="hrm-actions left">
                    @can('update', $shift)
                        <a class="button button-small button-outline" href="{{ route('shifts.edit', $shift) }}" data-record-inline>Sửa</a>
                        <form action="{{ route($shift->dang_hoat_dong ? 'shifts.deactivate' : 'shifts.activate', $shift) }}" method="post">
                            @csrf <button class="button button-small button-outline" type="submit">{{ $shift->dang_hoat_dong ? 'Vô hiệu hóa' : 'Kích hoạt' }}</button>
                        </form>
                    @endcan
                    @can('delete', $shift)<x-hrm-delete :action="route('shifts.destroy', $shift)" :label="$shift->ten" />@endcan
                </div></td>
            </tr>
        @empty
            <tr><td colspan="5">Không có ca làm.</td></tr>
        @endforelse
    </tbody>
</table></div>
<x-hrm-pagination :rows="$rows" />
@endsection
