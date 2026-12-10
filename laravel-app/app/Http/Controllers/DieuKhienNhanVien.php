<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhanVien\StoreEmployeeRequest;
use App\Http\Requests\NhanVien\UpdateEmployeeRequest;
use App\Models\NhanVien;
use App\Models\VaiTro;
use App\Models\CuaHang;
use App\Models\ChucVu;
use App\Models\TaiKhoan;
use App\Services\LichSuCheDoLuong;
use App\Support\AssignmentReferences;
use App\Support\CotNghiepVu;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DieuKhienNhanVien
{
    private const RELATIONS = ['user.role', 'store', 'position'];

    public function index(Request $request)
    {
        Gate::authorize('viewAny', NhanVien::class);
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:150'],
            'base_salary' => ['prohibited'],
            'hourly_rate' => ['prohibited'],
            'store_id' => ['nullable', 'integer'],
            'position_id' => ['nullable', 'integer'],
            'sort' => ['sometimes', Rule::in(['name', 'employee_code', 'hire_date', 'created_at', 'id'])],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $query = NhanVien::with(self::RELATIONS);
        if ($request->user()->isManager()) {
            $query->where('cua_hang_id', $request->user()->employee?->cua_hang_id);
        }
        foreach (['store_id', 'position_id'] as $field) {
            if (isset($filters[$field])) {
                $query->where(CotNghiepVu::ten($field), $filters[$field]);
            }
        }
        if ($request->filled('is_active')) {
            $query->where('dang_hoat_dong', $request->boolean('is_active'));
        }
        if ($request->filled('search')) {
            $term = '%'.$filters['search'].'%';
            $query->where(fn ($employees) => $employees->where('ma_nhan_vien', 'like', $term)
                ->orWhere('so_dien_thoai', 'like', $term)
                ->orWhereHas('user', fn ($users) => $users->where('ten', 'like', $term)->orWhere('email', 'like', $term)));
        }

        $sort = $filters['sort'] ?? 'name';
        $query->orderBy($sort === 'name' ? TaiKhoan::select('ten')->whereColumn('tai_khoan.id', 'nhan_vien.tai_khoan_id') : CotNghiepVu::ten($sort),
            $filters['direction'] ?? 'asc');

        $rows = $query->orderBy('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
        if ($rows->currentPage() > $rows->lastPage()) {
            return redirect($rows->url($rows->lastPage()));
        }

        return view('hrm.employees', [
            'rows' => $rows,
            'stores' => $this->storesFor($request)->get(['id', 'ten']),
            'positions' => ChucVu::orderBy('ten')->get(['id', 'ten']),
        ]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', NhanVien::class);

        return $this->form($request, new NhanVien(['is_active' => true]));
    }

    public function edit(Request $request, NhanVien $employee)
    {
        Gate::authorize('update', $employee);

        return $this->form($request, $employee->load(self::RELATIONS));
    }

    private function form(Request $request, NhanVien $employee)
    {
        $manager = $request->user()->isManager();

        return view('hrm.employee-form', [
            'employee' => $employee,
            'stores' => $this->storesFor($request)->where(fn ($query) => $query->where('dang_hoat_dong', true)->orWhere('id', $employee->cua_hang_id))->get(['id', 'ten']),
            'positions' => ChucVu::where(fn ($query) => $query->where('dang_hoat_dong', true)->orWhere('id', $employee->chuc_vu_id))->orderBy('ten')->get(['id', 'ten']),
            'roles' => $employee->exists ? collect() : VaiTro::when($manager, fn ($roles) => $roles->where('slug', 'employee'))
                ->orderBy('ten')->get(['id', 'ten']),
        ]);
    }

    private function storesFor(Request $request)
    {
        return CuaHang::query()->when($request->user()->isManager(),
            fn ($stores) => $stores->whereKey($request->user()->employee?->cua_hang_id))->orderBy('ten');
    }

    public function store(StoreEmployeeRequest $request, LichSuCheDoLuong $history)
    {
        Gate::authorize('create', NhanVien::class);
        abort_if($request->has('pay_basis') && ! $request->user()->isAdmin(), 403);
        $data = $request->validated();
        if ($request->user()->isManager()) {
            abort_unless((int) $data['store_id'] === $request->user()->employee?->cua_hang_id
                && VaiTro::findOrFail($data['role_id'])->slug === 'employee', 403);
        }

        DB::transaction(function () use ($data, $request, $history) {
            AssignmentReferences::lockStore($data['store_id']);
            AssignmentReferences::lockPosition($data['position_id']);
            $user = TaiKhoan::create(Arr::only($data, ['name', 'email', 'password', 'role_id']));

            $employee = $user->employee()->create(Arr::except($data, ['name', 'email', 'password', 'role_id']));
            $history->employee($employee->refresh(), $request);

        });

        return redirect()->route('employees.index')->with('status', 'Thêm nhân viên thành công.');
    }

    public function show(NhanVien $employee)
    {
        Gate::authorize('view', $employee);

        return view('hrm.employee-show', ['employee' => $employee->load(self::RELATIONS)]);
    }

    public function update(UpdateEmployeeRequest $request, NhanVien $employee, LichSuCheDoLuong $history)
    {
        abort_if($request->has('pay_basis') && ! $request->user()->isAdmin(), 403);
        DB::transaction(function () use ($request, $employee, $history) {
            $employee = NhanVien::lockForUpdate()->findOrFail($employee->id);
            Gate::authorize('update', $employee);
            $data = $request->validated();
            if ($request->user()->isManager()) {
                abort_unless($employee->user?->isEmployee(), 403);
                unset($data['store_id']);
            }
            $before = $history->employeeState($employee);
            $employee->fill(Arr::except($data, ['name', 'email']));
            if ($employee->isDirty('cua_hang_id') && $employee->workSchedules()->where('trang_thai', 'scheduled')->exists()) {
                throw ValidationException::withMessages(['store_id' => 'Hãy hủy lịch làm việc trước khi chuyển cửa hàng.']);
            }
            if ($employee->isDirty('cua_hang_id')) {
                if ($employee->workSchedules()->coChamCongCanDoiSoat()->exists()) {
                    throw ValidationException::withMessages(['store_id' => 'Hãy đối soát ca chưa chấm công ra trước khi chuyển cửa hàng.']);
                }
                AssignmentReferences::lockStore($employee->cua_hang_id);
            }
            if ($employee->isDirty('chuc_vu_id')) {
                AssignmentReferences::lockPosition($employee->chuc_vu_id);
            }
            $user = TaiKhoan::lockForUpdate()->find($employee->tai_khoan_id);
            $user?->update(Arr::only($data, ['name', 'email']));
            if ($employee->isDirty('dang_hoat_dong') && ! $employee->dang_hoat_dong) {
                if ($employee->tai_khoan_id === $request->user()->id) {
                    throw ValidationException::withMessages(['is_active' => 'Bạn không thể vô hiệu hóa tài khoản của mình.']);
                }
                $user?->thuHoiPhienTrinhDuyet();
            }
            $employee->save();
            if ($employee->wasChanged(['chuc_vu_id', 'hinh_thuc_tra_luong', 'ngay_vao_lam', 'dang_hoat_dong']) || $request->has('pay_basis')) {
                $history->employee($employee, $request, $before);
            }
        }, 3);

        return redirect()->route('employees.index')->with('status', 'Cập nhật nhân viên thành công.');
    }

    public function destroy(NhanVien $employee, LichSuCheDoLuong $history)
    {
        DB::transaction(function () use ($employee, $history) {
            $employee = NhanVien::lockForUpdate()->findOrFail($employee->id);
            Gate::authorize('delete', $employee);
            if ($employee->workSchedules()->where('trang_thai', 'scheduled')->exists()) {
                throw ValidationException::withMessages(['employee' => 'Hãy hủy lịch làm việc trước khi xóa nhân viên.']);
            }
            if ($employee->tai_khoan_id === request()->user()->id) {
                throw ValidationException::withMessages(['employee' => 'Bạn không thể xóa tài khoản của mình.']);
            }
            $before = $history->employeeState($employee);
            $employee->delete();
            $history->employee($employee, request(), $before);
            $user = TaiKhoan::lockForUpdate()->find($employee->tai_khoan_id);
            $user?->thuHoiPhienTrinhDuyet();
            $user?->delete();
        }, 3);

        return redirect()->route('employees.index')->with('status', 'Xóa nhân viên thành công.');
    }
}
