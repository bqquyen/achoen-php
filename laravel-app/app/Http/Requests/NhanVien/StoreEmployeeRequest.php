<?php

namespace App\Http\Requests\NhanVien;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && ($user->isAdmin() || $user->isManager());
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:tai_khoan,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'not_regex:/\x00/'],
            'store_id' => ['required', Rule::exists('cua_hang', 'id')->whereNull('deleted_at')->where('dang_hoat_dong', true)],
            'pay_basis' => ['sometimes', 'nullable', Rule::in(['hourly', 'fixed'])],
            'position_id' => ['required', Rule::exists('chuc_vu', 'id')->whereNull('deleted_at')->where('dang_hoat_dong', true)],
            'employee_code' => ['required', 'string', 'max:20', 'unique:nhan_vien,ma_nhan_vien'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'role_id' => ['required', 'exists:vai_tro,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'store_id.required' => 'Vui lòng chọn cửa hàng.',
            'store_id.exists' => 'Cửa hàng không tồn tại.',
            'position_id.required' => 'Vui lòng chọn chức vụ.',
            'position_id.exists' => 'Chức vụ không tồn tại.',
            'employee_code.required' => 'Vui lòng nhập mã nhân viên.',
            'employee_code.unique' => 'Mã nhân viên đã tồn tại.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò không tồn tại.',
        ];
    }
}
