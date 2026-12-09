<div class="hrm-actions">
    @can('update', $employee)<a class="button button-small button-outline" href="{{ route('employees.edit', $employee) }}" data-record-dialog aria-label="Sửa {{ $employee->user?->name }}">Sửa</a>@endcan
    @can('delete', $employee)
        @if(auth()->id() !== $employee->user_id)<x-hrm-delete :action="route('employees.destroy', $employee)" :label="$employee->user?->name ?? $employee->employee_code" />@endif
    @endcan
</div>
