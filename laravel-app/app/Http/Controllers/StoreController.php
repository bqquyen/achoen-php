<?php

namespace App\Http\Controllers;

use App\Http\Requests\Store\StoreStoreRequest;
use App\Http\Requests\Store\UpdateStoreRequest;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreController
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Store::class);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
            'sort' => ['sometimes', Rule::in(['name', 'created_at', 'id', 'employees_count', 'address'])],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $query = Store::withCount('employees');
        if ($request->user()->isManager()) {
            $query->whereKey($request->user()->employee?->store_id);
        }
        if ($request->filled('search')) {
            $term = '%'.$filters['search'].'%';
            $query->where(fn ($stores) => $stores->where('name', 'like', $term)
                ->orWhere('address', 'like', $term)->orWhere('phone', 'like', $term));
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $rows = $query->orderBy($filters['sort'] ?? 'name', $filters['direction'] ?? 'asc')
            ->orderBy('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
        if ($rows->currentPage() > $rows->lastPage()) {
            return redirect($rows->url($rows->lastPage()));
        }

        return view('hrm.stores', compact('rows'));
    }

    public function create()
    {
        Gate::authorize('create', Store::class);

        return view('hrm.store-form', ['store' => new Store(['is_active' => true])]);
    }

    public function store(StoreStoreRequest $request)
    {
        Gate::authorize('create', Store::class);
        Store::create($request->validated());

        return redirect()->route('stores.index')->with('status', 'Thêm cửa hàng thành công.');
    }

    public function show(Store $store)
    {
        Gate::authorize('view', $store);

        return view('hrm.store-show', ['store' => $store->loadCount('employees')]);
    }

    public function edit(Store $store)
    {
        Gate::authorize('update', $store);

        return view('hrm.store-form', compact('store'));
    }

    public function update(UpdateStoreRequest $request, Store $store)
    {
        Gate::authorize('update', $store);
        $store->update($request->validated());

        return redirect()->route('stores.index')->with('status', 'Cập nhật cửa hàng thành công.');
    }

    public function destroy(Store $store)
    {
        Gate::authorize('delete', $store);
        DB::transaction(function () use ($store) {
            $store = Store::lockForUpdate()->findOrFail($store->id);
            if ($store->employees()->exists() || $store->shifts()->exists()) {
                throw ValidationException::withMessages(['store' => 'Không thể xóa khi còn nhân viên hoặc ca làm liên kết.']);
            }
            $store->delete();
        }, 3);

        return redirect()->route('stores.index')->with('status', 'Xóa cửa hàng thành công.');
    }
}
