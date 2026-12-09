@extends('hrm.layout')
@section('title', 'Quản lý nhân viên')
@section('breadcrumb', 'Nhân viên')
@section('hrm')
<x-hrm-header title="Quản lý nhân viên" description="Danh sách, chi tiết, thêm/sửa/xóa nhân viên"
    :action="route('employees.create')" label="Thêm nhân viên" modal />
<x-hrm-errors />
<x-hrm-filters :action="route('employees.index')" placeholder="Tìm kiếm mã nhân viên, họ tên, email, điện thoại..."
    status active-label="Đang làm" inactive-label="Đã nghỉ">
    <select name="store_id" aria-label="Cửa hàng"><option value="">Tất cả cửa hàng</option>
        @foreach($stores as $store)<option value="{{ $store->id }}" @selected(request('store_id') == $store->id)>{{ $store->name }}</option>@endforeach
    </select>
    <select name="position_id" aria-label="Chức vụ"><option value="">Tất cả chức vụ</option>
        @foreach($positions as $position)<option value="{{ $position->id }}" @selected(request('position_id') == $position->id)>{{ $position->name }}</option>@endforeach
    </select>
</x-hrm-filters>
<section class="card hrm-card">
    <h2>Danh sách nhân viên</h2>
    @if($rows->isEmpty())
        <x-hrm-empty title="Không có nhân viên nào" description="Không tìm thấy nhân viên nào phù hợp với bộ lọc hiện tại." :reset="route('employees.index')" />
    @else
        <div class="hrm-table-frame employees-table"><table class="hrm-table">
            <thead><tr><th>Mã nhân viên</th><th>Họ tên</th><th>Email</th><th>Chức vụ</th><th>Cửa hàng</th><th>Trạng thái</th><th class="hrm-actions-cell">Hành động</th></tr></thead>
            <tbody>
                @foreach($rows as $employee)
                    <tr><td class="record-key">{{ $employee->employee_code }}</td>
                        <td><a class="row-link" href="{{ route('employees.show', $employee) }}">{{ $employee->user?->name ?? '—' }}</a></td>
                        <td>{{ $employee->user?->email }}</td><td>{{ $employee->position?->name }}</td><td>{{ $employee->store?->name }}</td>
                        <td><x-hrm-status :active="$employee->is_active" /></td><td>@include('hrm.employee-actions')</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <ul class="employees-mobile">
            @foreach($rows as $employee)
                <li><div class="mobile-employee-heading"><div><a class="row-link record-key" href="{{ route('employees.show', $employee) }}">{{ $employee->user?->name ?? '—' }}</a>
                    <p>{{ $employee->employee_code }}</p></div><x-hrm-status :active="$employee->is_active" /></div>
                    <p>{{ implode(' · ', array_filter([$employee->position?->name, $employee->store?->name])) }}</p>
                    @include('hrm.employee-actions')
                </li>
            @endforeach
        </ul>
    @endif
</section>
<x-hrm-pagination :rows="$rows" />
@endsection
