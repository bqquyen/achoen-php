@extends('hrm.layout')
@section('title', 'Quản lý cửa hàng')
@section('breadcrumb', 'Cửa hàng')
@section('hrm')
<x-hrm-header title="Quản lý cửa hàng" description="Danh sách và thông tin các cửa hàng A Choén"
    :action="auth()->user()->can('create', \App\Models\CuaHang::class) ? route('stores.create') : null" label="Thêm cửa hàng" />
<x-hrm-errors />
<x-hrm-filters :action="route('stores.index')" placeholder="Tìm kiếm tên cửa hàng, địa chỉ, điện thoại..." status />
<section class="card hrm-card">
    <h2>Danh sách cửa hàng</h2>
    @if($rows->isEmpty())
        <x-hrm-empty title="Không có cửa hàng nào" description="Không tìm thấy cửa hàng nào phù hợp với bộ lọc hiện tại." :reset="route('stores.index')" />
    @else
        <div class="hrm-table-frame"><table class="hrm-table">
            <thead><tr><th>Tên cửa hàng</th><th>Địa chỉ</th><th>Điện thoại</th><th>Quản lý</th><th>Nhân viên</th><th>Trạng thái</th><th class="hrm-actions-cell">Hành động</th></tr></thead>
            <tbody>
                @foreach($rows as $store)
                    <tr><td class="record-key"><a class="row-link" href="{{ route('stores.show', $store) }}">{{ $store->ten }}</a></td>
                        <td>{{ $store->dia_chi }}</td><td>{{ $store->so_dien_thoai }}</td><td>{{ $store->ten_quan_ly }}</td><td>{{ $store->employees_count }}</td>
                        <td><x-hrm-status :active="$store->dang_hoat_dong" /></td><td>
                        <div class="hrm-actions">
                            @can('update', $store)<a class="button button-small button-primary" href="{{ route('stores.edit', $store) }}">Sửa</a>@endcan
                            @can('delete', $store)<x-hrm-delete :action="route('stores.destroy', $store)" :label="$store->ten" />@endcan
                        </div></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    @endif
</section>
<x-hrm-pagination :rows="$rows" />
@endsection
