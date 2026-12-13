<?php

namespace Tests\Feature;

use App\Models\BaiKiemTra;
use App\Models\CauHoi;
use App\Models\Chuong;
use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\TaiLieu;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GiangVienQuanLyTest extends TestCase
{
    use RefreshDatabase;

    public function test_sinh_vien_bi_chan_cac_route_quan_ly_cua_giang_vien(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sinhVien = User::where('email', 'tan@ued.vn')->firstOrFail();

        $this->actingAs($sinhVien)->get('/tai-khoan/ngan-hang-cau-hoi')->assertStatus(403);
        $this->actingAs($sinhVien)->get('/tai-khoan/bai-kiem-tra/tao')->assertStatus(403);
        $this->actingAs($sinhVien)->get('/tai-khoan/tai-lieu')->assertStatus(403);
    }

    public function test_giang_vien_them_sua_xoa_cau_hoi_trong_ngan_hang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $giangVien = User::where('email', 'gv@ued.vn')->firstOrFail();
        $hocPhan = HocPhan::where('ma_hp', 'IT104')->firstOrFail();
        $chuong = Chuong::where('hoc_phan_id', $hocPhan->id)->orderBy('thu_tu')->firstOrFail();

        $this->actingAs($giangVien)
            ->get('/tai-khoan/ngan-hang-cau-hoi/tao')
            ->assertStatus(200)
            ->assertSee('Thêm câu hỏi mới')
            ->assertDontSee('Chương 1: Chương 1:');

        $this->actingAs($giangVien)
            ->get('/tai-khoan/ngan-hang-cau-hoi')
            ->assertStatus(200)
            ->assertSee('Ngân hàng câu hỏi')
            ->assertSee('thanh-phan-trang', false)
            ->assertDontSee('w-5 h-5', false)
            ->assertDontSee('Chương 1: Chương 1:')
            ->assertDontSee('Chương 2: Chương 2:');

        $resStore = $this->actingAs($giangVien)->post('/tai-khoan/ngan-hang-cau-hoi', [
            'chuong_id' => $chuong->id,
            'loai' => 'mot_dap_an',
            'muc_do' => 'nhan_biet',
            'noi_dung' => 'Giao thức HTTPS sử dụng cổng mặc định nào?',
            'giai_thich' => 'HTTPS chạy qua TLS trên cổng TCP 443.',
            'lua_chon' => ['80', '443', '22', '3306'],
            'dap_an' => [1],
        ]);
        $resStore->assertRedirect('/tai-khoan/ngan-hang-cau-hoi');

        $cauHoi = CauHoi::where('noi_dung', 'Giao thức HTTPS sử dụng cổng mặc định nào?')->firstOrFail();
        $this->assertCount(4, $cauHoi->luaChons);
        $this->assertTrue((bool) $cauHoi->luaChons->firstWhere('noi_dung', '443')->la_dap_an);

        $this->actingAs($giangVien)
            ->get('/tai-khoan/ngan-hang-cau-hoi/' . $cauHoi->id . '/sua')
            ->assertStatus(200)
            ->assertSee('Giao thức HTTPS sử dụng cổng mặc định nào?');

        $resUpdate = $this->actingAs($giangVien)->put('/tai-khoan/ngan-hang-cau-hoi/' . $cauHoi->id, [
            'chuong_id' => $chuong->id,
            'loai' => 'nhieu_dap_an',
            'muc_do' => 'thong_hieu',
            'noi_dung' => 'Những cổng nào thường dùng cho dịch vụ Web HTTP/HTTPS?',
            'giai_thich' => 'Cổng 80 cho HTTP và 443 cho HTTPS.',
            'lua_chon' => ['80', '443', '21'],
            'dap_an' => [0, 1],
        ]);
        $resUpdate->assertRedirect('/tai-khoan/ngan-hang-cau-hoi');

        $cauHoi->refresh();
        $this->assertSame('nhieu_dap_an', $cauHoi->loai);
        $this->assertSame(2, $cauHoi->luaChons()->where('la_dap_an', true)->count());

        $this->actingAs($giangVien)
            ->delete('/tai-khoan/ngan-hang-cau-hoi/' . $cauHoi->id)
            ->assertRedirect('/tai-khoan/ngan-hang-cau-hoi');
        $this->assertNull(CauHoi::find($cauHoi->id));
    }

    public function test_nhap_csv_hang_loat_thanh_cong_va_rollback_khi_dong_loi(): void
    {
        $this->seed(DatabaseSeeder::class);
        $giangVien = User::where('email', 'gv@ued.vn')->firstOrFail();

        $this->actingAs($giangVien)
            ->get('/tai-khoan/ngan-hang-cau-hoi/mau-csv')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $tongTruoc = CauHoi::count();

        // 1. Tệp CSV lỗi ở dòng 3 -> phải rollback hoàn toàn không chèn dòng 2
        $csvLoiNoiDung = "ma_hp;thu_tu_chuong;loai;muc_do;noi_dung;lua_chon_a;lua_chon_b;lua_chon_c;dap_an\n"
            . "IT104;1;mot_dap_an;nhan_biet;Câu hợp lệ tạm thời?;Đúng;Sai;Khác;A\n"
            . "IT104;1;mot_dap_an;khong_hop_le;Câu lỗi mức độ?;A1;B1;C1;A\n";
        $tepLoi = UploadedFile::fake()->createWithContent('loi.csv', $csvLoiNoiDung);

        $this->actingAs($giangVien)
            ->post('/tai-khoan/ngan-hang-cau-hoi/nhap-csv', ['tep_csv' => $tepLoi])
            ->assertSessionHasErrors('tep_csv');
        $this->assertSame($tongTruoc, CauHoi::count());

        // 2. Tệp CSV hợp lệ có cả dấu phẩy/chấm phẩy và 1 + nhiều đáp án
        $csvDungNoiDung = "\xEF\xBB\xBFma_hp;thu_tu_chuong;loai;muc_do;noi_dung;lua_chon_a;lua_chon_b;lua_chon_c;lua_chon_d;dap_an;giai_thich\n"
            . "IT104;1;mot_dap_an;nhan_biet;SQL Injection khai thác lỗ hổng ở tầng nào?;Truy vấn cơ sở dữ liệu;Giao diện CSS;Mạng vật lý;DNS;A;Chèn mã SQL trái phép\n"
            . "IT104;2;nhieu_dap_an;van_dung;Hai cơ chế giúp giảm thiểu XSS là gì?;Escape output theo ngữ cảnh;Content Security Policy;Lưu mật khẩu plaintext;Tắt HTTPS;A,B;Phòng chống thực thi script\n";
        $tepDung = UploadedFile::fake()->createWithContent('chuan.csv', $csvDungNoiDung);

        $this->actingAs($giangVien)
            ->post('/tai-khoan/ngan-hang-cau-hoi/nhap-csv', ['tep_csv' => $tepDung])
            ->assertRedirect('/tai-khoan/ngan-hang-cau-hoi')
            ->assertSessionHasNoErrors();

        $this->assertSame($tongTruoc + 2, CauHoi::count());
        $this->assertDatabaseHas('cau_hoi', [
            'noi_dung' => 'Hai cơ chế giúp giảm thiểu XSS là gì?',
            'loai' => 'nhieu_dap_an',
            'muc_do' => 'van_dung',
        ]);
    }

    public function test_tao_va_sua_bai_kiem_tra_theo_ma_tran_kiem_tra_du_cau_hoi(): void
    {
        $this->seed(DatabaseSeeder::class);
        $giangVien = User::where('email', 'gv@ued.vn')->firstOrFail();
        $hocPhan = HocPhan::where('ma_hp', 'IT104')->firstOrFail();
        $lop = Lop::where('hoc_phan_id', $hocPhan->id)->firstOrFail();
        $chuong1 = Chuong::where('hoc_phan_id', $hocPhan->id)->where('thu_tu', 1)->firstOrFail();

        $soCauHienCo = CauHoi::where('chuong_id', $chuong1->id)
            ->where('muc_do', 'nhan_biet')
            ->count();
        $this->assertGreaterThanOrEqual(1, $soCauHienCo);

        $moLuc = now()->subHour()->format('Y-m-d\TH:i');
        $dongLuc = now()->addDays(5)->format('Y-m-d\TH:i');

        // 1. Yêu cầu vượt quá số câu trong ngân hàng -> báo lỗi validation ma_tran
        $this->actingAs($giangVien)
            ->post('/tai-khoan/bai-kiem-tra', [
                'lop_id' => $lop->id,
                'tieu_de' => 'Kiểm tra ma trận thiếu câu',
                'thoi_gian_phut' => 30,
                'so_lan_toi_da' => 1,
                'mo_luc' => $moLuc,
                'dong_luc' => $dongLuc,
                'ma_tran' => [
                    $chuong1->id => [
                        'nhan_biet' => $soCauHienCo + 5,
                        'thong_hieu' => 0,
                        'van_dung' => 0,
                    ],
                ],
            ])
            ->assertSessionHasErrors('ma_tran');

        $this->assertDatabaseMissing('bai_kiem_tra', [
            'tieu_de' => 'Kiểm tra ma trận thiếu câu',
        ]);

        // 2. Yêu cầu đúng số lượng có sẵn trong ngân hàng -> tạo thành công
        $this->actingAs($giangVien)
            ->post('/tai-khoan/bai-kiem-tra', [
                'lop_id' => $lop->id,
                'tieu_de' => 'Đề kiểm tra nhanh Chương 1',
                'mo_ta' => 'Đề kiểm tra thử nghiệm ma trận',
                'thoi_gian_phut' => 25,
                'so_lan_toi_da' => 2,
                'mo_luc' => $moLuc,
                'dong_luc' => $dongLuc,
                'mat_khau_phong' => 'LOP02',
                'xao_cau' => '1',
                'xao_dap_an' => '1',
                'cho_xem_dap_an' => '1',
                'ma_tran' => [
                    $chuong1->id => [
                        'nhan_biet' => 1,
                        'thong_hieu' => 0,
                        'van_dung' => 0,
                    ],
                ],
            ])
            ->assertRedirect('/tai-khoan/quan-ly-bai-kiem-tra')
            ->assertSessionHasNoErrors();

        $bkt = BaiKiemTra::where('tieu_de', 'Đề kiểm tra nhanh Chương 1')->firstOrFail();
        $this->assertSame(1, $bkt->tongSoCauTheoMaTran());

        // 3. Truy cập màn hình sửa & cập nhật thành công
        $this->actingAs($giangVien)
            ->get('/tai-khoan/bai-kiem-tra/tao')
            ->assertStatus(200)
            ->assertSee('Tạo bài kiểm tra mới theo ma trận')
            ->assertSee('placeholder="Nhập tiêu đề"', false)
            ->assertSee('placeholder="Nhập mật khẩu"', false)
            ->assertSee('Mô tả / Ghi chú')
            ->assertDontSee('Hệ thống tự động đối chiếu số lượng câu hỏi thực tế')
            ->assertDontSee('Mật khẩu phòng thi (để trống nếu không yêu cầu)')
            ->assertDontSee('Mô tả / Ghi chú cho sinh viên');

        $this->actingAs($giangVien)
            ->get('/tai-khoan/bai-kiem-tra/' . $bkt->id . '/sua')
            ->assertStatus(200)
            ->assertSee('Đề kiểm tra nhanh Chương 1');

        $this->actingAs($giangVien)
            ->put('/tai-khoan/bai-kiem-tra/' . $bkt->id, [
                'lop_id' => $lop->id,
                'tieu_de' => 'Đề kiểm tra nhanh Chương 1 (Đã sửa)',
                'thoi_gian_phut' => 35,
                'so_lan_toi_da' => 3,
                'mo_luc' => $moLuc,
                'dong_luc' => $dongLuc,
                'ma_tran' => [
                    $chuong1->id => [
                        'nhan_biet' => 1,
                        'thong_hieu' => 0,
                        'van_dung' => 0,
                    ],
                ],
            ])
            ->assertRedirect('/tai-khoan/quan-ly-bai-kiem-tra')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bai_kiem_tra', [
            'id' => $bkt->id,
            'tieu_de' => 'Đề kiểm tra nhanh Chương 1 (Đã sửa)',
            'thoi_gian_phut' => 35,
        ]);
    }

    public function test_them_hien_thi_tai_ve_va_xoa_tai_lieu_mon_hoc(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $giangVien = User::where('email', 'gv@ued.vn')->firstOrFail();
        $hocPhan = HocPhan::where('ma_hp', 'IT104')->firstOrFail();
        $chuong1 = Chuong::where('hoc_phan_id', $hocPhan->id)->where('thu_tu', 1)->firstOrFail();

        $tepPdf = UploadedFile::fake()->create('slide-chuong-1.pdf', 128, 'application/pdf');

        // 1. Tải tệp PDF lên chương 1
        $this->actingAs($giangVien)
            ->post('/tai-khoan/tai-lieu', [
                'chuong_id' => $chuong1->id,
                'tieu_de' => 'Slide Chương 1 - Nhập môn ATTT',
                'loai' => 'tep',
                'mo_ta' => 'Tài liệu bài giảng tuần 1',
                'tep_tai_lieu' => $tepPdf,
            ])
            ->assertRedirect('/tai-khoan/tai-lieu?chuong_id=' . $chuong1->id)
            ->assertSessionHasNoErrors();

        // 2. Thêm ghi chú bài giảng
        $this->actingAs($giangVien)
            ->post('/tai-khoan/tai-lieu', [
                'chuong_id' => $chuong1->id,
                'tieu_de' => 'Ghi chú ôn tập Chương 1',
                'loai' => 'bai_giang',
                'noi_dung' => 'Nắm vững bộ ba CIA và các lỗ hổng OWASP Top 10.',
            ])
            ->assertSessionHasNoErrors();

        $taiLieuTep = TaiLieu::where('tieu_de', 'Slide Chương 1 - Nhập môn ATTT')->firstOrFail();
        Storage::disk('local')->assertExists($taiLieuTep->duong_dan_tep);

        // 3. Trang quản lý tài liệu & trang tài liệu chương hiển thị đầy đủ cả tệp lẫn ghi chú + nút Tải xuống
        $this->actingAs($giangVien)
            ->get('/tai-khoan/tai-lieu')
            ->assertStatus(200)
            ->assertSee('Slide Chương 1 - Nhập môn ATTT');

        $this->get('/hoc-phan/' . $hocPhan->slug . '/tai-lieu/chuong-1')
            ->assertStatus(200)
            ->assertSee('Slide Chương 1 - Nhập môn ATTT')
            ->assertSee('Tải xuống')
            ->assertSee('Nắm vững bộ ba CIA và các lỗ hổng OWASP Top 10.');

        // 4. Route tải tệp trả về file download
        $this->get('/tai-lieu/' . $taiLieuTep->id . '/tai-ve')
            ->assertStatus(200)
            ->assertDownload('slide-chuong-1.pdf');

        // 5. Giảng viên xoá tài liệu -> xoá bản ghi và tệp vật lý
        $duongDanCu = $taiLieuTep->duong_dan_tep;
        $this->actingAs($giangVien)
            ->delete('/tai-khoan/tai-lieu/' . $taiLieuTep->id)
            ->assertRedirect();

        $this->assertNull(TaiLieu::find($taiLieuTep->id));
        Storage::disk('local')->assertMissing($duongDanCu);
    }

    public function test_tich_hop_katex_noi_bo_va_giu_cong_thuc_toan_an_toan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $giangVien = User::where('email', 'gv@ued.vn')->firstOrFail();
        $hocPhan = HocPhan::where('ma_hp', 'IT104')->firstOrFail();
        $chuong1 = $hocPhan->chuongs()->firstOrFail();

        $this->assertFileExists(public_path('katex/katex.min.css'));
        $this->assertFileExists(public_path('katex/katex.min.js'));
        $this->assertFileExists(public_path('katex/contrib/auto-render.min.js'));
        $this->assertFileExists(public_path('js/cong-thuc-toan.js'));

        // Thêm câu hỏi có công thức toán lẫn thẻ HTML độc hại để kiểm chứng escape XSS + giữ nguyên công thức cho KaTeX
        $this->actingAs($giangVien)
            ->post('/tai-khoan/ngan-hang-cau-hoi', [
                'chuong_id' => $chuong1->id,
                'loai' => 'mot_dap_an',
                'muc_do' => 'thong_hieu',
                'noi_dung' => 'Tính $\frac{1}{2} + x^2$ <script>alert(1)</script>',
                'lua_chon' => ['$\frac{3}{2}$', '$0$'],
                'dap_an' => ['0'],
                'giai_thich' => 'Áp dụng $$\int_0^1 x\,dx = \frac{1}{2}$$',
            ])
            ->assertRedirect('/tai-khoan/ngan-hang-cau-hoi')
            ->assertSessionHasNoErrors();

        $this->actingAs($giangVien)
            ->get('/tai-khoan/ngan-hang-cau-hoi')
            ->assertStatus(200)
            ->assertSee('katex/katex.min.css', false)
            ->assertSee('katex/katex.min.js', false)
            ->assertSee('katex/contrib/auto-render.min.js', false)
            ->assertSee('js/cong-thuc-toan.js', false)
            ->assertSee('Tính $\frac{1}{2} + x^2$ &lt;script&gt;alert(1)&lt;/script&gt;', false);

        $this->actingAs($giangVien)
            ->get('/tai-khoan/ngan-hang-cau-hoi/tao')
            ->assertStatus(200)
            ->assertSee('data-katex-xem-truoc="cau-hoi"', false)
            ->assertSee('katex/katex.min.js', false)
            ->assertSee('js/cong-thuc-toan.js', false);

        $this->get('/hoc-phan/' . $hocPhan->slug . '/tai-lieu/chuong-1')
            ->assertStatus(200)
            ->assertSee('katex/katex.min.css', false)
            ->assertSee('js/cong-thuc-toan.js', false);
    }

    public function test_giang_vien_them_sua_xoa_bai_hoc_va_tao_bai_moi_khi_dang_tai_lieu(): void
    {
        $this->seed(DatabaseSeeder::class);
        $giangVien = User::where('email', 'gv@ued.vn')->firstOrFail();
        $sinhVien = User::where('email', 'tan@ued.vn')->firstOrFail();
        $hocPhan = HocPhan::where('ma_hp', 'IT104')->firstOrFail();

        $this->assertSame(2, $hocPhan->chuongs()->count());

        // Sinh viên bị chặn không được thêm bài học / mục tài liệu
        $this->actingAs($sinhVien)
            ->post('/tai-khoan/tai-lieu/muc', [
                'hoc_phan_id' => $hocPhan->id,
                'ten' => 'Bài 3 giả mạo',
            ])
            ->assertStatus(403);

        // 1. Giảng viên tạo thêm Bài 3 (không cần cố định tên "Chương", tự động tăng thứ tự = 3)
        $this->actingAs($giangVien)
            ->post('/tai-khoan/tai-lieu/muc', [
                'hoc_phan_id' => $hocPhan->id,
                'ten' => 'Bài 3: Mật mã khóa công khai và chữ ký số',
                'mo_ta' => 'Tài liệu bài giảng tuần 3',
            ])
            ->assertSessionHasNoErrors();

        $bai3 = Chuong::where('hoc_phan_id', $hocPhan->id)->where('thu_tu', 3)->first();
        $this->assertNotNull($bai3);
        $this->assertSame('Bài 3: Mật mã khóa công khai và chữ ký số', $bai3->tenHienThi());

        // 2. Giảng viên tạo nhanh Bài 4 ngay trong lúc đăng tài liệu (chuong_id = 'moi')
        $this->actingAs($giangVien)
            ->post('/tai-khoan/tai-lieu', [
                'hoc_phan_id' => $hocPhan->id,
                'chuong_id' => 'moi',
                'ten_muc_moi' => 'Bài 4: Bảo mật ứng dụng Web OWASP Top 10',
                'tieu_de' => 'Slide Bài 4 - OWASP',
                'loai' => 'bai_giang',
                'noi_dung' => 'Tóm tắt SQL Injection, XSS, CSRF và cách phòng chống trên Laravel.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(4, $hocPhan->chuongs()->count());
        $bai4 = Chuong::where('hoc_phan_id', $hocPhan->id)->where('thu_tu', 4)->firstOrFail();
        $this->assertSame(1, $bai4->taiLieus()->count());

        // 3. Giảng viên đổi tên Chương 1 cũ sang định dạng "Bài 1: ..."
        $chuong1 = Chuong::where('hoc_phan_id', $hocPhan->id)->where('thu_tu', 1)->firstOrFail();
        $this->actingAs($giangVien)
            ->put('/tai-khoan/tai-lieu/muc/' . $chuong1->id, [
                'ten' => 'Bài 1: Tổng quan An toàn thông tin',
                'thu_tu' => 1,
                'mo_ta' => 'Bài mở đầu học phần',
            ])
            ->assertRedirect('/tai-khoan/tai-lieu?hoc_phan_id=' . $hocPhan->id)
            ->assertSessionHasNoErrors();

        $this->assertSame('Bài 1: Tổng quan An toàn thông tin', $chuong1->fresh()->tenHienThi());

        // 4. Trang hiển thị bài học cho sinh viên hiển thị đúng tên Bài 3, không còn khung mẫu cứng "Nội dung trọng tâm của chương"
        $this->actingAs($sinhVien)
            ->get('/hoc-phan/' . $hocPhan->slug . '/tai-lieu/chuong-3')
            ->assertStatus(200)
            ->assertSee('Bài 3: Mật mã khóa công khai và chữ ký số')
            ->assertSee('Tài liệu bài giảng tuần 3')
            ->assertDontSee('Nội dung trọng tâm của chương');

        // 5. Không cho xoá Bài 4 khi đang chứa tài liệu; cho phép xoá Bài 3 khi còn trống
        $this->actingAs($giangVien)
            ->delete('/tai-khoan/tai-lieu/muc/' . $bai4->id)
            ->assertSessionHasErrors('chung');
        $this->assertNotNull(Chuong::find($bai4->id));

        $this->actingAs($giangVien)
            ->delete('/tai-khoan/tai-lieu/muc/' . $bai3->id)
            ->assertSessionHasNoErrors();
        $this->assertNull(Chuong::find($bai3->id));
    }
}
