@extends('layouts.app')

@section('title', 'Về chúng tôi')

@section('content')
<section class="trang-tinh trang-tinh--gioi-thieu">
    <div class="khung-chinh">
        <div class="trang-tinh__hop trang-tinh__hop--gioi-thieu">
            <span class="trang-tinh__nhan" data-xuat-hien="len">Đồ án Thiết kế &amp; Lập trình Web &bull; Đề tài LTW11</span>
            <h1 class="trang-tinh__tieu-de trang-tinh__tieu-de--gioi-thieu" data-xuat-hien="len">
                Về chúng tôi — <span class="chu-nhan-xanh">Nhóm 02</span>
            </h1>
            <p class="trang-tinh__phu-de" data-xuat-hien="len">
                <strong>ClassQuiz</strong> là đồ án học phần <em>Thiết kế và Lập trình Web</em> (Đề tài <strong>LTW11</strong> — Thi trắc nghiệm trực tuyến cho lớp học),
                được xây dựng bởi sinh viên <strong>Khoa Toán – Tin, Trường Đại học Sư phạm – Đại học Đà Nẵng</strong>.
            </p>

            <div class="trang-tinh__muc hop-muc-tieu" data-xuat-hien="len">
                <h2>Mục tiêu hệ thống</h2>
                <p>
                    Nền tảng hỗ trợ giảng viên quản lý ngân hàng câu hỏi đa mức độ, tạo đề kiểm tra theo ma trận chương,
                    và giúp sinh viên làm bài thi trực tuyến với đồng hồ đếm ngược phía máy chủ, tự động lưu đáp án và chấm điểm tức thời.
                </p>
                <div class="muc-tieu-luoi">
                    <div class="muc-tieu-the" data-xuat-hien="the">
                        <strong>Ngân hàng đa mức độ</strong>
                        <span>Chuẩn hóa câu hỏi theo từng chương và độ khó</span>
                    </div>
                    <div class="muc-tieu-the" data-xuat-hien="the">
                        <strong>Sinh đề theo ma trận</strong>
                        <span>Xáo câu hỏi và đáp án riêng cho từng sinh viên</span>
                    </div>
                    <div class="muc-tieu-the" data-xuat-hien="the">
                        <strong>Tự lưu &amp; chấm tức thời</strong>
                        <span>Đồng hồ đếm ngược máy chủ, lưu bài liên tục</span>
                    </div>
                </div>
            </div>

            <div class="trang-tinh__muc">
                <h2 class="trang-tinh__tieu-de-phan" data-xuat-hien="len">Thành viên thực hiện</h2>
                <div class="luoi-thanh-vien">
                    <article class="the-thanh-vien the-thanh-vien--1" data-xuat-hien="the">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">HB</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Lê Hoàng Bảo</h3>
                            <p class="the-thanh-vien__mssv">
                                MSSV: 3120124003
                                <span class="nhan-nhom-truong">Nhóm trưởng</span>
                            </p>
                            <p class="the-thanh-vien__vai-tro">
                                Điều phối tiến độ nhóm, thiết kế kiến trúc tổng thể, quản lý lớp học phần và kiểm thử hệ thống.
                            </p>
                        </div>
                    </article>

                    <article class="the-thanh-vien the-thanh-vien--2" data-xuat-hien="the">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">CT</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Nguyễn Cảnh Tấn</h3>
                            <p class="the-thanh-vien__mssv">MSSV: 3120124027</p>
                            <p class="the-thanh-vien__vai-tro">
                                Khởi tạo khung Laravel 12, thiết kế giao diện Header, danh mục học phần và luồng phòng thi trực tuyến.
                            </p>
                        </div>
                    </article>

                    <article class="the-thanh-vien the-thanh-vien--3" data-xuat-hien="the">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">XC</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Lê Thị Xuân Châu</h3>
                            <p class="the-thanh-vien__mssv">MSSV: 3120124006</p>
                            <p class="the-thanh-vien__vai-tro">
                                Phụ trách thiết kế cơ sở dữ liệu, thống kê kết quả học tập, bảng điểm và xuất báo cáo.
                            </p>
                        </div>
                    </article>

                    <article class="the-thanh-vien the-thanh-vien--4" data-xuat-hien="the">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">TT</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Nguyễn Tiến Thịnh</h3>
                            <p class="the-thanh-vien__mssv">MSSV: 3120222126</p>
                            <p class="the-thanh-vien__vai-tro">
                                Phụ trách giao diện Footer, các trang thông tin hệ thống và cấu hình bảo mật phiên đăng nhập.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

