@extends('hrm.layout')
@section('title', 'Đổi mật khẩu')
@section('breadcrumb', 'Đổi mật khẩu')
@section('hrm')
<section class="card record-card">
    <h1>Đổi mật khẩu</h1>
    <form method="post" action="{{ route('profile.password') }}" class="profile-form">
        @csrf @method('PUT')
        <x-hrm-input name="current_password" label="Mật khẩu hiện tại" type="password" required autocomplete="current-password" />
        <x-hrm-input name="password" label="Mật khẩu mới" type="password" required minlength="8" maxlength="72" autocomplete="new-password" />
        <x-hrm-input name="password_confirmation" label="Xác nhận mật khẩu mới" type="password" required minlength="8" maxlength="72" autocomplete="new-password" />
        <div class="record-actions"><button class="button button-primary" type="submit">Đổi mật khẩu</button>
            <a href="{{ route('profile.show') }}" class="button button-outline">Đóng</a></div>
    </form>
</section>
@endsection
