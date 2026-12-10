<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChucVu\StorePositionRequest;
use App\Http\Requests\ChucVu\UpdatePositionRequest;
use App\Models\ChucVu;
use App\Rules\WholeVnd;
use App\Services\LichSuCheDoLuong;
use App\Support\CotNghiepVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DieuKhienChucVu
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', ChucVu::class);
        $sorts = ['name', 'created_at', 'id', 'code'];
        if ($request->user()->isAdmin()) {
            $sorts = [...$sorts, 'base_salary', 'hourly_rate', 'employees_count'];
        }
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
            'sort' => ['sometimes', Rule::in($sorts)],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $query = ChucVu::query();
        if (($filters['sort'] ?? null) === 'employees_count') {
            $query->withCount('employees');
        }
        if ($request->filled('search')) {
            $term = '%'.$filters['search'].'%';
            $query->where(fn ($positions) => $positions->where('ten', 'like', $term)->orWhere('ma', 'like', $term));
        }
        if ($request->filled('is_active')) {
            $query->where('dang_hoat_dong', $request->boolean('is_active'));
        }

        $rows = $query->orderBy(CotNghiepVu::ten($filters['sort'] ?? 'name'), $filters['direction'] ?? 'asc')
            ->orderBy('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
        if ($rows->currentPage() > $rows->lastPage()) {
            return redirect($rows->url($rows->lastPage()));
        }

        return view('hrm.positions', compact('rows'));
    }

    public function create()
    {
        Gate::authorize('create', ChucVu::class);

        return view('hrm.position-form', ['position' => new ChucVu(['is_active' => true])]);
    }

    public function store(StorePositionRequest $request, LichSuCheDoLuong $history)
    {
        Gate::authorize('create', ChucVu::class);
        DB::transaction(function () use ($request, $history) {
            $position = ChucVu::create($this->compensation($request->validated()));
            $history->position($position, $request);
        }, 3);

        return redirect()->route('positions.index')->with('status', 'Thêm chức vụ thành công.');
    }

    public function show(ChucVu $position)
    {
        Gate::authorize('view', $position);

        return view('hrm.position-show', compact('position'));
    }

    public function edit(ChucVu $position)
    {
        Gate::authorize('update', $position);

        return view('hrm.position-form', compact('position'));
    }

    public function update(UpdatePositionRequest $request, ChucVu $position, LichSuCheDoLuong $history)
    {
        Gate::authorize('update', $position);
        DB::transaction(function () use ($request, $position, $history) {
            $position = ChucVu::lockForUpdate()->findOrFail($position->id);
            $before = $history->positionState($position);
            $position->update($this->compensation($request->validated()));
            if ($position->wasChanged(['luong_co_ban', 'luong_theo_gio']) || $request->has(['base_salary', 'hourly_rate'])) {
                $history->position($position, $request, $before);
            }
        }, 3);

        return redirect()->route('positions.index')->with('status', 'Cập nhật chức vụ thành công.');
    }

    public function destroy(ChucVu $position)
    {
        Gate::authorize('delete', $position);
        DB::transaction(function () use ($position) {
            $position = ChucVu::lockForUpdate()->findOrFail($position->id);
            if ($position->employees()->exists() || $position->shifts()->exists()) {
                throw ValidationException::withMessages(['position' => 'Không thể xóa khi còn nhân viên hoặc ca làm liên kết.']);
            }
            $position->delete();
        }, 3);

        return redirect()->route('positions.index')->with('status', 'Xóa chức vụ thành công.');
    }

    private function compensation(array $data): array
    {
        foreach (['base_salary', 'hourly_rate'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = WholeVnd::canonical($data[$field]);
            }
        }

        return $data;
    }
}
