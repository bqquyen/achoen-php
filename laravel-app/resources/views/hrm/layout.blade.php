@extends('layouts.dashboard')
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/hrm.css') }}">
    <script defer src="{{ asset('assets/js/hrm.js') }}"></script>
@endpush
@section('dashboard')
    @yield('hrm')
    @if(session('status'))
        <div class="hrm-toast" role="status"><x-icon name="check" /> {{ session('status') }} <button type="button" class="button ghost icon-button" data-dismiss aria-label="Đóng thông báo"><x-icon name="close" /></button></div>
    @endif
    <dialog class="hrm-dialog" id="record-dialog" aria-labelledby="record-title"></dialog>
    <dialog class="hrm-dialog confirm-dialog" id="delete-dialog" aria-labelledby="delete-title">
        <h2 id="delete-title"></h2>
        <p>Bạn có chắc chắn muốn xóa mục này?</p>
        <div class="confirm-actions"><button class="button button-outline button-small" type="button" data-dialog-close>Hủy</button>
            <button class="button button-danger button-small" type="button" id="confirm-delete">Xóa</button></div>
    </dialog>
@endsection
