<?php

namespace App\Providers;

use App\Models\ChamCong;
use App\Models\BangLuong;
use App\Models\LichLamViec;
use App\Models\NhanVien;
use App\Models\ChucVu;
use App\Models\CaLamViec;
use App\Models\CuaHang;
use App\Policies\ChinhSachBangLuong;
use App\Policies\ChinhSachChamCong;
use App\Policies\ChinhSachNhanVien;
use App\Policies\ChinhSachChucVu;
use App\Policies\ChinhSachCaLamViec;
use App\Policies\ChinhSachCuaHang;
use App\Policies\ChinhSachLichLamViec;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Register any application services. */
    public function register(): void
    {
        //
    }

    /** Bootstrap any application services. */
    public function boot(): void
    {
        $gate = $this->app->make(Gate::class);

        $gate->policy(NhanVien::class, ChinhSachNhanVien::class);
        $gate->policy(CuaHang::class, ChinhSachCuaHang::class);
        $gate->policy(ChucVu::class, ChinhSachChucVu::class);
        $gate->policy(CaLamViec::class, ChinhSachCaLamViec::class);
        $gate->policy(LichLamViec::class, ChinhSachLichLamViec::class);
        $gate->policy(ChamCong::class, ChinhSachChamCong::class);
        $gate->policy(BangLuong::class, ChinhSachBangLuong::class);

        // NhanVien policies
        $gate->define('viewAny-employee', [ChinhSachNhanVien::class, 'viewAny']);
        $gate->define('view-employee', [ChinhSachNhanVien::class, 'view']);
        $gate->define('create-employee', [ChinhSachNhanVien::class, 'create']);
        $gate->define('update-employee', [ChinhSachNhanVien::class, 'update']);
        $gate->define('delete-employee', [ChinhSachNhanVien::class, 'delete']);
        $gate->define('restore-employee', [ChinhSachNhanVien::class, 'restore']);

        // CuaHang policies
        $gate->define('viewAny-store', [ChinhSachCuaHang::class, 'viewAny']);
        $gate->define('view-store', [ChinhSachCuaHang::class, 'view']);
        $gate->define('create-store', [ChinhSachCuaHang::class, 'create']);
        $gate->define('update-store', [ChinhSachCuaHang::class, 'update']);
        $gate->define('delete-store', [ChinhSachCuaHang::class, 'delete']);
        $gate->define('restore-store', [ChinhSachCuaHang::class, 'restore']);

        // ChucVu policies
        $gate->define('viewAny-position', [ChinhSachChucVu::class, 'viewAny']);
        $gate->define('view-position', [ChinhSachChucVu::class, 'view']);
        $gate->define('create-position', [ChinhSachChucVu::class, 'create']);
        $gate->define('update-position', [ChinhSachChucVu::class, 'update']);
        $gate->define('delete-position', [ChinhSachChucVu::class, 'delete']);
        $gate->define('restore-position', [ChinhSachChucVu::class, 'restore']);

        // CaLamViec policies
        $gate->define('viewAny-shift', [ChinhSachCaLamViec::class, 'viewAny']);
        $gate->define('view-shift', [ChinhSachCaLamViec::class, 'view']);
        $gate->define('create-shift', [ChinhSachCaLamViec::class, 'create']);
        $gate->define('update-shift', [ChinhSachCaLamViec::class, 'update']);
        $gate->define('delete-shift', [ChinhSachCaLamViec::class, 'delete']);

        // Work Schedule policies
        $gate->define('viewAny-schedule', [ChinhSachLichLamViec::class, 'viewAny']);
        $gate->define('view-schedule', [ChinhSachLichLamViec::class, 'view']);
        $gate->define('create-schedule', [ChinhSachLichLamViec::class, 'create']);
        $gate->define('update-schedule', [ChinhSachLichLamViec::class, 'update']);
        $gate->define('delete-schedule', [ChinhSachLichLamViec::class, 'delete']);
    }
}
