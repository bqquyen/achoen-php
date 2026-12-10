@extends('requests.layout')
@section('title', 'Tạo kỳ lương')
@section('breadcrumb', 'Bảng lương')
@section('hrm')
<section class="card record-card yeu-cau-luong-stack" data-record-content>
    <h1 id="record-title">Tạo kỳ lương</h1>
    <p class="muted">Ngày bắt đầu và kết thúc đều được tính trong kỳ.</p>
    <form action="{{ route('payroll-periods.store') }}" method="post" class="yeu-cau-luong-stack">
        @csrf
        <x-hrm-input name="name" label="Tên kỳ" maxlength="100" required />
        <div class="record-fields">
            <x-hrm-input name="start_date" label="Từ ngày" type="date" required />
            <x-hrm-input name="end_date" label="Đến ngày" type="date" required />
        </div>
        <x-hrm-errors />
        <div class="record-actions"><button type="submit" class="button button-primary">Tạo kỳ lương</button>
            <a class="button button-outline" href="{{ route('payroll.index') }}" data-record-close>Đóng</a></div>
    </form>
</section>
@endsection
