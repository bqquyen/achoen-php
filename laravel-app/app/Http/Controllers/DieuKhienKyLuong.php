<?php

namespace App\Http\Controllers;

use App\Models\KyLuong;
use App\Models\NhatKyHoatDong;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DieuKhienKyLuong
{
    public function create(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        return view('payroll.period-form');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $period = DB::transaction(function () use ($data, $request) {
            // Serialize period creation so two requests cannot insert overlapping dates.
            VaiTro::where('slug', 'admin')->lockForUpdate()->firstOrFail();
            abort_if(KyLuong::whereDate('ngay_bat_dau', '<=', $data['end_date'])
                ->whereDate('ngay_ket_thuc', '>=', $data['start_date'])->exists(), 422, 'Kỳ lương bị trùng ngày.');

            $period = KyLuong::create([...$data, 'status' => 'open']);
            $this->audit($request, $period, 'created');

            return $period;
        }, 3);

        return redirect()->route('payroll.index', ['payroll_period_id' => $period->id])->with('status', 'Đã tạo kỳ lương.');
    }

    public function update(Request $request, int $period)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $status = $request->validate(['status' => ['required', Rule::in(['closed', 'locked'])]])['status'];

        DB::transaction(function () use ($period, $status, $request) {
            $record = KyLuong::lockForUpdate()->findOrFail($period);
            if ($record->trang_thai === $status) {
                return $record;
            }

            $previous = $status === 'closed' ? 'open' : 'closed';
            $incomplete = $status === 'closed' ? ['draft'] : ['draft', 'confirmed'];
            abort_if($record->trang_thai !== $previous || ! $record->payrolls()->exists()
                || $record->payrolls()->whereIn('trang_thai', $incomplete)->exists(),
                422, 'Kỳ lương chưa đủ điều kiện chuyển trạng thái.');
            $record->update(['status' => $status]);
            $this->audit($request, $record, $status, $previous);

            return $record;
        }, 3);

        return redirect()->route('payroll.index', ['payroll_period_id' => $period])->with('status', 'Đã cập nhật kỳ lương.');
    }
    private function audit(Request $request, KyLuong $period, string $action, ?string $previous = null): void
    {
        NhatKyHoatDong::create([
            'user_id' => $request->user()->id, 'table_name' => 'payroll_periods', 'record_id' => $period->id,
            'action' => 'payroll_periods.'.$action,
            'old_values' => $previous === null ? null : ['status' => $previous],
            'new_values' => ['status' => $period->trang_thai], 'ip_address' => $request->ip(),
        ]);
    }
}
