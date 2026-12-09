@extends('hrm.layout')
@section('title', 'Cài đặt giao diện')
@section('breadcrumb', 'Cài đặt')
@section('hrm')
<x-hrm-header title="Cài đặt giao diện" />
<section class="card dashboard-panel">
    <header><h2>Chế độ hiển thị</h2></header>
    <div class="panel-body theme-options">
        <button class="button button-outline" type="button" data-theme-choice="light"><x-icon name="sun" /> Sáng</button>
        <button class="button button-outline" type="button" data-theme-choice="dark"><x-icon name="moon" /> Tối</button>
        <button class="button button-outline" type="button" data-theme-choice="system"><x-icon name="settings" /> Hệ thống</button>
    </div>
</section>
@endsection
