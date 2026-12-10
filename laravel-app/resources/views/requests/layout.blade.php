@extends('hrm.layout')
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/yeu-cau-luong.css') }}">
    <script defer src="{{ asset('assets/js/yeu-cau-luong.js') }}"></script>
@endpush
@section('dashboard')
    @parent
    <dialog class="hrm-dialog confirm-dialog" id="yeu-cau-luong-confirm" aria-labelledby="yeu-cau-luong-confirm-title">
        <h2 id="yeu-cau-luong-confirm-title"></h2>
        <p>Kiểm tra thông tin trước khi chuyển trạng thái.</p>
        <div class="confirm-actions"><button class="button button-outline" type="button" data-confirm-close>Hủy</button>
            <button class="button button-primary" type="button" data-confirm-submit>Xác nhận</button></div>
    </dialog>
@endsection
