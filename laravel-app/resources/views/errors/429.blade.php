@extends('layouts.base')
@section('title', 'Đã giới hạn lượt thử')
@section('content')
<main class="centered">
    <section class="access-message">
        <div><h1>Bạn đã thử quá nhiều lần</h1><p>Vui lòng đợi một lúc rồi thử lại.</p></div>
        <a class="button button-outline" href="{{ route(auth()->check() ? 'profile.show' : 'login') }}">Quay lại</a>
    </section>
</main>
@endsection
