@extends('layouts.base')
@section('title', 'Truy cập bị từ chối')
@section('content')
<main class="centered">
    <section class="access-message">
        <span class="access-icon"><x-icon name="close" /></span>
        <div><h1>Bạn không có quyền truy cập</h1><p>Tài khoản của bạn không được phép truy cập trang này.</p></div>
        <a class="button button-outline" href="{{ route('dashboard') }}">Về tổng quan</a>
    </section>
</main>
@endsection
