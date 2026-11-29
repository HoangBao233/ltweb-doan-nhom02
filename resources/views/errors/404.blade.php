@extends('layouts.app')

@section('title', '404 — Không tìm thấy trang')

@section('content')
<div class="khung-chinh khung-loi">
    <h1 class="ma-loi">404</h1>
    <h2>Không tìm thấy nội dung yêu cầu</h2>
    <p>Liên kết bạn truy cập không tồn tại hoặc đã được thay đổi.</p>
    <a href="{{ route('trang-chu') }}" class="nut-cam">Quay lại trang chủ</a>
</div>
@endsection
