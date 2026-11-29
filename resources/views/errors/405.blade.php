@extends('layouts.app')

@section('title', '405 — Phương thức không được phép')

@section('content')
<div class="khung-chinh khung-loi">
    <h1 class="ma-loi">405</h1>
    <h2>Phương thức không được hỗ trợ</h2>
    <p>Thao tác này chỉ chấp nhận yêu cầu POST hợp lệ kèm mã xác thực CSRF.</p>
    <a href="{{ route('trang-chu') }}" class="nut-cam">Quay lại trang chủ</a>
</div>
@endsection
