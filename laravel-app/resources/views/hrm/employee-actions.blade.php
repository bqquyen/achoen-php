<div class="hrm-actions">
    @can('update', $employee)<a class="button button-small button-outline" href="{{ route('employees.edit', $employee) }}" data-record-dialog aria-label="Sửa {{ $employee->user?->ten }}">Sửa</a>@endcan
    @can('delete', $employee)
        @if(auth()->id() !== $employee->tai_khoan_id)<x-hrm-delete :action="route('employees.destroy', $employee)" :label="$employee->user?->ten ?? $employee->ma_nhan_vien" />@endif
    @endcan
</div>
