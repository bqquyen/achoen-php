@extends('hrm.layout')
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/phase-five.css') }}">
    <script defer src="{{ asset('assets/js/phase-five.js') }}"></script>
@endpush
@section('dashboard')
    @parent
    <dialog class="hrm-dialog confirm-dialog" id="phase-confirm" aria-labelledby="phase-confirm-title">
        <h2 id="phase-confirm-title"></h2>
        <p>Kiểm tra thông tin trước khi chuyển trạng thái.</p>
        <div class="confirm-actions"><button class="button button-outline" type="button" data-confirm-close>Hủy</button>
            <button class="button button-primary" type="button" data-confirm-submit>Xác nhận</button></div>
    </dialog>
@endsection
