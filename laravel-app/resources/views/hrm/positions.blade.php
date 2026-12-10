@extends('hrm.layout')
@section('title', 'Quản lý chức vụ')
@section('breadcrumb', 'Chức vụ')
@section('hrm')
@php($admin = auth()->user()->isAdmin())
<x-hrm-header title="Quản lý chức vụ" :description="$admin ? 'Danh sách chức vụ và mức lương' : null" />
@if($admin)<div class="position-add"><a class="button button-primary" href="{{ route('positions.create') }}" data-record-inline>Thêm chức vụ</a></div>@endif
<div id="position-editor" hidden></div>
<x-hrm-errors />
<x-hrm-filters :action="route('positions.index')" placeholder="Tìm chức vụ" />
<div class="card hrm-table-frame"><table class="hrm-table">
    <thead><tr><th>Chức vụ</th><th>Mã</th>@if($admin)<th>Lương cơ bản</th><th>Lương theo giờ</th><th>Thao tác</th>@endif</tr></thead>
    <tbody>
        @forelse($rows as $position)
            <tr><td><a class="row-link" href="{{ route('positions.show', $position) }}">{{ $position->ten }}</a>
                @unless($position->dang_hoat_dong)<x-hrm-status :active="false" inactive-label="Ngừng hoạt động" />@endunless</td><td>{{ $position->ma }}</td>
                @if($admin)
                    <td>{{ number_format((int) $position->luong_co_ban, 0, ',', '.') }}</td><td>{{ number_format((int) $position->luong_theo_gio, 0, ',', '.') }}</td>
                    <td><div class="hrm-actions left"><a class="button button-small button-outline" href="{{ route('positions.edit', $position) }}" data-record-inline>Sửa</a>
                        <x-hrm-delete :action="route('positions.destroy', $position)" :label="$position->ten" /></div></td>
                @endif
            </tr>
        @empty
            <tr><td colspan="{{ $admin ? 5 : 2 }}">Không có chức vụ.</td></tr>
        @endforelse
    </tbody>
</table></div>
<x-hrm-pagination :rows="$rows" />
@endsection
