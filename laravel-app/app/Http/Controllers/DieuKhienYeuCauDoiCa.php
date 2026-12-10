<?php

namespace App\Http\Controllers;

use App\Models\YeuCauDoiCa;
use Illuminate\Http\Request;

class DieuKhienYeuCauDoiCa extends DieuKhienYeuCauNhanSu
{
    protected const MODEL = YeuCauDoiCa::class;

    public function create(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isEmployee(), 403);
        $filters = $request->validate(['source_schedule_id' => ['nullable', 'integer', 'min:1'], 'page' => ['nullable', 'integer', 'min:1']]);
        $id = $user->employee->id;
        $query = $this->optionsQuery($user->employee->cua_hang_id);
        $describe = fn ($row) => [
            ...$this->service->snapshot($row),
            'employee_name' => $row->employee->user->ten,
            'employee_code' => $row->employee->ma_nhan_vien,
        ];
        $personal = (clone $query)->where('nhan_vien_id', $id)->get();
        $source = isset($filters['source_schedule_id']) ? $personal->find((int) $filters['source_schedule_id']) : null;
        abort_if(isset($filters['source_schedule_id']) && ! $source, 422, 'Ca của bạn không còn đủ điều kiện.');
        $candidates = $query->where('nhan_vien_id', '!=', $id)->paginate(50)->withQueryString();

        return view('requests.create', [
            'leave' => false, 'source' => $source, 'candidatePage' => $candidates,
            'personal' => $personal->map($describe),
            'candidates' => ($source
                ? $this->service->compatibleCandidates($source, $candidates->getCollection())
                : $candidates->getCollection())->map($describe),
            'page' => $candidates->currentPage(), 'last_page' => $candidates->lastPage(),
        ]);
    }
}
