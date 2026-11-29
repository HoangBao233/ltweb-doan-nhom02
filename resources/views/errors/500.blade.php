@extends('layouts.app')

@section('title', '500 — Lỗi máy chủ')

@section('content')
<div class="khung-chinh khung-loi">
    <h1 class="ma-loi">500</h1>
    <h2>Hệ thống đang gặp sự cố tạm thời</h2>
    <p>Lỗi đã được ghi nhận vào nhật ký hệ thống. Vui lòng thử lại sau.</p>
    <a href="{{ route('trang-chu') }}" class="nut-cam">Quay lại trang chủ</a>
</div>
@endsection
