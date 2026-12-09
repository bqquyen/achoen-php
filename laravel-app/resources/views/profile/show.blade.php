@extends('hrm.layout')
@section('title', 'Hồ sơ cá nhân')
@section('breadcrumb', 'Hồ sơ cá nhân')
@section('hrm')
<x-hrm-header title="Hồ sơ cá nhân" />
<div class="profile-grid">
    <section class="card hrm-card">
        <h2>Thông tin cá nhân</h2>
        <dl class="detail-list">
            <div><dt>Họ tên:</dt><dd>{{ $account->name }}</dd></div>
            <div><dt>Email:</dt><dd>{{ $account->email }}</dd></div>
            <div><dt>Vai trò:</dt><dd><span class="badge">{{ $account->role->name }}</span></dd></div>
            @if($account->employee)
                <div><dt>Mã nhân viên:</dt><dd>{{ $account->employee->employee_code }}</dd></div>
                <div><dt>Cửa hàng:</dt><dd>{{ $account->employee->store?->name }}</dd></div>
                <div><dt>Chức vụ:</dt><dd>{{ $account->employee->position?->name }}</dd></div>
            @endif
        </dl>
        <div class="record-actions"><a class="button button-outline" href="{{ route('profile.password.edit') }}">Đổi mật khẩu</a></div>
    </section>
    <section class="card hrm-card">
        <h2>Cập nhật thông tin</h2>
        <form method="post" action="{{ route('profile.update') }}" class="profile-form">
            @csrf @method('PUT')
            <x-hrm-input name="name" label="Họ tên" :value="$account->name" required maxlength="100" />
            <x-hrm-input name="email" label="Email" type="email" :value="$account->email" required maxlength="150" />
            @if($account->employee)
                <x-hrm-input name="phone" label="Số điện thoại" :value="$account->employee->phone" maxlength="20" />
                <x-hrm-input name="address" label="Địa chỉ" :value="$account->employee->address" maxlength="255" />
            @endif
            <div><button class="button button-primary" type="submit">Lưu thay đổi</button></div>
        </form>
    </section>
</div>
@endsection
