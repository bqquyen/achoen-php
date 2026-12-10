<?php

namespace App\Http\Controllers;

use App\Http\Requests\Workforce\ShiftStoreRequest;
use App\Http\Requests\Workforce\ShiftUpdateRequest;
use App\Models\CaLamViec;
use App\Models\CuaHang;
use App\Models\ChucVu;
use App\Support\AssignmentReferences;
use App\Support\CotNghiepVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DieuKhienCaLamViec
{
    /**
     * Display a listing of shifts with search, filtering, sorting, and pagination.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', CaLamViec::class);

        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'store_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'sort' => ['sometimes', Rule::in(['name', 'code', 'start_time', 'created_at', 'id'])],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $query = CaLamViec::with(['store', 'position']);
        if ($request->user()->isManager()) {
            $query->where('cua_hang_id', $request->user()->employee?->cua_hang_id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('ten', 'like', "%{$search}%")
                    ->orWhere('ma', 'like', "%{$search}%")
                    ->orWhereHas('store', fn ($store) => $store->where('ten', 'like', "%{$search}%"));
            });
        }

        // CuaHang filter
        if ($request->filled('store_id')) {
            $query->where('cua_hang_id', $request->get('cua_hang_id'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('dang_hoat_dong', $request->get('status') === 'active');
        }

        $rows = $query->orderBy(CotNghiepVu::ten($filters['sort'] ?? 'created_at'), $filters['direction'] ?? 'desc')
            ->orderBy('id')->paginate($filters['per_page'] ?? 15)->withQueryString();

        return view('workforce.shifts', ['rows' => $rows, 'stores' => $this->stores($request)->get()]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', CaLamViec::class);

        return $this->form($request, new CaLamViec(['break_minutes' => 0]));
    }

    public function edit(Request $request, CaLamViec $shift)
    {
        Gate::authorize('update', $shift);

        return $this->form($request, $shift);
    }

    private function stores(Request $request)
    {
        return CuaHang::query()->when($request->user()->isManager(),
            fn ($query) => $query->whereKey($request->user()->employee?->cua_hang_id))->orderBy('ten');
    }

    private function form(Request $request, CaLamViec $shift)
    {
        return view('workforce.shift-form', [
            'shift' => $shift,
            'stores' => $this->stores($request)->where('dang_hoat_dong', true)->get(),
            'positions' => ChucVu::where('dang_hoat_dong', true)->orderBy('ten')->get(),
        ]);
    }

    /**
     * Retrieve shift details.
     */
    public function show(CaLamViec $shift)
    {
        Gate::authorize('view', $shift);

        return view('workforce.shift-show', ['shift' => $shift->load(['store', 'position'])]);
    }

    /**
     * Create a new shift.
     */
    public function store(ShiftStoreRequest $request)
    {
        Gate::authorize('create', CaLamViec::class);

        $validated = $request->validated();
        foreach (['start_time', 'end_time'] as $field) {
            if (isset($validated[$field]) && strlen($validated[$field]) === 5) {
                $validated[$field] .= ':00';
            }
        }

        return DB::transaction(function () use ($validated) {
            AssignmentReferences::lockStore($validated['store_id']);
            AssignmentReferences::lockPosition($validated['position_id'] ?? null);
            $shift = new CaLamViec($validated);
            $shift->so_phut_nghi ??= 0;
            $this->validateDuration($shift);
            $shift->save();

            return redirect()->route('shifts.index')->with('status', 'Thêm ca làm thành công.');
        }, 3);
    }

    /**
     * Update a shift.
     */
    public function update(ShiftUpdateRequest $request, CaLamViec $shift)
    {
        Gate::authorize('update', $shift);

        $validated = $request->validated();

        return DB::transaction(function () use ($request, $shift, $validated) {
            $shift = CaLamViec::lockForUpdate()->findOrFail($shift->id);
            Gate::authorize('update', $shift);
            abort_if($request->user()->isManager() && isset($validated['store_id'])
                && (int) $validated['store_id'] !== $shift->cua_hang_id, 403);

            foreach (['start_time', 'end_time'] as $field) {
                if (isset($validated[$field]) && strlen($validated[$field]) === 5) {
                    $validated[$field] .= ':00';
                }
            }
            $shift->fill($validated);
            $shift->so_phut_nghi ??= 0;
            $this->validateDuration($shift);
            if ($shift->isDirty(['cua_hang_id', 'gio_bat_dau', 'gio_ket_thuc']) && $shift->workSchedules()->exists()) {
                throw ValidationException::withMessages(['start_time' => 'Không thể đổi giờ hoặc cửa hàng của ca đã được phân công.']);
            }
            if ($shift->isDirty('cua_hang_id')) {
                AssignmentReferences::lockStore($shift->cua_hang_id);
            }
            if ($shift->isDirty('chuc_vu_id')) {
                AssignmentReferences::lockPosition($shift->chuc_vu_id);
            }
            $shift->save();

            return redirect()->route('shifts.index')->with('status', 'Cập nhật ca làm thành công.');
        }, 3);
    }

    /**
     * Activate a shift.
     */
    public function activate(CaLamViec $shift)
    {
        Gate::authorize('update', $shift);

        return DB::transaction(function () use ($shift) {
            $shift = CaLamViec::lockForUpdate()->findOrFail($shift->id);
            Gate::authorize('update', $shift);
            AssignmentReferences::lockStore($shift->cua_hang_id);
            AssignmentReferences::lockPosition($shift->chuc_vu_id);
            $shift->update(['is_active' => true]);

            return redirect()->route('shifts.index')->with('status', 'Đã kích hoạt ca làm.');
        }, 3);
    }

    /**
     * Deactivate a shift.
     */
    public function deactivate(CaLamViec $shift)
    {
        Gate::authorize('update', $shift);

        return DB::transaction(function () use ($shift) {
            $shift = CaLamViec::lockForUpdate()->findOrFail($shift->id);
            Gate::authorize('update', $shift);
            if ($shift->workSchedules()->where('trang_thai', 'scheduled')->exists()) {
                throw ValidationException::withMessages(['shift' => 'Không thể vô hiệu hóa ca làm đang được phân công.']);
            }

            if ($shift->workSchedules()->coChamCongCanDoiSoat()->exists()) {
                throw ValidationException::withMessages(['shift' => 'Hãy đối soát ca chưa chấm công ra trước khi vô hiệu hóa ca làm.']);
            }

            $shift->update(['is_active' => false]);

            return redirect()->route('shifts.index')->with('status', 'Đã ngừng hoạt động ca làm.');
        }, 3);
    }

    /**
     * Delete a shift.
     */
    public function destroy(CaLamViec $shift)
    {
        Gate::authorize('delete', $shift);

        return DB::transaction(function () use ($shift) {
            $shift = CaLamViec::lockForUpdate()->findOrFail($shift->id);
            Gate::authorize('delete', $shift);
            if ($shift->workSchedules()->exists()) {
                throw ValidationException::withMessages(['shift' => 'Không thể xóa ca làm đã được phân công.']);
            }

            $shift->delete();

            return redirect()->route('shifts.index')->with('status', 'Xóa ca làm thành công.');
        }, 3);
    }

    private function validateDuration(CaLamViec $shift): void
    {
        if ($shift->soPhutLamViec() <= 0) {
            throw ValidationException::withMessages(['end_time' => 'Giờ làm việc phải dài hơn thời gian nghỉ.']);
        }
    }
}
