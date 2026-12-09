@extends('layouts.base')
@section('title', 'Không thể thực hiện yêu cầu')
@section('content')
<main class="centered">
    <section class="access-message">
        <div><h1>Không thể thực hiện yêu cầu</h1><p>{{ $exception->getMessage() ?: 'Kiểm tra lại dữ liệu và thử lại.' }}</p></div>
        @php($destination = match(request()->segment(1)) {
            'payroll', 'payroll-periods' => 'payroll.index',
            'leave-requests' => 'leave-requests.index',
            'exchange-requests' => 'exchange-requests.index',
            'reports' => 'reports.index',
            default => 'dashboard',
        })
        <a class="button button-outline" href="{{ route($destination) }}">Quay lại</a>
    </section>
</main>
@endsection
