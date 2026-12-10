<?php

namespace App\Http\Requests\NhanVien;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $employee = $this->route('employee');

        if (! $user || ! $employee) {
            return false;
        }

        // Admin can update any employee
        if ($user->isAdmin()) {
            return true;
        }

        // Manager can only update employees in their own store
        if ($user->isManager()) {
            return $employee->cua_hang_id === $user->employee?->cua_hang_id && $employee->user?->isEmployee();
        }

        // Employees cannot update other employees via this endpoint
        return false;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;
        $userId = $this->route('employee')?->tai_khoan_id;

        return [
            'name' => ['sometimes', 'string', 'max:100'],
            'email' => ['sometimes', 'email', 'max:150', Rule::unique('tai_khoan', 'email')->ignore($userId)],
            'store_id' => ['sometimes', Rule::exists('cua_hang', 'id')->whereNull('deleted_at')->where('dang_hoat_dong', true)],
            'pay_basis' => ['sometimes', 'nullable', Rule::in(['hourly', 'fixed'])],
            'position_id' => ['sometimes', Rule::exists('chuc_vu', 'id')->whereNull('deleted_at')->where('dang_hoat_dong', true)],
            'employee_code' => ['sometimes', 'string', 'max:20', Rule::unique('nhan_vien', 'ma_nhan_vien')->ignore($employeeId)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'date_of_birth' => ['sometimes', 'nullable', 'date'],
            'hire_date' => ['sometimes', 'nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email đã tồn tại.',
            'employee_code.unique' => 'Mã nhân viên đã tồn tại.',
            'store_id.exists' => 'Cửa hàng không tồn tại.',
            'position_id.exists' => 'Chức vụ không tồn tại.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Giá trị phân công cũ có thể đã ngừng hoạt động; chỉ kiểm tra tham chiếu khi đổi.
        $employee = $this->route('employee');
        foreach (['store_id', 'position_id'] as $field) {
            if ($employee && (string) $this->input($field) === (string) $employee->$field) {
                $this->offsetUnset($field);
            }
        }
        if ($this->user()?->isManager()) {
            $this->offsetUnset('store_id');
            $this->offsetUnset('role_id');
        }
    }
}
