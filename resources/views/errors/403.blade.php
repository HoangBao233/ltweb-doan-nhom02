@extends('layouts.app')

@section('title', '403 — Không có quyền truy cập')

@section('content')
<div class="khung-chinh khung-loi">
    <h1 class="ma-loi">403</h1>
    <h2>Bạn không có quyền truy cập chức năng này</h2>
    <p>{{ $exception->getMessage() ?: 'Tài khoản hiện tại không đủ quyền thực hiện thao tác yêu cầu.' }}</p>
    <a href="{{ route('trang-chu') }}" class="nut-cam">Quay lại trang chủ</a>
</div>
@endsection
