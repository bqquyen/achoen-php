@extends('hrm.layout')
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/workforce.css') }}">
    <script defer src="{{ asset('assets/js/workforce.js') }}"></script>
@endpush
@section('dashboard')
    @parent
    <dialog class="hrm-dialog confirm-dialog" id="workforce-confirm" aria-labelledby="workforce-confirm-title">
        <h2 id="workforce-confirm-title"></h2>
        <p></p>
        <div class="confirm-actions"><button class="button button-outline" type="button" data-dismiss-confirm>Đóng</button>
            <button class="button button-primary" type="button" data-confirm>Xác nhận</button></div>
    </dialog>
@endsection
