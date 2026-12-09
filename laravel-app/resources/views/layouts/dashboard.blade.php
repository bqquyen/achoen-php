@extends('layouts.base')
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <script defer src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush
@section('content')
@php
    $user = auth()->user();
    $employee = $user->isEmployee();
    $people = $employee ? [] : [
        ['Nhân viên','users','employees.index'], ['Cửa hàng','store','stores.index'], ['Chức vụ','case','positions.index'], ['Ca làm','clock','shifts.index'],
    ];
    $work = [['Chấm công','check','attendance.index'], ['Nghỉ phép','leave','leave-requests.index'], ['Đổi ca','swap','exchange-requests.index']];
    if (!$user->isManager()) $work[] = [$employee ? 'Phiếu lương của tôi' : 'Bảng lương','card','payroll.index'];
    if (!$employee) $work[] = ['Báo cáo','chart','reports.index'];
    $work[] = ['Cài đặt','settings','settings'];
    $groups = [
        '' => [['Tổng quan','dashboard','dashboard']],
        'Nhân sự' => [...$people, [$employee ? 'Lịch làm việc của tôi' : 'Lịch làm việc','calendar','schedules.index']],
        'Nghiệp vụ' => $work,
    ];
@endphp
<div class="dashboard-shell">
    <a href="#main-content" class="skip-link">Đến nội dung chính</a>
    <aside class="desktop-sidebar" id="desktop-sidebar"><x-navigation :groups="$groups" /></aside>
    <dialog class="mobile-sidebar" id="mobile-sidebar" aria-label="Điều hướng chính"><x-navigation :groups="$groups" drawer /></dialog>
    <div class="dashboard-body">
        <header class="topbar">
            <button class="button ghost icon-button desktop-toggle" type="button" aria-controls="desktop-sidebar" aria-expanded="true" aria-label="Thu gọn thanh bên"><x-icon name="panel" /></button>
            <button class="button ghost icon-button mobile-toggle" type="button" data-dialog="mobile-sidebar" aria-label="Mở menu"><x-icon name="menu" /></button>
            <nav class="breadcrumb" aria-label="Đường dẫn">
                @unless(request()->routeIs('dashboard'))<a href="{{ route('dashboard') }}">Tổng quan</a><span aria-hidden="true">›</span>@endunless
                <span aria-current="page">@yield('breadcrumb', 'Tổng quan')</span>
            </nav>
            <button class="button ghost icon-button" type="button" data-dialog="page-search" aria-label="Tìm trang"><x-icon name="search" /></button>
            <button class="button ghost icon-button" type="button" id="theme-toggle" aria-label="Chuyển chế độ sáng hoặc tối">
                <x-icon name="moon" class="moon-icon" /><x-icon name="sun" class="sun-icon" />
            </button>
            <details class="account-menu">
                <summary class="button ghost" aria-label="Tài khoản"><span class="account-avatar"><x-icon name="user" /></span><span class="account-name">{{ $user->name }}</span><x-icon name="down" class="account-chevron" /></summary>
                <div class="account-popover">
                    <p>{{ $user->name }}<small>{{ $user->email }}</small></p>
                    <a href="{{ route('profile.show') }}" class="button ghost"><x-icon name="user" /> Hồ sơ cá nhân</a>
                    <a href="{{ route('settings') }}" class="button ghost"><x-icon name="settings" /> Cài đặt giao diện</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="button ghost">Đăng xuất</button></form>
                </div>
            </details>
        </header>
        <main id="main-content" tabindex="-1"><div class="dashboard-content">@yield('dashboard')</div></main>
    </div>
</div>
<dialog class="page-search card" id="page-search" aria-labelledby="page-search-title">
    <header><h2 id="page-search-title">Tìm trang</h2><button type="button" class="button ghost icon-button" data-close aria-label="Đóng tìm trang"><x-icon name="close" /></button></header>
    <input type="search" id="search-input" aria-label="Tên trang" placeholder="Ví dụ: Tổng quan" autofocus>
    @foreach([...array_merge(...array_values($groups)), ['Hồ sơ cá nhân','user','profile.show']] as [$name, $icon, $destination])
        <a data-search-item href="{{ route($destination) }}"><x-icon :name="$icon" /> {{ $name }}</a>
    @endforeach
    <p data-search-empty hidden>Không tìm thấy trang phù hợp.</p>
</dialog>
@endsection
