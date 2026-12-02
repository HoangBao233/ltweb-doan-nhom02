@extends('layouts.app')

@section('title', 'Về chúng tôi')

@section('content')
<section class="trang-tinh">
    <div class="khung-chinh">
        <div class="trang-tinh__hop">
            <h1 class="trang-tinh__tieu-de">Về chúng tôi — Nhóm 02</h1>
            <p class="trang-tinh__phu-de">
                <strong>ClassQuiz</strong> là đồ án học phần <em>Thiết kế và Lập trình Web</em> (Đề tài <strong>LTW11</strong> — Thi trắc nghiệm trực tuyến cho lớp học),
                được xây dựng bởi sinh viên <strong>Khoa Toán – Tin, Trường Đại học Sư phạm – Đại học Đà Nẵng</strong>.
            </p>

            <div class="trang-tinh__muc">
                <h2>Mục tiêu hệ thống</h2>
                <p>
                    Nền tảng hỗ trợ giảng viên quản lý ngân hàng câu hỏi đa mức độ, tạo đề kiểm tra theo ma trận chương,
                    và giúp sinh viên làm bài thi trực tuyến với đồng hồ đếm ngược phía máy chủ, tự động lưu đáp án và chấm điểm tức thời.
                </p>
            </div>

            <div class="trang-tinh__muc">
                <h2>Thành viên thực hiện</h2>
                <div class="luoi-thanh-vien">
                    <article class="the-thanh-vien">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">HB</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Lê Hoàng Bảo</h3>
                            <p class="the-thanh-vien__mssv">MSSV: 3120124003 · Nhóm trưởng</p>
                            <p class="the-thanh-vien__vai-tro">
                                Điều phối tiến độ nhóm, thiết kế kiến trúc tổng thể, quản lý lớp học phần và kiểm thử hệ thống.
                            </p>
                        </div>
                    </article>

                    <article class="the-thanh-vien">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">CT</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Nguyễn Cảnh Tấn</h3>
                            <p class="the-thanh-vien__mssv">MSSV: 3120124027</p>
                            <p class="the-thanh-vien__vai-tro">
                                Khởi tạo khung Laravel 12, thiết kế giao diện Header, danh mục học phần và luồng phòng thi trực tuyến.
                            </p>
                        </div>
                    </article>

                    <article class="the-thanh-vien">
                        <div class="the-thanh-vien__avatar" aria-hidden="true">XC</div>
                        <div>
                            <h3 class="the-thanh-vien__ten">Lê Thị Xuân Châu</h3>
                            <p class="the-thanh-vien__mssv">MSSV: 3120124006</p>
                            <p class="the-thanh-vien__vai-tro">
                                Phụ trách thiết kế cơ sở dữ liệu, thống kê kết quả học tập, bảng điểm và xuất báo cáo.
                            </p>
                        </div>
                    </article>

                    <article class="the-thanh-vien">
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

