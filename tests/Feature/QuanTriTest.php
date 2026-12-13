<?php

namespace Tests\Feature;

use App\Mail\KhoiPhucMatKhauMail;
use App\Models\Chuong;
use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\User;
use App\Support\CauHinhMailSmtp;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QuanTriTest extends TestCase
{
    use RefreshDatabase;

    public function test_chi_quan_tri_vien_duoc_truy_cap_chuc_nang_quan_tri(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sv = User::where('email', 'tan@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();

        $this->actingAs($sv)->get('/tai-khoan/quan-tri')->assertStatus(403);
        $this->actingAs($gv)->get('/tai-khoan/quan-tri')->assertStatus(403);
        $this->actingAs($gv)->post('/tai-khoan/quan-tri/hoc-phan', [])->assertStatus(403);
        $this->actingAs($gv)->post('/tai-khoan/quan-tri/tai-khoan', [])->assertStatus(403);
        $this->actingAs($gv)->get('/tai-khoan/quan-tri/tai-khoan/mau-csv')->assertStatus(403);
        $this->actingAs($gv)->post('/tai-khoan/quan-tri/tai-khoan/nhap-csv', [])->assertStatus(403);
        $this->actingAs($gv)->post('/tai-khoan/quan-tri/lop', [])->assertStatus(403);
    }

    public function test_quan_tri_tao_sua_va_khoa_mo_khoa_tai_khoan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();

        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertStatus(200)
            ->assertSee('Cấp phát tài khoản mới')
            ->assertSee('Tên tài khoản')
            ->assertSee('Email khôi phục')
            ->assertSee('placeholder="Nhập mã số"', false)
            ->assertSee('placeholder="Nhập tên tài khoản"', false)
            ->assertDontSee('+ Cấp phát tài khoản mới');

        // 1. Tạo tài khoản sinh viên mới tách biệt Tên tài khoản + Mã số (không cần nhập Email khôi phục ban đầu)
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan', [
                'ten_tai_khoan' => 'sv_tri01',
                'ho' => 'Phạm',
                'ten_dem_va_ten' => 'Minh Trí',
                'ma_so' => '3120124999',
                'email' => '',
                'vai_tro' => 'sinh_vien',
                'mat_khau' => 'MatKhauMoi99',
                'hoat_dong' => '1',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertSessionHasNoErrors();

        $moi = User::where('ten_tai_khoan', 'sv_tri01')->firstOrFail();
        $this->assertSame('Phạm Minh Trí', $moi->ho_ten);
        $this->assertSame('3120124999', $moi->ma_so);
        $this->assertNull($moi->email);
        $this->assertTrue($moi->hoat_dong);

        // 1b. Sinh viên đăng nhập bằng Tên tài khoản (không phải email) và tự thêm Email khôi phục ở Cài đặt
        $this->post('/dang-xuat');
        $this->post('/dang-nhap', [
            'email' => 'sv_tri01',
            'mat_khau' => 'MatKhauMoi99',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($moi);

        $this->actingAs($moi)
            ->post('/tai-khoan/cai-dat/thong-tin', [
                'ho' => 'Phạm',
                'ten_dem_va_ten' => 'Minh Trí',
                'email_khoi_phuc' => 'tri.pham@gmail.com',
                'quoc_gia' => 'VN',
                'mui_gio' => 'Asia/Ho_Chi_Minh',
            ])
            ->assertRedirect('/tai-khoan/cai-dat?muc=ho-so')
            ->assertSessionHasNoErrors();

        $moi->refresh();
        $this->assertSame('tri.pham@gmail.com', $moi->email_khoi_phuc);
        $this->assertSame('tri.pham@gmail.com', $moi->email);

        // Sinh viên chưa đăng nhập gửi Quên mật khẩu qua email khôi phục vừa thêm -> tạo token reset hợp lệ
        $this->post('/dang-xuat');
        $this->post('/quen-mat-khau', ['email' => 'tri.pham@gmail.com'])
            ->assertSessionHas('thong_bao');
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'tri.pham@gmail.com']);

        // 2. Admin sửa vai trò lên giảng viên (vẫn giữ tách biệt tên tài khoản, mã số và email)
        $this->actingAs($admin)
            ->put('/tai-khoan/quan-tri/tai-khoan/' . $moi->id, [
                'ten_tai_khoan' => 'gv_tri01',
                'ho' => 'Phạm',
                'ten_dem_va_ten' => 'Minh Trí',
                'ma_so' => 'GV999',
                'email' => 'tri.pham@gmail.com',
                'vai_tro' => 'giang_vien',
                'hoat_dong' => '1',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertSessionHasNoErrors();

        $moi->refresh();
        $this->assertSame('gv_tri01', $moi->ten_tai_khoan);
        $this->assertSame('giang_vien', $moi->vai_tro);
        $this->assertSame('GV999', $moi->ma_so);

        // 3. Khóa rồi mở khóa tài khoản
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan/' . $moi->id . '/doi-trang-thai')
            ->assertRedirect('/tai-khoan/quan-tri?muc=tai-khoan');
        $this->assertFalse($moi->fresh()->hoat_dong);

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan/' . $moi->id . '/doi-trang-thai')
            ->assertRedirect('/tai-khoan/quan-tri?muc=tai-khoan');
        $this->assertTrue($moi->fresh()->hoat_dong);

        // 4. Không cho phép tự khóa tài khoản của chính admin
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan/' . $admin->id . '/doi-trang-thai')
            ->assertSessionHasErrors('chung');
        $this->assertTrue($admin->fresh()->hoat_dong);
    }

    public function test_quan_tri_crud_hoc_phan_va_chuong_bat_loi_rang_buoc(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan', [
                'ten_tai_khoan' => 'gv_nomail',
                'ho' => 'Trần',
                'ten_dem_va_ten' => 'Văn Giảng',
                'ma_so' => 'GV999',
                'email' => '',
                'vai_tro' => 'giang_vien',
                'mat_khau' => 'MatKhauMoi99',
                'hoat_dong' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri?muc=hoc-phan')
            ->assertStatus(200)
            ->assertSee($gv->ho_ten . ' (' . $gv->ten_tai_khoan . ')')
            ->assertSee('Trần Văn Giảng (gv_nomail)')
            ->assertDontSee('Trần Văn Giảng ()')
            ->assertSee('Thêm học phần mới')
            ->assertSee('Thêm chương cho học phần')
            ->assertDontSee('+ Thêm học phần mới')
            ->assertDontSee('+ Thêm chương cho học phần')
            ->assertSee('placeholder="Nhập mã học phần"', false)
            ->assertSee('placeholder="Nhập tên chương"', false)
            ->assertSee('placeholder="Nhập mô tả"', false)
            ->assertDontSee('Mô tả học phần')
            ->assertDontSee('Mô tả ngắn');

        // 1. Tạo học phần mới
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/hoc-phan', [
                'ma_hp' => 'it201',
                'ten' => 'Lập trình Web Nâng cao',
                'so_tin_chi' => 3,
                'thu_tu' => 11,
                'giang_vien_id' => $gv->id,
                'hien_tren_header' => '1',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=hoc-phan')
            ->assertSessionHasNoErrors();

        $hp = HocPhan::where('ma_hp', 'IT201')->firstOrFail();

        // 2. Thêm chương 1 cho học phần vừa tạo
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/chuong', [
                'hoc_phan_id' => $hp->id,
                'thu_tu' => 1,
                'ten' => 'Chương 1: Kiến trúc MVC nâng cao',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=hoc-phan')
            ->assertSessionHasNoErrors();

        $chuong = Chuong::where('hoc_phan_id', $hp->id)->firstOrFail();

        // Trùng số thứ tự chương trong cùng học phần bị từ chối
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/chuong', [
                'hoc_phan_id' => $hp->id,
                'thu_tu' => 1,
                'ten' => 'Chương trùng thứ tự',
            ])
            ->assertSessionHasErrors('thu_tu');

        // 3. Đang có chương phụ thuộc -> xóa học phần phải báo lỗi thân thiện (không 500)
        $this->actingAs($admin)
            ->delete('/tai-khoan/quan-tri/hoc-phan/' . $hp->id)
            ->assertSessionHasErrors('chung');
        $this->assertNotNull(HocPhan::find($hp->id));

        // 4. Cập nhật chương, xóa chương rồi xóa học phần sạch sẽ
        $this->actingAs($admin)
            ->put('/tai-khoan/quan-tri/chuong/' . $chuong->id, [
                'hoc_phan_id' => $hp->id,
                'thu_tu' => 2,
                'ten' => 'Chương 2: RESTful API & Bảo mật',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=hoc-phan')
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->delete('/tai-khoan/quan-tri/chuong/' . $chuong->id)
            ->assertRedirect('/tai-khoan/quan-tri?muc=hoc-phan');
        $this->assertNull(Chuong::find($chuong->id));

        $this->actingAs($admin)
            ->delete('/tai-khoan/quan-tri/hoc-phan/' . $hp->id)
            ->assertRedirect('/tai-khoan/quan-tri?muc=hoc-phan');
        $this->assertNull(HocPhan::find($hp->id));
    }

    public function test_quan_tri_tao_lop_va_gan_go_sinh_vien(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();
        $hp = HocPhan::where('ma_hp', 'IT104')->firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();
        $bao = User::where('email', 'bao@ued.vn')->firstOrFail();

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan', [
                'ten_tai_khoan' => 'gv_lop_nomail',
                'ho' => 'Lê',
                'ten_dem_va_ten' => 'Minh Thầy',
                'ma_so' => 'GV998',
                'email' => '',
                'vai_tro' => 'giang_vien',
                'mat_khau' => 'MatKhauMoi99',
                'hoat_dong' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri?muc=lop-hoc')
            ->assertStatus(200)
            ->assertSee($gv->ho_ten . ' (' . $gv->ten_tai_khoan . ')')
            ->assertSee('Lê Minh Thầy (gv_lop_nomail)')
            ->assertDontSee('Lê Minh Thầy ()')
            ->assertSee('Tạo lớp học phần mới')
            ->assertSee('Thêm SV')
            ->assertDontSee('Gán SV')
            ->assertDontSee('+ Tạo lớp học phần mới')
            ->assertSee('placeholder="Nhập mã lớp"', false)
            ->assertSee('placeholder="Nhập tên lớp học phần"', false)
            ->assertDontSee('Chọn sinh viên bên dưới để gán vào lớp hoặc gỡ sinh viên khỏi lớp.');

        // 1. Tạo lớp học phần mới
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/lop', [
                'hoc_phan_id' => $hp->id,
                'giang_vien_id' => $gv->id,
                'ma_lop' => '261it10499',
                'ten_lop' => 'An toàn thông tin - Lớp Demo',
                'hoc_ky' => 'HK1',
                'nam_hoc' => '2026-2027',
            ])
            ->assertSessionHasNoErrors();

        $lop = Lop::where('ma_lop', '261IT10499')->firstOrFail();

        // 2. Thêm sinh viên vào lớp bằng checkbox (lặp lại vẫn an toàn không trùng khóa)
        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lop->id)
            ->assertStatus(200)
            ->assertSee('data-loc-sv-input', false)
            ->assertSee('Chọn tất cả')
            ->assertSee('Bỏ chọn')
            ->assertSee('danh_sach_ma_so', false)
            ->assertSee('Thêm sinh viên vào lớp');

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/lop/' . $lop->id . '/sinh-vien', [
                'sinh_vien_ids' => [$tan->id, $bao->id],
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lop->id)
            ->assertSessionHasNoErrors();

        $this->assertSame(2, $lop->sinhViens()->count());

        // 2b. Thêm nhanh sinh viên bằng danh sách mã số / tên tài khoản (kèm mã không tồn tại vẫn xử lý an toàn)
        $lan = User::where('ten_tai_khoan', 'lan')->firstOrFail();
        $an = User::where('ten_tai_khoan', 'an')->firstOrFail();

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/lop/' . $lop->id . '/sinh-vien', [
                'danh_sach_ma_so' => $lan->ma_so . ", " . $an->ten_tai_khoan . "\nKHONG_TON_TAI",
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lop->id)
            ->assertSessionHasNoErrors()
            ->assertSessionHas('thong_bao');

        $this->assertSame(4, $lop->sinhViens()->count());

        // Không chọn checkbox và không nhập mã số -> báo lỗi validation
        $this->actingAs($admin)
            ->from('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lop->id)
            ->post('/tai-khoan/quan-tri/lop/' . $lop->id . '/sinh-vien', [
                'danh_sach_ma_so' => '',
            ])
            ->assertSessionHasErrors('sinh_vien_ids');

        // 3. Gỡ 1 sinh viên khỏi lớp
        $this->actingAs($admin)
            ->delete('/tai-khoan/quan-tri/lop/' . $lop->id . '/sinh-vien/' . $bao->id)
            ->assertRedirect('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lop->id);

        $this->assertSame(3, $lop->sinhViens()->count());

        // 4. Xoá lớp mới tạo (chưa có bài kiểm tra)
        $this->actingAs($admin)
            ->delete('/tai-khoan/quan-tri/lop/' . $lop->id)
            ->assertRedirect('/tai-khoan/quan-tri?muc=lop-hoc');
        $this->assertNull(Lop::find($lop->id));

        // 5. Không cho xoá lớp đã có bài kiểm tra
        $lopCoBkt = Lop::whereHas('baiKiemTras')->firstOrFail();
        $this->actingAs($admin)
            ->delete('/tai-khoan/quan-tri/lop/' . $lopCoBkt->id)
            ->assertSessionHasErrors('chung');
        $this->assertNotNull(Lop::find($lopCoBkt->id));
    }

    public function test_quan_tri_nhap_hang_loat_tai_khoan_tu_csv_va_rollback_khi_loi(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();

        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertStatus(200)
            ->assertSee('Nhập hàng loạt tài khoản từ tệp CSV')
            ->assertSee('Tải tệp CSV mẫu');

        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri/tai-khoan/mau-csv')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $tongTruoc = User::count();

        // 1. Tệp CSV chứa 1 dòng hợp lệ + 1 dòng sai email -> phải rollback hoàn toàn
        $csvLoi = "ten_tai_khoan,ma_so,ho,ten_dem_va_ten,email,vai_tro,mat_khau\n"
            . "sv_tam01,3120124881,Nguyễn,Văn Tạm,tam01@ued.vn,sinh_vien,MatKhau123\n"
            . "sv_tam02,3120124882,Trần,Thị Lỗi,email_khong_hop_le,sinh_vien,MatKhau123\n";
        $tepLoi = UploadedFile::fake()->createWithContent('tai-khoan-loi.csv', $csvLoi);

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan/nhap-csv', [
                'tep_csv' => $tepLoi,
                'vai_tro_mac_dinh' => 'sinh_vien',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertSessionHasErrors('tep_csv');

        $this->assertSame($tongTruoc, User::count());

        // 2. Nhập CSV kiểu bảng Excel tiếng Việt + tự dùng mật khẩu mặc định + bỏ qua dòng đã tồn tại
        $csvDung = "\xEF\xBB\xBFMã SV;Họ;Tên;Lớp SH\n"
            . "3120124003;Lê Hoàng;Bảo;24SPT\n"
            . "3120124801;Thái Nguyên;An;24SPT\n"
            . "3120124802;Nguyễn Thị Minh;Thư;22SPT\n";
        $tepDung = UploadedFile::fake()->createWithContent('ds-lop.csv', $csvDung);

        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/tai-khoan/nhap-csv', [
                'tep_csv' => $tepDung,
                'vai_tro_mac_dinh' => 'sinh_vien',
                'mat_khau_mac_dinh' => 'matkhau123',
                'bo_qua_trung' => '1',
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('thong_bao');

        $this->assertSame($tongTruoc + 2, User::count());

        $svMoi = User::where('ten_tai_khoan', '3120124801')->firstOrFail();
        $this->assertSame('Thái Nguyên An', $svMoi->ho_ten);
        $this->assertSame('24SPT', $svMoi->don_vi);

        $this->post('/dang-xuat');
        $this->post('/dang-nhap', [
            'email' => '3120124801',
            'mat_khau' => 'matkhau123',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($svMoi);
    }

    public function test_quan_tri_mo_lop_va_them_sinh_vien_cho_bat_ky_hoc_phan_nao(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();
        $bao = User::where('email', 'bao@ued.vn')->firstOrFail();
        $it101 = HocPhan::where('ma_hp', 'IT101')->firstOrFail();

        $this->assertSame(0, $it101->lops()->count());

        $this->actingAs($admin)
            ->get('/tai-khoan/quan-tri?muc=lop-hoc')
            ->assertStatus(200)
            ->assertSee('IT101')
            ->assertSee('Mở lớp cho 8 học phần còn lại');

        // Bấm "Thêm SV" ở học phần chưa có lớp -> tự mở lớp mặc định và mở ngay bảng ghi danh SV
        $phanHoiMoLop = $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/hoc-phan/' . $it101->id . '/mo-lop');

        $lopIt101 = Lop::where('hoc_phan_id', $it101->id)->first();
        $this->assertNotNull($lopIt101);
        $phanHoiMoLop->assertRedirect('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lopIt101->id . '#khung-them-sv');

        // Ghi danh sinh viên vào học phần IT101 vừa mở lớp
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/lop/' . $lopIt101->id . '/sinh-vien', [
                'sinh_vien_ids' => [$bao->id],
            ])
            ->assertRedirect('/tai-khoan/quan-tri?muc=lop-hoc&lop_id=' . $lopIt101->id)
            ->assertSessionHasNoErrors();

        $this->actingAs($bao)
            ->get('/hoc-phan/' . $it101->slug)
            ->assertStatus(200)
            ->assertSee($it101->ten);

        // Khởi tạo lớp đồng loạt cho toàn bộ các học phần còn lại trong danh mục
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/lop/khoi-tao-tat-ca')
            ->assertRedirectContains('/tai-khoan/quan-tri?muc=lop-hoc')
            ->assertSessionHasNoErrors();

        $this->assertSame(0, HocPhan::doesntHave('lops')->count());
    }

    public function test_quan_tri_luu_cau_hinh_gmail_smtp_ma_hoa_va_ap_dung_cho_quen_mat_khau(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();

        // Giảng viên bị chặn không được chỉnh cấu hình SMTP
        $this->actingAs($gv)
            ->post('/tai-khoan/quan-tri/cau-hinh-mail', [
                'smtp_username' => 'beotan19@gmail.com',
                'smtp_password' => 'abcd efgh ijkl mnop',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
            ])
            ->assertStatus(403);

        // Admin lưu cấu hình Gmail kèm Mật khẩu ứng dụng 16 ký tự có khoảng trắng
        $this->actingAs($admin)
            ->post('/tai-khoan/quan-tri/cau-hinh-mail', [
                'smtp_username' => 'beotan19@gmail.com',
                'smtp_password' => 'abcd efgh ijkl mnop',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'da_kich_hoat' => '1',
            ])
            ->assertRedirectContains('/tai-khoan/quan-tri?muc=tai-khoan')
            ->assertSessionHasNoErrors();

        Storage::disk('local')->assertExists('cau-hinh-smtp.json');
        $noiDungTep = (string) Storage::disk('local')->get('cau-hinh-smtp.json');
        $this->assertStringNotContainsString('abcdefghijklmnop', $noiDungTep);

        $daDoc = CauHinhMailSmtp::doc();
        $this->assertTrue($daDoc['da_kich_hoat']);
        $this->assertSame('beotan19@gmail.com', $daDoc['username']);
        $this->assertSame('abcdefghijklmnop', $daDoc['password']);

        // Khi sinh viên bấm Quên mật khẩu, hệ thống tự nạp SMTP và gửi KhoiPhucMatKhauMail tới email_khoi_phuc
        $this->post('/dang-xuat');
        $emailKhoiPhuc = $tan->email_khoi_phuc ?: $tan->email;
        $this->post('/quen-mat-khau', ['email' => $emailKhoiPhuc])
            ->assertSessionHas('thong_bao');

        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('beotan19@gmail.com', config('mail.mailers.smtp.username'));
        Mail::assertSent(KhoiPhucMatKhauMail::class, fn (KhoiPhucMatKhauMail $m): bool => $m->hasTo($emailKhoiPhuc));
    }
}
