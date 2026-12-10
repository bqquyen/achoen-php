<?php

namespace App\Policies;

use App\Models\YeuCauNghiPhep;
use App\Models\YeuCauDoiCa;
use App\Models\TaiKhoan;
use Illuminate\Database\Eloquent\Builder;

class ChinhSachYeuCauNhanSu
{
    public function scope(Builder $query, TaiKhoan $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }
        if ($user->isManager()) {
            return $query->where('cua_hang_id', $user->employee->cua_hang_id);
        }

        $id = $user->employee->id;
        if ($query->getModel() instanceof YeuCauNghiPhep) {
            return $query->where('nhan_vien_id', $id);
        }

        return $query->where(fn (Builder $people) => $people->where('nhan_vien_gui_id', $id)->orWhere('nhan_vien_nhan_id', $id));
    }

    public function view(TaiKhoan $user, YeuCauNghiPhep|YeuCauDoiCa $record): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isManager()) {
            return $record->cua_hang_id === $user->employee->cua_hang_id;
        }

        $id = $user->employee->id;

        return $record instanceof YeuCauNghiPhep ? $id === $record->nhan_vien_id
            : in_array($id, [$record->nhan_vien_gui_id, $record->nhan_vien_nhan_id], true);
    }

    public function review(TaiKhoan $user, YeuCauNghiPhep|YeuCauDoiCa $record, iterable $schedules): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if (! $user->isManager() || ! $this->view($user, $record)) {
            return false;
        }
        foreach ($schedules as $schedule) {
            if ($schedule->cua_hang_id !== $user->employee->cua_hang_id) {
                return false;
            }
        }

        return true;
    }
}
